@extends('layouts.app')
@section('title','Pesan Makanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Pesan Makanan</h2>
        <p class="text-muted">Pilih menu favoritmu dan pesan sekarang</p>
    </div>
    <a href="{{ route('shop.cart') }}" class="btn btn-outline-primary shadow-sm position-relative">
        <i class="bi bi-cart-fill me-2"></i>Keranjang
        @if(session('cart'))
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            {{ count(session('cart')) }}
        </span>
        @endif
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4">
    @foreach($menus as $menu)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 card-hover overflow-hidden border-0 shadow-sm">
            <div class="d-flex align-items-center justify-content-center position-relative" style="height: 180px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                <i class="bi bi-image text-secondary fs-1 opacity-50"></i>
            </div>
            <div class="card-body d-flex flex-column p-4">
                <div class="mb-2">
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 py-1 small">{{ $menu->category->name }}</span>
                </div>
                <h5 class="card-title fw-bold mb-1 text-truncate">{{ $menu->name }}</h5>
                <p class="text-muted small mb-3">{{ Str::limit($menu->description, 50) }}</p>
                
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <h5 class="text-primary fw-bold mb-0">Rp {{ number_format($menu->price,0,',','.') }}</h5>
                    <form action="{{ route('shop.add', $menu->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary btn-sm rounded-pill px-3"><i class="bi bi-plus-lg me-1"></i>Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">
    {{ $menus->links() }}
</div>
@endsection