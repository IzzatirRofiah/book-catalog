<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        if ($request->sort == 'title') {
            $query->orderBy('title', 'asc');
        } elseif ($request->sort == 'year') {
            $query->orderBy('published_year', 'desc');
        } else {
            $query->latest();
        }

        $books = $query->paginate(10)->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'published_year' => 'required|integer'
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'published_year' => 'required|integer'
        ]);

        $book->update($request->all());

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diubah.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}