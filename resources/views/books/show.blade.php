
@extends('layouts.app')

@section('title', 'Book Details')

@section('content')
<div class="card">
    <h1>Book Details</h1>

    <p><strong>Title:</strong> {{ $book->title }}</p>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
    <p><strong>Category:</strong> {{ $book->category }}</p>
    <p><strong>Available Copies:</strong> {{ $book->copies_available }}</p>

    <a href="{{ route('books.edit', $book) }}" class="btn">Edit Book</a>
    <a href="{{ route('books.index') }}" class="btn danger">Back</a>
</div>
@endsection
