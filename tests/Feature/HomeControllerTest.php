<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_page_displays_books_from_the_selected_category(): void
    {
        $category = BookCategory::create(['name' => 'Novel']);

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

        $response = $this->get(route('categories.show', $category));

        $response->assertOk()
            ->assertSee('Novel')
            ->assertSee('Laut Bercerita');
    }
}
