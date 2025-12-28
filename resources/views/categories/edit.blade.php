@extends('layouts.app')
@section('title','Edit Kategori')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Edit Kategori</h5>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('categories.update',$category) }}" method="POST">
          @csrf @method('PUT')
          <div class="mb-3"><label class="form-label fw-medium">Nama</label><input type="text" name="name" value="{{ $category->name }}" class="form-control"></div>
          <div class="mb-4"><label class="form-label fw-medium">Slug</label><input type="text" name="slug" value="{{ $category->slug }}" class="form-control"></div>
          <div class="d-grid gap-2">
            <button class="btn btn-success">Update Kategori</button>
            <a href="{{ route('categories.index') }}" class="btn btn-light text-muted">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection