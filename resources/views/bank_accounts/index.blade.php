@extends('layouts.app')
@section('title','Daftar Rekening Pembayaran')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Daftar Rekening Pembayaran</h2>
    <a href="{{ route('bank-accounts.create') }}" class="btn btn-primary rounded-pill">Tambah Rekening</a>
</div>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <table class="table table-modern align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Bank</th>
                    <th>Atas Nama</th>
                    <th>No. Rekening</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($accounts as $account)
                <tr>
                    <td>{{ $account->bank_name }}</td>
                    <td>{{ $account->account_name }}</td>
                    <td>{{ $account->account_number }}</td>
                    <td>
                        @if($account->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('bank-accounts.edit', $account) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('bank-accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus rekening ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
