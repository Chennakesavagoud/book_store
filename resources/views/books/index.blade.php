@extends('layouts.admin')

@section('title', 'Books')

@section('content')
<style>
    .btn-add, .btn-view, .btn-edit, .btn-delete, .btn-back {
        display: inline-block;
        padding: 4px 10px;
        margin: 2px;
        text-decoration: none;
        font-size: 13px;
        border-radius: 3px;
    }
    .btn-add {
        background: #2c3e50;
        color: white;
        margin-bottom: 15px;
    }
    .btn-view {
        background: #3498db;
        color: white;
    }
    .btn-edit {
        background: #f39c12;
        color: white;
    }
    .btn-delete {
        background: #e74c3c;
        color: white;
        border: none;
        cursor: pointer;
    }
    .btn-back {
        background: #95a5a6;
        color: white;
        margin-top: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    th {
        background: #2c3e50;
        color: white;
    }
    .success-msg {
        color: green;
        margin-bottom: 15px;
    }
</style>

<h2>Book List</h2>
<br>
@if(session('success'))
    <div class="success-msg">{{ session('success') }}</div>
@endif

<a href="{{ route('books.create') }}" class="btn-add">+ Add New Book</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Category</th>
            <th>Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Availability</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" width="60" height="60" style="object-fit:cover;">
                @else
                    No Image
                @endif
            </td>
            <td>{{ $book->category->name ?? 'N/A' }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->price }}</td>
            <td>{{ $book->availability }}</td>
            <td>
                <a href="{{ route('books.show', $book->id) }}" class="btn-view">View</a>
                <a href="{{ route('books.edit', $book->id) }}" class="btn-edit">Edit</a>
                <form action="{{ route('books.delete', $book->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this book?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" style="text-align:center;">No books found. <a href="{{ route('books.create') }}">Add one now.</a></td>
        </tr>
    @endforelse
    </tbody>
</table>

<br>
<a href="{{ route('dashboard') }}" class="btn-back">← Back to Dashboard</a>
@endsection