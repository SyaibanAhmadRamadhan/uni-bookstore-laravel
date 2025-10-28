@extends('layouts.app')

@section('title', 'Admin - UNI BOOKSTORE')

@section('content')
<h2 class="page-title">
    <i class="bi bi-gear-fill"></i> Pengolahan Data
</h2>

<!-- Tabs Navigation -->
<ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="buku-tab" data-bs-toggle="tab" data-bs-target="#buku" 
                type="button" role="tab">
            <i class="bi bi-book"></i> Data Buku
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="penerbit-tab" data-bs-toggle="tab" data-bs-target="#penerbit" 
                type="button" role="tab">
            <i class="bi bi-building"></i> Data Penerbit
        </button>
    </li>
</ul>

<!-- Tabs Content -->
<div class="tab-content" id="adminTabContent">
    @include('admin.partials.buku-table')
    @include('admin.partials.penerbit-table')
</div>

<!-- Modals -->
@include('admin.modals.add-buku')
@include('admin.modals.edit-buku')
@include('admin.modals.add-penerbit')
@include('admin.modals.edit-penerbit')
@endsection

@section('scripts')
@include('admin.scripts.admin-scripts')
@endsection
