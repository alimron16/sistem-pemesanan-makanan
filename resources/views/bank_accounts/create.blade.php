@extends('layouts.app')
@section('title','Tambah Rekening')
@section('content')
<div class="col-lg-6 mx-auto">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4">Tambah Rekening Pembayaran</h4>
            <form action="{{ route('bank-accounts.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Bank</label>
                    <input type="text" name="bank_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Atas Nama</label>
                    <input type="text" name="account_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Rekening</label>
                    <input type="text" name="account_number" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('bank-accounts.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
