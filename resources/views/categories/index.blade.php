@extends('layouts.app')
@section('title','Daftar Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Kategori</h2>
        <p class="text-muted">Kelola kategori menu makanan</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i>Tambah Kategori</a>
</div>

<div class="card table-card">
  <div class="card-body p-0">
    <table class="table table-modern table-hover align-middle">
      <thead>
        <tr><th>Nama</th><th>Slug</th><th class="text-end pe-4">Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($categories as $cat)
        <tr>
          <td>{{ $cat->name }}</td>
          <td>{{ $cat->slug }}</td>
          <td class="text-end pe-4">
            <a href="{{ route('categories.edit',$cat) }}" class="btn btn-sm btn-light text-warning rounded-circle" title="Edit"><i class="bi bi-pencil-fill"></i></a>
            <form action="{{ route('categories.destroy',$cat) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-light text-danger rounded-circle" onclick="return confirm('Yakin hapus?')" title="Hapus"><i class="bi bi-trash-fill"></i></button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
<div class="mt-4">
    {{ $categories->links() }}
</div>
@endsection