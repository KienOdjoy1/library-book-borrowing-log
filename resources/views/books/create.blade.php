
@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
<div class="card">
    <h1>Add New Book</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label>Book Title</label>
        <input type="text" name="title" value="{{ old('title') }}" required>

        <label>Author</label>
        <input type="text" name="author" value="{{ old('author') }}" required>

        <label>ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn') }}" required>

        <label>Category</label>
        <input type="text" name="category" value="{{ old('category') }}" required>

        <label>Available Copies</label>
        <input type="number" name="copies_available"
               value="{{ old('copies_available', 1) }}" min="0" required>

        <button type="submit">Save Book</button>
        <a href="{{ route('books.index') }}" class="btn danger">Cancel</a>
    </form>
</div>
@endsection
