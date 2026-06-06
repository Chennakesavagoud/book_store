<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PublicHomeController extends Controller
{
    public function index()
    {
        // Get 6 most recent books from database
        $recentBooks = Book::with('category')->latest()->take(6)->get();

        // Call OpenLibrary API for popular books
        $apiBooks = $this->fetchBooksFromAPI('javascript');

        return view('public.home', compact('recentBooks', 'apiBooks'));
    }

    private function fetchBooksFromAPI($query)
    {
        try {
            $response = Http::get('https://openlibrary.org/search.json', [
                'q'     => $query,
                'limit' => 8
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['docs'] ?? [];
            }
        } catch (\Exception $e) {
            return [];
        }

        return [];
    }
}