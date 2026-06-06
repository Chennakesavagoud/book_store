@extends('layouts.public')

@section('title', 'All Books')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>All Books</h2>
        </div>
        <div class="col-md-4">
            <form method="GET" action="{{ route('public.books.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search by title or author" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <form method="GET" action="{{ route('public.books.index') }}" class="mb-3">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <label for="category" class="form-label">Filter by Category</label>
                <select name="category" id="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($books as $book)
            <div class="col-md-4 col-lg-3">
                <div class="card book-card h-100">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 180px;">
                            <span class="text-white">No Cover</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted">{{ $book->author }}</p>
                        <p class="card-text"><strong>Rs: {{ $book->price }}</strong></p>
                        <p class="small">Status: {{ $book->availability }}</p>
                        <a href="{{ route('public.books.show', $book->id) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>No books found matching your criteria.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $books->appends(request()->query())->links() }}
    </div>
@endsection