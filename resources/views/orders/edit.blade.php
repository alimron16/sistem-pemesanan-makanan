@extends('layouts.app')
@section('title','Detail Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Detail Pesanan <span class="text-primary">#{{ $order->order_no }}</span></h2>
        <p class="text-muted">Informasi lengkap mengenai pesanan ini</p>
    </div>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary rounded-pill shadow-sm"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
  <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
  <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
  <div class="card-body p-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h6 class="text-muted mb-1">Status Pesanan</h6>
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
            <span class="badge rounded-pill {{ $s['class'] }} px-3 py-2 fs-6 mb-2 d-inline-block">{{ $s['label'] }}</span>
            <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
              @if(Auth::user()->role == 'admin' || Auth::user()->role == 'cashier')
                @if($order->source == 'offline')
                  <form action="{{ route('orders.update', $order) }}" method="POST" class="w-100" style="max-width:320px;">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                      <select name="status" class="form-select form-select-sm rounded-pill shadow-sm px-3 fw-semibold">
                        <option value="unpaid" {{ $order->status=='unpaid' ? 'selected' : '' }}>🔶 Pending</option>
                        <option value="paid" {{ $order->status=='paid' ? 'selected' : '' }}>💳 Proses</option>
                        <option value="completed" {{ $order->status=='completed' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="cancelled" {{ $order->status=='cancelled' ? 'selected' : '' }}>❌ Batal</option>
                      </select>
                    </div>
                    <button class="btn btn-primary btn-sm rounded-pill w-100 d-flex align-items-center justify-content-center gap-2" type="submit" style="font-weight:600;letter-spacing:0.5px;">
                      <i class="bi bi-arrow-repeat"></i> <span>Update</span>
                    </button>
                  </form>
                  @if($order->status=='completed')
                    <a href="{{ route('orders.print', $order) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill mt-2"><i class="bi bi-printer"></i> Cetak Struk</a>
                  @endif
                @else
                  <form action="{{ route('orders.update', $order) }}" method="POST" class="w-100" style="max-width:320px;">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                      <select name="status" class="form-select form-select-sm rounded-pill shadow-sm px-3 fw-semibold">
                        <option value="unpaid" {{ $order->status=='unpaid' ? 'selected' : '' }}>🔶 Pending</option>
                        <option value="paid" {{ $order->status=='paid' ? 'selected' : '' }}>💳 Sudah Bayar</option>
                        <option value="dikirim" {{ $order->status=='dikirim' ? 'selected' : '' }}>🚚 Dikirim</option>
                        <option value="completed" {{ $order->status=='completed' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="cancelled" {{ $order->status=='cancelled' ? 'selected' : '' }}>❌ Batal</option>
                      </select>
                    </div>
                    <button class="btn btn-primary btn-sm rounded-pill w-100 d-flex align-items-center justify-content-center gap-2" type="submit" style="font-weight:600;letter-spacing:0.5px;">
                      <i class="bi bi-arrow-repeat"></i> <span>Update</span>
                    </button>
                  </form>
                  @if($order->status=='paid')
                    <form action="{{ route('orders.update', $order) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="verify_paid" value="1">
                      <button class="btn btn-success btn-sm rounded-pill px-3 d-flex align-items-center gap-1 mt-2"> <i class="bi bi-patch-check"></i> Verifikasi &amp; Tandai Dikirim</button>
                    </form>
                  @endif
                  @if($order->status=='dikirim')
                    <form action="{{ route('orders.update', $order) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="confirm_received" value="1">
                      <button class="btn btn-primary btn-sm rounded-pill px-3 d-flex align-items-center gap-1 mt-2"> <i class="bi bi-check2-circle"></i> Konfirmasi Pesanan Diterima</button>
                    </form>
                  @endif
                @endif
              @endif
            </div>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <h6 class="text-muted mb-1">Total Transaksi</h6>
            <h3 class="fw-bold text-primary">Rp {{ number_format($order->grand_total,0,',','.') }}</h3>
        </div>
    </div>


    <h5 class="fw-bold mb-3">Item Pesanan</h5>
    <div class="card table-card mb-4">
        <div class="card-body p-0">
        <table class="table table-modern table-hover align-middle">
          <thead>
            <tr>
                <th>Menu</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Harga</th>
                <th class="text-end">Subtotal</th>
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'cashier')
                <th class="text-end pe-4">Aksi</th>
                @endif
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
            <tr>
              <td class="fw-medium">{{ $item->menu->name }}</td>
              <td class="text-center"><span class="badge bg-light text-dark border">{{ $item->qty }}</span></td>
              <td class="text-end">Rp {{ number_format($item->price,0,',','.') }}</td>
              <td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
              @if(Auth::user()->role == 'admin' || Auth::user()->role == 'cashier')
              <td class="text-end pe-4">
                <form action="{{ route('orders.items.destroy', [$order, $item]) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-light text-danger rounded-circle" onclick="return confirm('Hapus item ini?')" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                </form>
              </td>
              @endif
            </tr>
            @endforeach
          </tbody>
        </table>
        </div>
    </div>

    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'cashier')
    <div class="mb-4">
      <form action="{{ route('orders.update', $order) }}" method="POST" class="row g-2 align-items-end">
        @csrf
        @method('PUT')
        <div class="col-md-5">
          <label for="menu_id" class="form-label">Menu</label>
          <select name="menu_id" id="menu_id" class="form-select" required>
            <option value="">Pilih Menu</option>
            @foreach($menus as $menu)
              <option value="{{ $menu->id }}">{{ $menu->name }} (Stok: {{ $menu->stock }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label for="qty" class="form-label">Qty</label>
          <input type="number" name="qty" id="qty" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Tambah Item</button>
        </div>
      </form>
    </div>
    @endif

    <h5 class="fw-bold mb-3">Pembayaran</h5>
    @if($order->source == 'offline' && (Auth::user()->role == 'admin' || Auth::user()->role == 'cashier'))
      {{-- Cashier/admin input pembayaran langsung --}}
      @include('payments.form',['order'=>$order])
    @elseif($order->source == 'online' && (Auth::user()->role == 'admin' || Auth::user()->role == 'cashier'))
      {{-- Verifikasi pembayaran online --}}
      <div class="alert alert-info">Pembayaran online, cek bukti transfer/QRIS customer di menu pembayaran.</div>
      @if($order->payments->count())
        <ul class="list-group mb-3">
          @foreach($order->payments as $pay)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span>
                <b>{{ strtoupper($pay->method) }}</b> -
                <span class="badge bg-{{ $pay->status == 'success' ? 'success' : ($pay->status == 'pending' ? 'warning' : 'danger') }}">{{ $pay->status }}</span>
                @if($pay->ref_no && $pay->method != 'cash')
                  <a href="{{ asset('storage/'.$pay->ref_no) }}" target="_blank" class="ms-2">Lihat Bukti</a>
                @endif
              </span>
              <span>Rp {{ number_format($pay->amount,0,',','.') }}</span>
            </li>
          @endforeach
        </ul>
        @if($order->status == 'unpaid')
        <form action="{{ route('orders.update', $order) }}" method="POST" class="d-inline-block">
          @csrf @method('PUT')
          <input type="hidden" name="status" value="paid">
          <button class="btn btn-success">Verifikasi & Tandai Lunas</button>
        </form>
        @endif
      @else
        <div class="alert alert-warning">Belum ada pembayaran customer.</div>
      @endif
    @else
      {{-- Customer lihat riwayat pembayaran --}}
      @if($order->payments->count())
        <ul class="list-group mb-3">
          @foreach($order->payments as $pay)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span>
                <b>{{ strtoupper($pay->method) }}</b> -
                <span class="badge bg-{{ $pay->status == 'success' ? 'success' : ($pay->status == 'pending' ? 'warning' : 'danger') }}">{{ $pay->status }}</span>
                @if($pay->ref_no && $pay->method != 'cash')
                  <a href="{{ asset('storage/'.$pay->ref_no) }}" target="_blank" class="ms-2">Lihat Bukti</a>
                @endif
              </span>
              <span>Rp {{ number_format($pay->amount,0,',','.') }}</span>
            </li>
          @endforeach
        </ul>
      @else
        <div class="alert alert-warning">Belum ada pembayaran.</div>
      @endif
    @endif
  </div>
</div>
@endsection