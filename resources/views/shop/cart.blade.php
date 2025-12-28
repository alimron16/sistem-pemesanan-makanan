@extends('layouts.app')
@section('title','Keranjang Belanja')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Keranjang Belanja</h2>
            <a href="{{ route('shop.index') }}" class="btn btn-light text-muted rounded-pill"><i class="bi bi-arrow-left me-2"></i>Tambah Menu Lain</a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                @if(session('cart'))
                <table class="table table-modern align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end pe-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                        @php $subtotal = $details['price'] * $details['qty']; $total += $subtotal; @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $details['name'] }}</div>
                                <small class="text-muted">{{ $details['category'] }}</small>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('shop.updateCart', $id) }}" method="POST" class="d-inline-flex align-items-center justify-content-center">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="action" value="decrement" class="btn btn-sm btn-light border rounded-circle me-1 px-2 py-0" {{ $details['qty'] <= 1 ? 'disabled' : '' }}><i class="bi bi-dash"></i></button>
                                    <span class="badge bg-light text-dark border px-3 py-2">{{ $details['qty'] }}</span>
                                    <button type="submit" name="action" value="increment" class="btn btn-sm btn-light border rounded-circle ms-1 px-2 py-0"><i class="bi bi-plus"></i></button>
                                </form>
                            </td>
                            <td class="text-end">Rp {{ number_format($details['price'],0,',','.') }}</td>
                            <td class="text-end pe-4 fw-bold text-primary">Rp {{ number_format($subtotal,0,',','.') }}</td>
                        </tr>
                        @endforeach
                        <tr class="bg-light">
                            <td colspan="3" class="text-end fw-bold py-4">Total Pembayaran</td>
                            <td class="text-end pe-4 fw-bold fs-5 text-primary py-4">Rp {{ number_format($total,0,',','.') }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="p-4 text-end">
                    <form action="{{ route('shop.checkout') }}" method="POST">
                        @csrf
                        <button class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">Checkout Sekarang <i class="bi bi-arrow-right ms-2"></i></button>
                    </form>
                </div>
                @else
                <div class="text-center py-5">
                    <div class="bg-light rounded-circle d-inline-flex p-4 mb-3 text-muted">
                        <i class="bi bi-cart-x fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Keranjang Kosong</h4>
                    <p class="text-muted mb-4">Belum ada menu yang dipilih.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary rounded-pill px-4">Mulai Pesan</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection