@extends('layouts.app')
@section('title','Daftar Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Menu</h2>
        <p class="text-muted">Atur menu makanan yang tersedia</p>
    </div>
    <a href="{{ route('menus.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i>Tambah Menu</a>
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
        <div class="card h-100 card-hover overflow-hidden">
                        <div class="d-flex align-items-center justify-content-center position-relative" style="height: 180px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                                @if($menu->image)
                                    <img src="{{ asset('storage/'.$menu->image) }}" alt="Gambar Menu" class="img-fluid h-100" style="max-height:170px; max-width:100%; object-fit:cover;">
                                @else
                                    <i class="bi bi-image text-secondary fs-1 opacity-50"></i>
                                @endif
                                <span class="position-absolute top-0 end-0 badge bg-white text-dark shadow-sm m-3 rounded-pill">
                                        Stok: {{ $menu->stock }}
                                </span>
                        </div>
            <div class="card-body d-flex flex-column">
                <div class="mb-2">
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 py-1 small">{{ $menu->category->name }}</span>
                </div>
                <h5 class="card-title fw-bold mb-1 text-truncate">{{ $menu->name }}</h5>
                <p class="text-muted small mb-3">{{ $menu->code }}</p>
                
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <h5 class="text-primary fw-bold mb-0">Rp {{ number_format($menu->price,0,',','.') }}</h5>
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                            <li><a class="dropdown-item" href="{{ route('menus.edit',$menu) }}"><i class="bi bi-pencil me-2 text-warning"></i> Edit</a></li>
                            <li>
            <form action="{{ route('menus.destroy',$menu) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash me-2"></i> Hapus</button>
            </form>
                            </li>
                        </ul>
                    </div>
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