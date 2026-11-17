<?php

namespace Tests\Feature;

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsloggedIn;
use App\Models\BookCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_category_index_uses_only_available_category_fields(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->get(route('admin.book-categories.index'));

        $response->assertOk()
            ->assertSee('Nama Kategori')
            ->assertDontSee("data: 'description'", false)
            ->assertDontSee("data: 'price'", false)
            ->assertDontSee("data: 'color'", false);
    }

    public function test_ajax_index_returns_category_and_action_links(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);
        $category = BookCategory::create(['name' => 'Novel']);

        $response = $this->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('admin.book-categories.index'));

        $response->assertOk()
            ->assertJsonPath('data.0.name', $category->name)
            ->assertJsonPath('data.0.action', fn (string $action): bool => str_contains($action, '/admin/book-categories/1/edit')
                && str_contains($action, '/admin/book-categories/1'));
    }

    public function test_category_edit_form_shows_the_category_name(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);
        $category = BookCategory::create(['name' => 'Novel']);

        $response = $this->get(route('admin.book-categories.edit', $category));

        $response->assertOk()
            ->assertSee('value="Novel"', false);
    }

    public function test_store_rejects_a_duplicate_category_name(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);
        BookCategory::create(['name' => 'Novel']);

        $response = $this->from(route('admin.book-categories.create'))
            ->post(route('admin.book-categories.store'), ['name' => 'Novel']);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('book_categories', 1);
    }
}
