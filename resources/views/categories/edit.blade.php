@extends('layouts.admin')

@section('title', 'Edit Category')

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
    input[type="text"] {
        width: 300px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    button {
        background: #2c3e50;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    .back-link {
        display: inline-block;
        margin-top: 15px;
        color: #3498db;
        text-decoration: none;
    }
</style>

<h2>Edit Category</h2>
<br>
@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')   <!-- THIS LINE WAS MISSING -->

    <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="name" value="{{ $category->name }}" placeholder="Update category name">
    </div>
    <button type="submit">Update Category</button>
</form>

<a href="{{ route('categories.index') }}" class="back-link">← Back to List</a>
@endsection