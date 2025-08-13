@extends('layouts.app')

@section('content')
<div class="container">
    <h1>✏️ Edit Book</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="title">Title</label><br>
        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required>
        <br><br>

        <label for="author">Author</label><br>
        <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required>
        <br><br>

        <label for="category_id">Category</label><br>
        <select id="category_id" name="category_id" required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label for="price">Price</label><br>
        <input type="number" id="price" name="price" step="0.01" value="{{ old('price', $book->price) }}" required>
        <br><br>

        <label for="stock">Stock</label><br>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $book->stock) }}" required>
        <br><br>

        <label for="image">Image</label><br>
        @if($book->image)
            <img src="{{ asset('storage/' . $book->image) }}" width="80" alt="Book Image">
            <br>
        @endif
        <input type="file" id="image" name="image">
        <br><br>

        <button type="submit">Update Book</button>
    </form>
</div>
@endsection
