@extends('layouts.app')

@section('title', 'Edit Buku – Book Catalog')
@section('page-title', 'Edit Buku')

@section('content')

<div class="page-header">
    <h2>Edit Buku</h2>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg,var(--warning),var(--secondary)); color:#fff;">
                <i class="bi bi-pencil-square"></i>
                <span>Form Edit Buku</span>
            </div>

            <div class="card-body">
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Judul Buku</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $book->title) }}"
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Penulis</label>
                        <input
                            type="text"
                            name="author"
                            class="form-control @error('author') is-invalid @enderror"
                            value="{{ old('author', $book->author) }}"
                        >
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ $book->category_id == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input
                            type="number"
                            name="published_year"
                            class="form-control @error('published_year') is-invalid @enderror"
                            value="{{ old('published_year', $book->published_year) }}"
                            min="1000" max="{{ date('Y') }}"
                        >
                        @error('published_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Buku
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
