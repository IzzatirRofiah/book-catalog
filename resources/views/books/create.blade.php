@extends('layouts.app')

@section('title', 'Tambah Buku – Book Catalog')
@section('page-title', 'Tambah Buku')

@section('content')

<div class="page-header">
    <h2>Tambah Buku</h2>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg,var(--primary),var(--primary-dark)); color:#fff;">
                <i class="bi bi-plus-circle"></i>
                <span>Form Tambah Buku</span>
            </div>

            <div class="card-body">
                <form action="{{ route('books.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Judul Buku</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            placeholder="Masukkan judul buku..."
                            value="{{ old('title') }}"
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
                            placeholder="Nama penulis..."
                            value="{{ old('author') }}"
                        >
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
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
                            placeholder="Contoh: 2023"
                            value="{{ old('published_year') }}"
                            min="1000" max="{{ date('Y') }}"
                        >
                        @error('published_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Buku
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
