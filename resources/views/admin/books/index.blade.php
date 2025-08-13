@extends('layouts.app')

@section('title', 'Manage Books')

@section('content')
<div class="container mt-4">
    <h2>📚 Book List</h2>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary mb-3">+ Add Book</a>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Book Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <th>Available</th>
                <th>Image</th>
                <th>Description</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ e($book->title) }}</td>
                    <td>{{ e($book->author) }}</td>
                    <td>{{ $book->category->name ?? 'N/A' }}</td>
                    <td>{{ number_format($book->price, 2) }}</td>
                    <td>
                        @if($book->is_available)
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-danger">No</span>
                        @endif
                    </td>
                    <td>
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" width="60" height="60" style="object-fit:cover;" alt="{{ $book->title }}">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>{{ Str::limit($book->description, 50) }}</td>


                    <td class="text-center">
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.books.destroy', $book->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this book?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No books available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
