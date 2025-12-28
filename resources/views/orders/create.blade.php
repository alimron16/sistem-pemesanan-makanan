@extends('layouts.app')
@section('title','Buat Pesanan')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm text-center p-4">
      <div class="card-body">
        <div class="mb-4">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                <i class="bi bi-basket2-fill fs-1"></i>
            </div>
        </div>
        <h3 class="fw-bold mb-2">Pesanan Baru</h3>
        <p class="text-muted mb-4">Mulai transaksi baru untuk pelanggan. Klik tombol di bawah untuk membuat nomor pesanan.</p>
        
        <form action="{{ route('orders.store') }}" method="POST" class="d-grid gap-2">
          @csrf
          <button class="btn btn-primary btn-lg shadow-sm py-3">Buat Pesanan Sekarang</button>
          <a href="{{ route('orders.index') }}" class="btn btn-light text-muted py-3">Batal & Kembali</a>
        </form>
        @if(session('success') && isset($order))
        <hr>
        <h5 class="fw-bold mb-3">Pembayaran</h5>
        @include('payments.form',['order'=>$order])
        @endif
      </div>
    </div>
  </div>
</div>
@endsection