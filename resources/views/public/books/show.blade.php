@extends('layouts.public')

@section('title', $book->title)

@section('content')
    <div class="row">
        <div class="col-md-4">
            @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" class="img-fluid rounded shadow" alt="{{ $book->title }}">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                    No Cover Image
                </div>
            @endif
        </div>
        <div class="col-md-8">
            <h1>{{ $book->title }}</h1>
            <p class="lead">by {{ $book->author }}</p>
            <hr>
            <p><strong>Category:</strong> {{ $book->category->name ?? 'Uncategorized' }}</p>
            <p><strong>Price:</strong> Rs: {{ $book->price }}</p>
            <p><strong>Availability:</strong> 
                @if($book->availability == 'Available')
                    <span class="badge bg-success">In Stock</span>
                @else
                    <span class="badge bg-danger">Out of Stock</span>
                @endif
            </p>
            <p><strong>Description:</strong></p>
            <p>{{ $book->description }}</p>
            <a href="{{ route('public.books.index') }}" class="btn btn-secondary">← Back to Books</a>
        </div>
    </div>
@endsection