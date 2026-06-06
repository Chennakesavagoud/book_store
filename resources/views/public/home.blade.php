@extends('layouts.public')

@section('title', 'Home - Online Book Store')

@section('content')
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h1>Welcome to BookStore</h1>
            <p class="lead">Discover your next favorite book</p>
        </div>
    </div>

    <!-- Recent Books Section -->
    <h3 class="mb-3">Books from Our Store</h3>
    <div class="row">
        @forelse($recentBooks as $book)
            <div class="col-md-4 col-lg-3">
                <div class="card book-card h-100">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-white">No Cover</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h6 class="card-title fw-bold">{{ $book->title }}</h6>
                        <p class="card-text small mb-1">
                            <strong>Author:</strong> {{ $book->author }}
                        </p>
                        <p class="card-text small mb-1">
                            <strong>Price:</strong> Rs: {{ $book->price }}
                        </p>
                        <a href="{{ route('public.books.show', $book->id) }}" class="btn btn-primary btn-sm mt-2">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>No books found yet.</p>
            </div>
        @endforelse
    </div>

    <!-- API Integration Section with Covers -->
    <div class="api-section">
        <h3>Books from OpenLibrary API</h3>
        <p class="small text-muted mt-2">Data provided by <a href="https://openlibrary.org/" target="_blank">OpenLibrary</a></p>

        <div class="row">
            @forelse($apiBooks as $apiBook)
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card h-100">
                        @php
                            $coverId = $apiBook['cover_i'] ?? null;
                            $coverUrl = $coverId ? "https://covers.openlibrary.org/b/id/{$coverId}-M.jpg" : null;
                        @endphp
                        @if($coverUrl)
                            <img src="{{ $coverUrl }}" class="card-img-top" alt="Book Cover" style="height: 180px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                <span class="text-muted">No Cover</span>
                            </div>
                        @endif
                        <div class="card-body">
                            <h6 class="card-title">{{ Str::limit($apiBook['title'] ?? 'No Title', 40) }}</h6>
                            <p class="card-text small">
                                <strong>Author:</strong> {{ $apiBook['author_name'][0] ?? 'Unknown' }}<br>
                                <strong>Year:</strong> {{ $apiBook['first_publish_year'] ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p>Unable to fetch API data at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection