@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $book->title }}</h1>

    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Price:</strong> ₹{{ number_format($book->price, 2) }}</p>

    @if($book->description)
        <p>{{ $book->description }}</p>
    @endif

    @if($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" width="150">
    @endif

    @if(!empty($googleBook))
        <hr>
        <h2>📚 Additional Info from Google Books</h2>
        <p><strong>Publisher:</strong> {{ $googleBook['publisher'] ?? 'N/A' }}</p>
        <p><strong>Published Date:</strong> {{ $googleBook['publishedDate'] ?? 'N/A' }}</p>
        <p><strong>Page Count:</strong> {{ $googleBook['pageCount'] ?? 'N/A' }}</p>
        @if(isset($googleBook['previewLink']))
            <a href="{{ $googleBook['previewLink'] }}" target="_blank" class="btn btn-primary">Preview on Google Books</a>
        @endif
    @endif

    <br><br>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">⬅ Back to Books</a>
</div>
@endsection
