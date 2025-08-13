@extends('layouts.app')

@section('content')
<div class="container">
    <h1>📚 Books</h1>

    <form method="GET" action="{{ route('books.index') }}" class="mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search books..." required>
        <button type="submit">Search</button>
    </form>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        @forelse($books as $book)
            <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
                <img src="{{ $book->image ? asset('storage/' . $book->image) : asset('placeholder.png') }}"
                     alt="{{ $book->title }}"
                     style="width: 100%; height: 250px; object-fit: cover;">

                <h3>{{ $book->title }}</h3>
                <p>By {{ $book->author }}</p>
                <p><strong>₹{{ number_format($book->price, 2) }}</strong></p>

                <a href="{{ route('books.show', $book->id) }}" style="display: inline-block; margin-top: 5px;">
                    View Details
                </a>
            </div>
        @empty
            <p>No books found.</p>
        @endforelse
    </div>

    <div style="margin-top: 20px;">
        {{ $books->links() }}
    </div>
</div>
@endsection
