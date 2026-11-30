<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_detail_submits_to_the_cart_store_route(): void
    {
        $book = $this->createBook();

        $response = $this->get(route('books.show', $book->id));

        $response->assertOk()
            ->assertSee('<form action="'.route('carts.store').'" method="post">', false);
    }

    public function test_valid_cart_submission_creates_a_cart_item(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook();

        $response = $this->actingAs($user)->post(route('carts.store'), [
            'action' => 'add_to_cart',
            'book_id' => $book->id,
            'purchase_option' => 'none',
        ]);

        $response->assertRedirect(route('carts'));
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'subscription_package_id' => null,
        ]);
    }

    private function createBook(): Book
    {
        $category = BookCategory::create([
            'name' => 'Novel',
        ]);

        return Book::create([
            'cover' => '/storage/covers/test.jpg',
            'title' => 'Buku Tes',
            'price' => 70000,
            'description' => 'Deskripsi buku tes',
            'language' => 'Indonesian',
            'publisher' => 'Penerbit Tes',
            'writer' => 'Penulis Tes',
            'release_date' => '2025-01-01',
            'page_of_book' => 100,
            'book_category_id' => $category->id,
        ]);
    }
}
