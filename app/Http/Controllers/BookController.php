<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::where('is_available', true);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $query->with('category')
                    ->latest()
                    ->paginate(12)
                    ->appends(['q' => $search]);

        return view('books.index', compact('books', 'search'));
    }

    public function show(Book $book)
    {
        $googleBook = null;

        if (!empty($book->isbn)) {
            $googleBook = $this->fetchGoogleBooksByIsbn($book->isbn);
        }

        return view('books.show', compact('book', 'googleBook'));
    }

    protected function fetchGoogleBooksByIsbn(string $isbn): ?array
    {
        return Cache::remember("googlebooks:{$isbn}", 60 * 24, function () use ($isbn) {
            $params = ['q' => "isbn:{$isbn}"];

            if (config('services.google_books.key')) {
                $params['key'] = config('services.google_books.key');
            }

            $response = Http::get('https://www.googleapis.com/books/v1/volumes', $params);

            if ($response->ok() && isset($response['items'][0]['volumeInfo'])) {
                return $response['items'][0]['volumeInfo'];
            }

            return null;
        });
    }

    public function filterByCategory(int $categoryId)
    {
        $books = Book::where('category_id', $categoryId)
                     ->where('is_available', true)
                     ->with('category')
                     ->latest()
                     ->paginate(12);

        return view('books.index', compact('books'));
    }

}
