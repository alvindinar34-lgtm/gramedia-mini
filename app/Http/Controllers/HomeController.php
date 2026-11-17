<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $subscriptionPackages = SubscriptionPackage::latest()->take(3)->get();
        $latestBooks = Book::latest()->limit(10)->get();
        $freeBooks = Book::where('price', 0)->latest()->limit(6)->get();
        $navbarCategories = BookCategory::all();

        return view('home', compact('subscriptionPackages', 'latestBooks', 'freeBooks', 'navbarCategories'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $books = Book::where('title', 'LIKE', '%'.$query.'%')
            ->orWhere('writer', 'LIKE', '%'.$query.'%')
            ->get();

        return view('search_results', compact('books', 'query'));
    }

    public function category(Request $request, BookCategory $category)
    {
        $books = $category->books();

        if ($request->filled('q')) {
            $search = $request->q;

            $books->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', "%$search%")
                    ->orWhere('writer', 'LIKE', "%$search%");
            });
        }

        if ($request->sort == 'termurah') {
            $books->orderBy('price', 'asc');
        } elseif ($request->sort == 'termahal') {
            $books->orderBy('price', 'desc');
        } else {
            $books->latest();
        }

        $books = $books->paginate(12)->withQueryString();

        return view('book-categories.show', compact('category', 'books'));;
    }
}
