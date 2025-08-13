<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        $categories = Category::all();
        return view('admin.dashboard', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.create-book', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric',
            'is_available' => 'required|boolean',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'author', 'price', 'is_available', 'category_id', 'description']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('book_covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Book added successfully!');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit-book', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric',
            'is_available' => 'required|boolean',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $book = Book::findOrFail($id);

        $data = $request->only(['title', 'author', 'price', 'is_available', 'category_id', 'description']);

        if ($request->hasFile('cover')) {

            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('book_covers', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Book deleted successfully!');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);

        Category::create($request->only('name'));
        return back()->with('success', 'Category added successfully!');
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Category deleted successfully!');
    }

}
