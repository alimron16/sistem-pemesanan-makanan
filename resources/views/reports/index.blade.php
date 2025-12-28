
@extends('layouts.app')
@section('title','Laporan Penjualan')

@section('content')
<div class="container-fluid px-0">
  <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
          <h2 class="fw-bold mb-1">Laporan Penjualan</h2>
          <p class="text-muted">Rekap seluruh transaksi, menu, dan statistik</p>
      </div>
  </div>

  <form method="GET" class="row g-3 mb-4">
      <div class="col-md-3">
          <label class="form-label">Dari Tanggal</label>
          <input type="date" name="date_start" class="form-control" value="{{ $dateStart }}">
      </div>
      <div class="col-md-3">
          <label class="form-label">Sampai Tanggal</label>
          <input type="date" name="date_end" class="form-control" value="{{ $dateEnd }}">
      </div>
      <div class="col-md-2 align-self-end">
          <button class="btn btn-primary w-100">Filter</button>
      </div>
  </form>

  <div class="row mb-4 g-3">
      <div class="col-md-2">
          <div class="card table-card text-center h-100">
              <div class="card-body">
                  <div class="fw-bold text-muted">Total Transaksi</div>
                  <h4 class="fw-bold text-primary mb-0">{{ $totalOrder }}</h4>
              </div>
          </div>
      </div>
      <div class="col-md-2">
          <div class="card table-card text-center h-100">
              <div class="card-body">
                  <div class="fw-bold text-muted">Total Pendapatan</div>
                  <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalIncome,0,',','.') }}</h4>
              </div>
          </div>
      </div>
      <div class="col-md-2">
          <div class="card table-card text-center h-100">
              <div class="card-body">
                  <div class="fw-bold text-muted">Total Menu</div>
                  <h4 class="fw-bold mb-0">{{ $totalMenu }}</h4>
              </div>
          </div>
      </div>
      <div class="col-md-2">
          <div class="card table-card text-center h-100">
              <div class="card-body">
                  <div class="fw-bold text-muted">Total Kategori</div>
                  <h4 class="fw-bold mb-0">{{ $totalCategory }}</h4>
              </div>
          </div>
      </div>
      <div class="col-md-2">
          <div class="card table-card text-center h-100">
              <div class="card-body">
                  <div class="fw-bold text-muted">Total Item Terjual</div>
                  <h4 class="fw-bold mb-0">{{ $totalItem }}</h4>
              </div>
          </div>
      </div>
  </div>

  <div class="card table-card mb-4">
      <div class="card-header bg-white fw-bold">Top 5 Menu Terlaris</div>
      <div class="card-body p-0">
          <div class="table-responsive">
              <table class="table table-modern mb-0 align-middle">
                  <thead class="align-middle"><tr><th>Menu</th><th>Jumlah Terjual</th></tr></thead>
                  <tbody>
                      @foreach($topMenus as $item)
                      <tr>
                          <td>{{ $item->menu->name ?? '-' }}</td>
                          <td>{{ $item->total_qty }}</td>
                      </tr>
                      @endforeach
                  </tbody>
              </table>
          </div>
      </div>
  </div>

  <div class="card table-card">
      <div class="card-header bg-white fw-bold">Detail Transaksi</div>
      <div class="card-body p-0">
          <div class="table-responsive">
              <table class="table table-modern mb-0 align-middle">
                  <thead class="align-middle">
                      <tr>
                          <th>No</th>
                          <th>Tanggal</th>
                          <th>No. Order</th>
                          <th>Customer</th>
                          <th>Kasir</th>
                          <th>Status</th>
                          <th>Total</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($orders as $order)
                      <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                          <td>{{ $order->order_no }}</td>
                          <td>{{ $order->user->name ?? '-' }}</td>
                          <td>{{ $order->cashier->name ?? '-' }}</td>
                          <td>{{ $order->status }}</td>
                          <td>Rp {{ number_format($order->grand_total,0,',','.') }}</td>
                      </tr>
                      @endforeach
                  </tbody>
              </table>
          </div>
      </div>
  </div>
</div>
@endsection
