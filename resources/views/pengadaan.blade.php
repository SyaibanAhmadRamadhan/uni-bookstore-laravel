@extends('layouts.app')

@section('title', 'Pengadaan - UNI BOOKSTORE')

@section('content')
<h2 class="page-title">
    <i class="bi bi-clipboard-data-fill"></i> Laporan Kebutuhan Buku
</h2>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> 
    <strong>Informasi:</strong> Berikut adalah daftar buku yang perlu segera dibeli, diurutkan berdasarkan stok paling sedikit.
</div>

<!-- Tabel Kebutuhan Buku -->
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Buku</th>
                <th>Judul Buku</th>
                <th>Nama Penerbit</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok Tersisa</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukuItems as $index => $buku)
                <tr class="{{ $buku->stok < 10 ? 'table-danger' : ($buku->stok < 20 ? 'table-warning' : '') }}">
                    <td>{{ $index + 1 }}</td>
                    <td><span class="badge bg-secondary">{{ $buku->id }}</span></td>
                    <td><strong>{{ $buku->nama_buku }}</strong></td>
                    <td>
                        <i class="bi bi-building"></i> {{ $buku->penerbit->nama }}
                        <br>
                        <small class="text-muted">
                            <i class="bi bi-geo-alt"></i> {{ $buku->penerbit->alamat }}, {{ $buku->penerbit->kota }}
                            <br>
                            <i class="bi bi-telephone"></i> {{ $buku->penerbit->telepon }}
                        </small>
                    </td>
                    <td>{{ $buku->kategori }}</td>
                    <td>Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                    <td>
                        @if($buku->stok < 10)
                            <span class="badge bg-danger fs-6">{{ $buku->stok }} unit</span>
                        @elseif($buku->stok < 20)
                            <span class="badge bg-warning fs-6">{{ $buku->stok }} unit</span>
                        @else
                            <span class="badge bg-success fs-6">{{ $buku->stok }} unit</span>
                        @endif
                    </td>
                    <td>
                        @if($buku->stok < 10)
                            <span class="badge bg-danger">
                                <i class="bi bi-exclamation-triangle-fill"></i> URGENT
                            </span>
                        @elseif($buku->stok < 20)
                            <span class="badge bg-warning">
                                <i class="bi bi-exclamation-circle-fill"></i> PERLU SEGERA
                            </span>
                        @else
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle-fill"></i> AMAN
                            </span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Statistik -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger">{{ $bukuItems->where('stok', '<', 10)->count() }}</h3>
                <p class="mb-0">Buku Status URGENT</p>
                <small class="text-muted">(Stok < 10)</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h3 class="text-warning">{{ $bukuItems->where('stok', '>=', 10)->where('stok', '<', 20)->count() }}</h3>
                <p class="mb-0">Buku Perlu Segera</p>
                <small class="text-muted">(Stok 10-19)</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body text-center">
                <h3 class="text-success">{{ $bukuItems->where('stok', '>=', 20)->count() }}</h3>
                <p class="mb-0">Buku Stok Aman</p>
                <small class="text-muted">(Stok ≥ 20)</small>
            </div>
        </div>
    </div>
</div>

<!-- Tombol Export -->
<div class="mt-4 text-end">
    <button onclick="window.print()" class="btn btn-primary btn-lg">
        <i class="bi bi-printer"></i> Cetak Laporan
    </button>
</div>
@endsection

@section('styles')
<style>
    @media print {
        .navbar, .btn, .alert {
            display: none !important;
        }
        body {
            background: white !important;
        }
        .content-wrapper {
            box-shadow: none !important;
        }
    }
</style>
@endsection
