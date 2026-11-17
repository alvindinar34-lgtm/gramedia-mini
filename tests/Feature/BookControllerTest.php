<?php

namespace Tests\Feature;

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsloggedIn;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_index_returns_books_and_their_categories(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $category = BookCategory::create([
            'name' => 'Novel',
        ]);

        Book::create([
            'cover' => '/storage/covers/laut-bercerita.jpg',
            'title' => 'Laut Bercerita',
            'price' => 125000,
            'description' => 'Novel',
            'language' => 'Indonesian',
            'publisher' => 'Kepustakaan Populer Gramedia',
            'writer' => 'Leila S. Chudori',
            'release_date' => '2017-10-12',
            'page_of_book' => 379,
            'book_category_id' => $category->id,
        ]);

        $response = $this->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson(route('admin.books.index'));

        $response->assertOk()
            ->assertJsonPath('data.0.title', 'Laut Bercerita')
            ->assertJsonPath('data.0.category_name', 'Novel')
            ->assertJsonPath('data.0.coverImg', fn (string $cover): bool => str_contains($cover, '/storage/covers/laut-bercerita.jpg'));
    }

    public function test_store_requires_a_cover_image(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->post(route('admin.books.store'), []);

        $response->assertSessionHasErrors('cover');
        $this->assertDatabaseCount('books', 0);
    }

    public function test_export_downloads_books_as_an_excel_file(): void
    {
        $this->withoutMiddleware([IsloggedIn::class, IsAdmin::class]);

        $response = $this->get(route('admin.books.export'));

        $response->assertDownload('book.xlsx');
    }
}
