<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    public function index()
    {
        $featuredBooks = Book::with('category')->where('is_available', true)->latest()->take(4)->get();
        return view('home', compact('featuredBooks'));
    }

    public function list(Request $request)
    {
        $query = Book::query()->with('category');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
        }

        $books = $query->paginate(12);
        return view('books.index', compact('books'));
    }

    public function show(Book $book)
    {
        // Integration with Google Books API
        $googleData = null;
        if ($book->isbn) {
            try {
                $response = Http::withoutVerifying()->get("https://www.googleapis.com/books/v1/volumes?q=isbn:" . $book->isbn);
                if ($response->successful()) {
                    $googleData = $response->json('items.0.volumeInfo');
                }
            } catch (\Exception $exception) {
                // Silently fail if API is down
            }
        }

        return view('books.show', compact('book', 'googleData'));
    }

    public function searchExternal(Request $request)
    {
        $query = $request->input('query');
        $externalBooks = [];

        if ($query) {
            try {
                $response = Http::withoutVerifying()->get("https://www.googleapis.com/books/v1/volumes?q=" . urlencode($query) . "&maxResults=10");
                if ($response->successful()) {
                    $externalBooks = $response->json('items') ?? [];
                }
            } catch (\Exception $e) {
                // Handle error
            }
        }

        return view('books.external', compact('externalBooks', 'query'));
    }
}
