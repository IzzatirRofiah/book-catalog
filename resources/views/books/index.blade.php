@extends('layouts.app')

@section('title', 'Data Buku – Book Catalog')
@section('page-title', 'Data Buku')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <h2>Data Buku</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Buku
    </a>
</div>

{{-- Flash Message --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Search & Filter --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('books.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            class="form-control border-start-0 ps-0"
                            placeholder="Cari judul atau penulis..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="">Urutkan</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Judul A–Z</option>
                        <option value="year"  {{ request('sort') == 'year'  ? 'selected' : '' }}>Tahun Terbaru</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td class="text-muted">{{ ($books->currentPage() - 1) * $books->perPage() + $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>
                        <span class="badge-category">{{ $book->category->name }}</span>
                    </td>
                    <td>{{ $book->published_year }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus buku ini?')"
                                >
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-book"></i>
                            Belum ada data buku.
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-end mt-4">
    {{ $books->links() }}
</div>

@endsection
