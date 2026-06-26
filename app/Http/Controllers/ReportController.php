<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalCategories = Category::count();

        $categories = Category::withCount('books')->get();
        $books = Book::with('category')->get();

        return view('reports.index', compact(
            'totalBooks',
            'totalCategories',
            'categories',
            'books'
        ));
    }

    public function exportPdf()
    {
        $totalBooks = Book::count();
        $totalCategories = Category::count();

        $categories = Category::withCount('books')->get();
        $books = Book::with('category')->get();

        $pdf = Pdf::loadView('reports.pdf', compact(
            'totalBooks',
            'totalCategories',
            'categories',
            'books'
        ));

        return $pdf->download('laporan-buku.pdf');
    }
}