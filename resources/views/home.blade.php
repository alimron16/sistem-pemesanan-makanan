@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
{{-- ================================================================= --}}
{{-- ========================= DASHBOARD ADMIN ========================= --}}
{{-- ================================================================= --}}
@if(Auth::user()->role == 'admin')
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Dashboard Admin</h2>
            <p class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}! Kelola seluruh sistem dari sini.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Card Pesanan -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm card-hover">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary me-3">
                            <i class="bi bi-receipt fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Pesanan</h5>
                    </div>
                    <p class="text-muted mb-4">Kelola pesanan masuk, lihat riwayat transaksi, dan buat pesanan baru.</p>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary w-100 rounded-pill">Lihat Pesanan</a>
                </div>
            </div>
        </div>

        <!-- Card Menu -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm card-hover">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning me-3">
                            <i class="bi bi-grid-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Menu Makanan</h5>
                    </div>
                    <p class="text-muted mb-4">Atur daftar menu, harga, stok, dan deskripsi makanan.</p>
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-warning w-100 rounded-pill text-dark">Kelola Menu</a>
                </div>
            </div>
        </div>

        <!-- Card Kategori -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm card-hover">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info me-3">
                            <i class="bi bi-tags-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-0">Kategori</h5>
                    </div>
                    <p class="text-muted mb-4">Buat dan edit kategori untuk mengelompokkan menu makanan.</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-info w-100 rounded-pill text-dark">Atur Kategori</a>
                </div>
            </div>
        </div>
    </div>

{{-- =================================================================== --}}
{{-- ========================= DASHBOARD KASIR ========================= --}}
{{-- =================================================================== --}}
@elseif(Auth::user()->role == 'cashier')
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Dashboard Kasir</h2>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}! Siap melayani pelanggan hari ini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card text-center p-5 shadow-sm border-0">
                <div class="card-body">
                    <h3 class="fw-bold">Transaksi Baru</h3>
                    <p class="text-muted mb-4">Mulai transaksi untuk pelanggan yang datang ke resto.</p>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg shadow-sm px-5 py-3"><i class="bi bi-plus-lg me-2"></i>Buat Pesanan Baru</a>
                </div>
            </div>
        </div>
        <div class="col-12">
            <h4 class="fw-bold mt-4">Daftar Pesanan Aktif</h4>
            <p class="text-muted">Berikut adalah pesanan yang sedang berjalan atau belum lunas.</p>
            {{-- Di sini bisa ditambahkan tabel pesanan aktif yang diambil dari controller --}}
            <div class="card table-card">
                <div class="card-body text-center p-5">
                    <i class="bi bi-receipt fs-1 text-muted mb-3"></i>
                    <p class="text-muted">Belum ada pesanan aktif.</p>
                </div>
            </div>
        </div>
    </div>

{{-- ====================================================================== --}}
{{-- ========================= DASHBOARD CUSTOMER ========================= --}}
{{-- ====================================================================== --}}
@elseif(Auth::user()->role == 'customer')
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p class="text-muted">Lihat menu dan lacak pesanan Anda di sini.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 text-center p-5 shadow-sm border-0 card-hover">
                <h4 class="fw-bold">Pesan Sekarang</h4>
                <p class="text-muted">Lihat daftar menu dan buat pesanan Anda secara online.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary mt-auto">Lihat Menu & Pesan</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 text-center p-5 shadow-sm border-0 card-hover">
                <h4 class="fw-bold">Riwayat Pesanan</h4>
                <p class="text-muted">Lihat status dan detail dari semua pesanan yang pernah Anda buat.</p>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary mt-auto">Pesanan Saya</a>
            </div>
        </div>
    </div>
@endif
@endsection
