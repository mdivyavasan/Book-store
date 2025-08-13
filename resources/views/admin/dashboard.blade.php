@extends('layouts.app')

@section('content')
<div class="container">

    <h1>📚 Admin Dashboard</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Create Book Button --}}
    <a href="{{ route('admin.books.create') }}"
       style="padding:8px 12px; background:#28a745; color:white; border-radius:4px; text-decoration:none;">
       + Create New Book
    </a>

    <hr>

    {{-- Books List --}}
    <h2>Books List</h2>
    <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse;">
        <thead style="background: #f2f2f2;">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Price</th>
                <th>Image</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category->name ?? 'N/A' }}</td>
                <td>{{ $book->price }}</td>
                <td>
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" width="60" height="60" style="object-fit:cover;">
                    @else
                        No Image
                    @endif
                </td>
                <td>{{ $book->description }}</td>
                <td>
                    <a href="{{ route('admin.books.edit', $book->id) }}" style="color: blue; text-decoration:none;">Edit</a> |
                    <form action="{{ route('admin.books.destroy', $book->id) }}"
                          method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this book?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="color: red; border:none; background:none; cursor:pointer;">
                                Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" align="center">No books found</td></tr>
        @endforelse
        </tbody>
    </table>

    <hr>

    <h2>Categories</h2>
    <form action="{{ route('admin.category.store') }}" method="POST" style="margin-bottom: 10px;">
        @csrf
        <input type="text" name="name" placeholder="New Category" required>
        <button type="submit">Add</button>
    </form>

    <ul>
    @forelse($categories as $cat)
        <li>
            {{ $cat->name }}
            <form action="{{ route('admin.category.destroy', $cat->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" style="color:red;">Delete</button>
            </form>
        </li>
    @empty
        <li>No categories found</li>
    @endforelse
    </ul>

</div>
@endsection
