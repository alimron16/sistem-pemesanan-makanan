@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Menu</h5>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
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
                <input type="text" name="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Kategori</label>
                <select name="category_id" class="form-select">
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if(old('category_id', $menu->category_id)==$cat->id) selected @endif>{{ $cat->name }}</option>
                  @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Kode Menu</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $menu->code) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Harga (Rp)</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="text" name="price" class="form-control" value="{{ number_format(old('price', $menu->price),0,',','.') }}" oninput="this.value=this.value.replace(/[^\d]/g,'')">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Stok</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $menu->stock) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-medium">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $menu->description) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-medium">Gambar Menu</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if($menu->image)
                  <img src="{{ asset('storage/'.$menu->image) }}" alt="Gambar Menu" class="img-thumbnail mt-2" style="max-width:150px;">
                @endif
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('menus.index') }}" class="btn btn-light text-muted">Batal</a>
                <button class="btn btn-primary px-4">Update Menu</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
@extends('layouts.app')
@section('title','Edit Menu')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Menu</h5>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('menus.update',$menu) }}" method="POST">
          @csrf @method('PUT')
          <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Nama Menu</label>
                <input type="text" name="name" value="{{ $menu->name }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Kategori</label>
                <select name="category_id" class="form-select">
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if($menu->category_id==$cat->id) selected @endif>{{ $cat->name }}</option>
                  @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Kode</label>
                <input type="text" name="code" value="{{ $menu->code }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Harga</label>
                <input type="number" name="price" value="{{ $menu->price }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium">Stok</label>
                <input type="number" name="stock" value="{{ $menu->stock }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-medium">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ $menu->description }}</textarea>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('menus.index') }}" class="btn btn-light text-muted">Batal</a>
                <button class="btn btn-success px-4">Update Menu</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection