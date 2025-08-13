@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Search Books (Google Books API)</h2>
    <form action="{{ route('books.search') }}" method="GET" class="mb-4">
        <input type="text" name="q" value="{{ $query ?? '' }}" placeholder="Enter book title..." required>
        <button type="submit">Search</button>
    </form>

    @if(isset($books) && count($books) > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
            @foreach($books as $book)
                <div style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;">
                    <h4>{{ $book['volumeInfo']['title'] ?? 'No Title' }}</h4>
                    <p><strong>Author:</strong> {{ implode(', ', $book['volumeInfo']['authors'] ?? ['Unknown']) }}</p>
                    @if(isset($book['volumeInfo']['imageLinks']['thumbnail']))
                        <img src="{{ $book['volumeInfo']['imageLinks']['thumbnail'] }}" alt="Book Cover">
                    @endif
                    <p>{{ $book['volumeInfo']['description'] ?? 'No description available.' }}</p>
                </div>
            @endforeach
        </div>
    @elseif(isset($query))
        <p>No results found for "{{ $query }}"</p>
    @endif
</div>
@endsection
