@extends('layouts.app')

@section('title', 'Kategori – Book Catalog')
@section('page-title', 'Kategori')

@section('content')

<div class="page-header">
    <h2>Data Kategori</h2>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Nama Kategori</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>
                    <td>
                        <span class="badge-category">
                            <i class="bi bi-tag"></i> {{ $category->name }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <a
                                href="{{ route('categories.edit', $category) }}"
                                class="btn btn-warning btn-sm"
                            >
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form
                                action="{{ route('categories.destroy', $category) }}"
                                method="POST"
                                class="m-0"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus kategori ini?')"
                                >
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        <div class="empty-state">
                            <i class="bi bi-tags"></i>
                            Belum ada kategori.
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $categories->links() }}
</div>

@endsection
