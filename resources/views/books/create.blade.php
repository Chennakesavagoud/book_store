@extends('layouts.admin')

@section('title', 'Add Book')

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
    .error-list {
        color: red;
        margin-bottom: 15px;
    }
</style>

<h2>Add Book</h2>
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

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Category</label>
        <select name="category_id">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Book title">
    </div>

    <div class="form-group">
        <label>Author</label>
        <input type="text" name="author" value="{{ old('author') }}" placeholder="Author name">
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Brief description">{{ old('description') }}</textarea>
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="text" name="price" value="{{ old('price') }}" placeholder="e.g., 29.99">
    </div>

    <div class="form-group">
        <label>Availability</label>
        <select name="availability">
            <option value="Available" {{ old('availability') == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Out Of Stock" {{ old('availability') == 'Out Of Stock' ? 'selected' : '' }}>Out Of Stock</option>
        </select>
    </div>

    <div class="form-group">
        <label>Image (jpg, jpeg, png — max 2MB)</label>
        <input type="file" name="image" accept="image/*">
    </div>

    <button type="submit">Save Book</button>
    <a href="{{ route('books.index') }}" class="cancel-link">Cancel</a>
</form>
@endsection