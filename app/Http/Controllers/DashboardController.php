<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();

        $totalBooks = Book::count();

        $availableBooks = Book::where('availability', 'Available')
                            ->count();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalBooks',
            'availableBooks'
        ));
    }
}