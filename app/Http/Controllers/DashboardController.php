<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();

        $totalCategories = Category::count();

        $latestBooks = Book::latest()->take(5)->get();

        $categoryData = Category::withCount('books')->get();

        return view(
            'dashboard',
            compact(
                'totalBooks',
                'totalCategories',
                'latestBooks',
                'categoryData'
            )
        );
    }
}