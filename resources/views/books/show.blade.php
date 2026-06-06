@extends('layouts.admin')

@section('title', 'Book Details')

@section('content')
<style>
    .details p {
        margin-bottom: 10px;
    }
    .btn-edit, .btn-back {
        display: inline-block;
        padding: 5px 12px;
        text-decoration: none;
        border-radius: 3px;
        margin-top: 15px;
    }
    .btn-edit {
        background: #f39c12;
        color: white;
    }
    .btn-back {
        background: #95a5a6;
        color: white;
        margin-left: 10px;
    }
</style>

<h2>{{ $book->title }}</h2>
<br>
@if($book->image)
    <img src="{{ asset('storage/' . $book->image) }}" width="200" style="margin-bottom:15px; display:block;">
@endif

<div class="details">
    <p><strong>Category:</strong> {{ $book->category->name ?? 'N/A' }}</p>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Description:</strong> {{ $book->description }}</p>
    <p><strong>Price:</strong> {{ $book->price }}</p>
    <p><strong>Availability:</strong> {{ $book->availability }}</p>
</div>

<a href="{{ route('books.edit', $book->id) }}" class="btn-edit">Edit</a>
<a href="{{ route('books.index') }}" class="btn-back">Back to List</a>
@endsection