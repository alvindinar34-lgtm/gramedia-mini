<?php

namespace Tests\Feature;

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsloggedIn;
use App\Models\SubscriptionPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionPackageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_index_returns_package_and_action_links(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        SubscriptionPackage::create([
            'name_package' => 'Paket Premium',
            'description' => 'Akses buku premium',
            'price' => 35000,
            'color' => '#0d6efd',
        ]);

        $response = $this->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('admin.subscription-packages.index'));

        $response->assertOk()
            ->assertJsonPath('data.0.name_package', 'Paket Premium')
            ->assertJsonPath('data.0.action', fn (string $action): bool => str_contains($action, '/admin/subscription-packages/1/edit')
                && str_contains($action, '/admin/subscription-packages/1'));
    }

    public function test_index_renders_subscription_package_datatable_configuration(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->get(route('admin.subscription-packages.index'));

        $response->assertOk()
            ->assertSee('Paket Langganan')
            ->assertSee('subscription-packages-table')
            ->assertSee(route('admin.subscription-packages.index'))
            ->assertSee('name_package');
    }

    public function test_export_downloads_subscription_packages_as_an_excel_file(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->get(route('admin.subscription-packages.export'));

        $response->assertDownload('subscription_packages.xlsx');
    }

    public function test_books_page_has_a_header_for_the_selection_column(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $package = SubscriptionPackage::create([
            'name_package' => 'Paket Premium',
            'description' => 'Akses buku premium',
            'price' => 35000,
            'color' => '#0d6efd',
        ]);

        $response = $this->get(route('admin.subscription-packages.books', $package->id));

        $response->assertOk()
            ->assertSee('<th>Pilih</th>', false);
    }

    public function test_store_accepts_an_empty_optional_description(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->from(route('admin.subscription-packages.create'))
            ->post(route('admin.subscription-packages.store'), [
                'name_package' => 'Paket Basic',
                'price' => 0,
                'color' => '#0d6efd',
                'description' => '',
            ]);

        $response->assertRedirect(route('admin.subscription-packages.index'));
        $this->assertDatabaseHas('subscription_packages', [
            'name_package' => 'Paket Basic',
            'description' => '',
        ]);
    }

    public function test_checkout_creates_subscription_using_package_id_from_route(): void
    {
        $user = User::factory()->create();
        $package = SubscriptionPackage::create([
            'name_package' => 'Paket Premium',
            'description' => 'Akses buku premium',
            'price' => 35000,
            'color' => '#0d6efd',
        ]);

        $response = $this->actingAs($user)
            ->post(route('subscription-package.checkout', $package->id));

        $response->assertOk();
        $this->assertDatabaseHas('subscription_package_users', [
            'subscription_package_id' => $package->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_store_rejects_invalid_hex_color(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->from(route('admin.subscription-packages.create'))
            ->post(route('admin.subscription-packages.store'), [
                'name_package' => 'Paket Basic',
                'price' => 35000,
                'color' => 'red; background-image: url(javascript:alert(1))',
                'description' => '',
            ]);

        $response->assertSessionHasErrors('color');
        $this->assertDatabaseCount('subscription_packages', 0);
    }
}
