@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <div class="cards">
        <div class="card">
            <h3>Total Categories</h3>
            <p>{{ $totalCategories }}</p>
        </div>
        <div class="card">
            <h3>Total Books</h3>
            <p>{{ $totalBooks }}</p>
        </div>
        <div class="card">
            <h3>Available Books</h3>
            <p>{{ $availableBooks }}</p>
        </div>
    </div>
@endsection