@extends('layouts.app')
@section('title', Auth::user()->role == 'customer' ? 'Pesanan Saya' : 'Daftar Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        @if(Auth::user()->role == 'customer')
            <h2 class="fw-bold mb-1">Riwayat Pesanan Saya</h2>
            <p class="text-muted">Semua transaksi yang pernah Anda buat</p>
        @else
            <h2 class="fw-bold mb-1">Riwayat Pesanan</h2>
            <p class="text-muted">Pantau semua transaksi pesanan</p>
        @endif
    </div>
    @if(Auth::user()->role != 'customer')
        <a href="{{ route('orders.create') }}" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i>Buat Pesanan</a>
    @endif
</div>

<div class="card table-card">
  <div class="card-body p-0">
    <table class="table table-modern table-hover align-middle">
      <thead>
        <tr>
            <th>No Pesanan</th>
            @if(Auth::user()->role != 'customer')
              <th>Kasir</th>
              <th>Asal</th>
            @endif
            <th>Status</th>
            <th>Total</th>
            <th class="text-end pe-4">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($orders as $order)
        <tr class="cursor-pointer">
          <td class="fw-bold text-primary">#{{ $order->order_no }}</td>
          @if(Auth::user()->role != 'customer')
            <td>{{ optional($order->cashier)->name ?? '-' }}</td>
            <td>
                @if($order->source == 'online')
                    <span class="badge bg-info text-light">Online</span>
                @else
                    <span class="badge bg-secondary">Offline</span>
                @endif
            </td>
          @endif
          <td>
            @php
              $statusMap = [
                'unpaid' => ['label' => 'Pending', 'class' => 'bg-warning text-dark'],
                'paid' => ['label' => 'Sudah Bayar', 'class' => 'bg-primary'],
                'dikirim' => ['label' => 'Dikirim', 'class' => 'bg-info text-light'],
                'completed' => ['label' => 'Selesai', 'class' => 'bg-success'],
                'cancelled' => ['label' => 'Batal', 'class' => 'bg-danger'],
                'draft' => ['label' => 'Draft', 'class' => 'bg-secondary'],
                'settled' => ['label' => 'Lunas', 'class' => 'bg-success'],
              ];
              $s = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-secondary'];
            @endphp
            <span class="badge rounded-pill {{ $s['class'] }} px-3">{{ $s['label'] }}</span>
          </td>
          <td class="fw-bold">Rp {{ number_format($order->grand_total,0,',','.') }}</td>
          <td class="text-end pe-4">
            {{-- Customer hanya bisa melihat detail --}}
            @if(Auth::user()->role == 'customer')
                <a href="{{ route('orders.edit',$order) }}" class="btn btn-sm btn-light text-primary rounded-circle" title="Lihat Detail"><i class="bi bi-eye-fill"></i></a>
            @else
            {{-- Admin & Kasir bisa edit dan hapus --}}
                <a href="{{ route('orders.edit',$order) }}" class="btn btn-sm btn-light text-primary rounded-circle" title="Detail"><i class="bi bi-eye-fill"></i></a>
                @if(Auth::user()->role == 'admin')
                    <form action="{{ route('orders.destroy',$order) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-light text-danger rounded-circle" onclick="return confirm('Yakin hapus?')" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                    </form>
                @endif
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection