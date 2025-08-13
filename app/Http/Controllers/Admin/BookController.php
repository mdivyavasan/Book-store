<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
            'category_id'  => 'nullable|exists:categories,id',
            'description'  => 'nullable|string',
        ]);

        Book::create($request->only([
            'title', 'author', 'price', 'is_available', 'category_id', 'description'
        ]));

        return redirect()->route('admin.books.index')
            ->with('success', 'Book added successfully!');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
            'category_id'  => 'nullable|exists:categories,id',
            'description'  => 'nullable|string',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->only([
            'title', 'author', 'price', 'is_available', 'category_id', 'description'
        ]));

        return redirect()->route('admin.books.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book deleted successfully!');
    }

}
