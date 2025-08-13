@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="container mt-4">
    <h2>✏️ Edit Book</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Please fix the following errors:
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Book Title</label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $book->title) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" id="author" name="author"
                   value="{{ old('author', $book->author) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select id="category_id" name="category_id" class="form-control">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (₹)</label>
            <input type="number" step="0.01" id="price" name="price"
                   value="{{ old('price', $book->price) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="is_available" class="form-label">Available</label>
            <select name="is_available" class="form-control" id="is_available">
            <option value="1" {{ old('is_available', $book->is_available) == 1 ? 'selected' : '' }}>Yes</option>
            <option value="0" {{ old('is_available', $book->is_available) == 0 ? 'selected' : '' }}>No</option>
        </select>

        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">Book Image</label><br>

            @if($book->cover)
                <img src="{{ asset('storage/' . $book->image) }}" alt="Current Image" width="100" style="margin-bottom: 10px; object-fit: cover;">
            @endif

            <input type="file" id="image" name="cover" class="form-control">
            <small class="text-muted">Leave empty if you do not want to change the image.</small>
        </div>

        <button type="submit" class="btn btn-primary">Update Book</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
