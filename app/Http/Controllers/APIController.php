<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class APIController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->input('q'));
        $books = [];

        if (!empty($query)) {
            $response = Http::get('https://www.googleapis.com/books/v1/volumes', [
                'q' => $query,
                'maxResults' => 10,
                'key' => config('services.google_books.key')
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $books = $data['items'] ?? [];
            }
        }

        return view('api.search-books', [
            'books' => $books,
            'query' => $query
        ]);
    }

}
