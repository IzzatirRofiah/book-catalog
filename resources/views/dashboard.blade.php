@extends('layouts.app')

@section('title', 'Dashboard – Book Catalog')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Welcome Banner --}}
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div style="font-size: 2.5rem;">👋</div>

            <div>
                <h5 class="fw-bold mb-1">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h5>

                <p class="text-muted mb-0">
                    Kelola koleksi buku dan kategori Anda dengan mudah melalui panel ini.
                </p>
            </div>
        </div>
    </div>
    
    {{-- Stat Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card stat-primary">
                <i class="bi bi-book stat-icon"></i>
                <div class="stat-value">{{ $totalBooks }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card stat-success">
                <i class="bi bi-tags stat-icon"></i>
                <div class="stat-value">{{ $totalCategories }}</div>
                <div class="stat-label">Total Kategori</div>
            </div>
        </div>
    </div>

<div class="row">

<div class="card mb-4">

    <div class="card-header bg-white">
        <i class="bi bi-bar-chart-fill text-primary"></i>
        <span class="section-title">
            Statistik Buku
        </span>
    </div>

    <div class="card-body">

        <div class="row">

            {{-- Grafik --}}
            <div class="col-lg-8 border-end">

                <canvas id="categoryChart" height="180"></canvas>

            </div>

            {{-- Buku Terbaru --}}
            <div class="col-lg-4">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-clock-history"></i>
                    Buku Terbaru
                </h6>

                <div class="table-responsive">

                    <table class="table table-sm align-middle">

                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Penulis</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($latestBooks as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        Belum ada data buku.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('categoryChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: [
                @foreach ($categoryData as $category)
                    "{{ $category->name }}",
                @endforeach
            ],

            datasets: [{
                label: 'Jumlah Buku',
                data: [
                    @foreach ($categoryData as $category)
                        {{ $category->books_count }},
                    @endforeach
                ],

                backgroundColor: [
                    '#7F5539',
                    '#9C6644',
                    '#B08968',
                    '#DDB892',
                    '#A26745',
                    '#6F4E37'
                ],

                borderRadius: 8,
                borderSkipped: false
            }]
        },

        options: {
            indexAxis: 'y', // ← membuat grafik horizontal

            responsive: true,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                },

                y: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush