@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
<div class="container mt-4">
    <h2>➕ Add New Book</h2>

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

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Book Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" id="author" name="author" value="{{ old('author') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id')==$category->id ? 'selected':'' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (₹)</label>
            <input type="number" id="price" step="0.01" name="price" value="{{ old('price') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="is_available" class="form-label">Available</label>
            <select id="is_available" name="is_available" class="form-control" required>
                <option value="1" {{ old('is_available') == '1' ? 'selected':'' }}>Yes</option>
                <option value="0" {{ old('is_available') == '0' ? 'selected':'' }}>No</option>
            </select>
        </div>

        <div class="mb-3"></div>
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">Book Image</label>
            <input type="file" id="image" name="cover" class="form-control" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">💾 Save Book</button>
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">❌ Cancel</a>
        </div>
    </form>
</div>
@endsection
