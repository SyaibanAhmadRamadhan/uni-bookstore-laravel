@extends('layouts.app')

@section('title', 'Home - UNI BOOKSTORE')

@section('content')
<h2 class="page-title">
    <i class="bi bi-house-door-fill"></i> Daftar Buku
</h2>

<!-- Form Pencarian -->
<div class="row mb-4">
    <div class="col-md-8 mx-auto">
        <form action="{{ route('home') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-lg" 
                   placeholder="Cari nama buku..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-search"></i> Cari
            </button>
            @if($search)
                <a href="{{ route('home') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-x-circle"></i>
                </a>
            @endif
        </form>
    </div>
</div>

@if($search)
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong>
        ({{ $bukuItems->count() }} buku ditemukan)
    </div>
@endif

<!-- Tabel Buku -->
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>ID Buku</th>
                <th>Kategori</th>
                <th>Nama Buku</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Penerbit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukuItems as $buku)
                <tr>
                    <td><span class="badge bg-secondary">{{ $buku->id }}</span></td>
                    <td>{{ $buku->kategori }}</td>
                    <td><strong>{{ $buku->nama_buku }}</strong></td>
                    <td>Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                    <td>
                        @if($buku->stok < 15)
                            <span class="badge bg-danger">{{ $buku->stok }}</span>
                        @else
                            <span class="badge bg-success">{{ $buku->stok }}</span>
                        @endif
                    </td>
                    <td>{{ $buku->penerbit->nama }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">
                            @if($search)
                                Tidak ada buku yang ditemukan dengan kata kunci "{{ $search }}"
                            @else
                                Tidak ada data buku
                            @endif
                        </p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 text-muted">
    <i class="bi bi-info-circle"></i> Total: <strong>{{ $bukuItems->count() }}</strong> buku
</div>
@endsection
