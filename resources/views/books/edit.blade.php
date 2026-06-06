@extends('layouts.admin')

@section('title', 'Edit Book')

@section('content')
<style>
    .form-group {
        margin-bottom: 15px;
    }
    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }
    input, select, textarea {
        width: 100%;
        max-width: 400px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    textarea {
        width: 100%;
        max-width: 500px;
        resize: vertical;
    }
    button {
        background: #2c3e50;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    .cancel-link {
        margin-left: 10px;
        color: #e74c3c;
        text-decoration: none;
    }
    .current-image {
        margin-bottom: 10px;
    }
    .error-list {
        color: red;
        margin-bottom: 15px;
    }
</style>

<h2>Edit Book</h2>
<br>
@if($errors->any())
    <div class="error-list">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Category</label>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $book->title) }}">
    </div>

    <div class="form-group">
        <label>Author</label>
        <input type="text" name="author" value="{{ old('author', $book->author) }}">
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $book->description) }}</textarea>
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="text" name="price" value="{{ old('price', $book->price) }}">
    </div>

    <div class="form-group">
        <label>Availability</label>
        <select name="availability">
            <option value="Available" {{ $book->availability == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Out Of Stock" {{ $book->availability == 'Out Of Stock' ? 'selected' : '' }}>Out Of Stock</option>
        </select>
    </div>

    <div class="form-group">
        <label>Current Image</label><br>
        @if($book->image)
            <img src="{{ asset('storage/' . $book->image) }}" width="120" class="current-image">
            <small>Upload a new image below to replace it.</small>
        @else
            <small>No image uploaded yet.</small>
        @endif
    </div>

    <div class="form-group">
        <label>New Image (jpg, jpeg, png — max 2MB)</label>
        <input type="file" name="image" accept="image/*">
    </div>

    <button type="submit">Update Book</button>
    <a href="{{ route('books.index') }}" class="cancel-link">Cancel</a>
</form>
@endsection