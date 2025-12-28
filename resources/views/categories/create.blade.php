@extends('layouts.app')
@section('title','Tambah Kategori')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Tambah Kategori</h5>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('categories.store') }}" method="POST">
          @csrf
          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <div class="mb-3">
            <label class="form-label fw-medium">Nama Kategori</label>
            <input type="text" name="name" class="form-control" placeholder="Contoh: Makanan Berat" value="{{ old('name') }}">
          </div>
          <div class="mb-4">
            <label class="form-label fw-medium">Slug (URL)
              <span class="text-muted small">(Slug adalah format URL unik, contoh: makanan-berat. Jika dikosongkan, akan otomatis diisi dari nama.)</span>
            </label>
            <input type="text" name="slug" class="form-control" placeholder="otomatis-dari-nama" value="{{ old('slug') }}">
          </div>
          <div class="d-grid gap-2">
            <button class="btn btn-primary">Simpan Kategori</button>
            <a href="{{ route('categories.index') }}" class="btn btn-light text-muted">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection