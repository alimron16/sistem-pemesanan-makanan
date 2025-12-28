@extends('layouts.app')
@section('title','Struk Pesanan')
@section('content')
<div class="container py-4" style="max-width:400px;">
  <div class="border rounded-3 p-4 shadow-sm bg-white">
    <h4 class="fw-bold text-center mb-2">STRUK PEMESANAN</h4>
    <div class="mb-2 small text-center text-muted">No: #{{ $order->order_no }}</div>
    <hr>
        @php
          $payment = $order->payments()->where('status','success')->latest()->first();
        @endphp
        <div class="mb-2">Metode Pembayaran: <b>{{ strtoupper($payment->method ?? '-') }}</b></div>
        @if(($payment && $payment->method == 'cash'))
          <div class="mb-2">Total Uang: Rp {{ number_format($payment->amount,0,',','.') }}</div>
          <div class="mb-2">Kembalian: Rp {{ number_format(($payment->amount - $order->grand_total),0,',','.') }}</div>
        @endif
    <div class="mb-2">Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</div>
    <div class="mb-2">Kasir: {{ optional($order->cashier)->name ?? '-' }}</div>
    <hr>
    <table class="table table-borderless table-sm mb-2">
      <thead>
        <tr>
          <th>Menu</th>
          <th class="text-end">Qty</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $item)
        <tr>
          <td>{{ $item->menu->name }}</td>
          <td class="text-end">{{ $item->qty }}</td>
          <td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <hr>
    <div class="d-flex justify-content-between fw-bold mb-2">
      <span>Total</span>
      <span>Rp {{ number_format($order->grand_total,0,',','.') }}</span>
    </div>
    <div class="text-center mt-3">
      <small class="text-muted">Terima kasih telah berbelanja!</small>
    </div>
  </div>
</div>
<script>
  window.onload = function() {
    window.print();
  }
</script>
@endsection
