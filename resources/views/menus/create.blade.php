@extends('layouts.app')
@section('title','Tambah Menu')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Menu Baru</h5>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('menus.store') }}" method="POST">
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
          <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Nama Menu</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Nasi Goreng Spesial" required value="{{ old('name') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Kategori</label>
                <select name="category_id" class="form-select">
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if(old('category_id')==$cat->id) selected @endif>{{ $cat->name }}</option>
                  @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Kode Menu</label>
                <input type="text" name="code" class="form-control" placeholder="MG-001" value="{{ old('code') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Harga (Rp)</label>
                <input type="number" name="price" class="form-control" placeholder="0" value="{{ old('price') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Stok Awal</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock',100) }}">
            </div>
            <div class="col-12">
              <label class="form-label fw-medium">Deskripsi</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan detail menu...">{{ old('description') }}</textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-medium">Gambar Menu</label>
              <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('menus.index') }}" class="btn btn-light text-muted">Batal</a>
                <button class="btn btn-primary px-4">Simpan Menu</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection