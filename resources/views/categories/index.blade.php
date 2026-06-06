@extends('layouts.admin')

@section('title', 'Category List')

@section('content')
<style>
    /* Simple button styling */
    .btn-edit, .btn-delete, .btn-add {
        display: inline-block;
        padding: 4px 10px;
        margin: 2px;
        text-decoration: none;
        font-size: 14px;
        border-radius: 3px;
    }
    .btn-edit {
        background: #3498db;
        color: white;
        border: none;
    }
    .btn-delete {
        background: #e74c3c;
        color: white;
        border: none;
        cursor: pointer;
    }
    .btn-add {
        background: #2c3e50;
        color: white;
        margin-bottom: 15px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    th {
        background: #2c3e50;
        color: white;
    }
</style>

<h2>Category List</h2>
<br>
<a href="{{ route('categories.create') }}" class="btn-add">+ Add New Category</a>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn-edit">Edit</a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" onclick="return confirm('Delete this category?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection