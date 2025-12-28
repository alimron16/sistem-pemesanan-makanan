@extends('layouts.app')
@section('title','Pembayaran Pesanan')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Pembayaran Pesanan Online</h4>
                <form action="{{ route('shop.pay') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="method" class="form-select" required>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3" id="qris-info" style="display:none;">
                        <label class="form-label">Scan QRIS</label>
                        <div class="border rounded p-3 text-center bg-light">
                            <img src="/assets/img/qris-sample.png" alt="QRIS" style="max-width:200px;">
                            <div class="small text-muted mt-2">Scan QR ini dengan aplikasi pembayaran Anda.</div>
                        </div>
                    </div>
                    <div class="mb-3" id="transfer-info" style="display:none;">
                        <label class="form-label">Transfer ke Rekening</label>
                        <div class="border rounded p-3 bg-light">
                            @foreach($bankAccounts as $acc)
                                <div class="mb-2">
                                    <strong>{{ $acc->bank_name }}</strong><br>
                                    a.n. {{ $acc->account_name }}<br>
                                    No: {{ $acc->account_number }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="proof" class="form-control" accept="image/*" required>
                    </div>
                    <button class="btn btn-primary w-100">Kirim Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const method = document.querySelector('select[name="method"]');
        const qris = document.getElementById('qris-info');
        const transfer = document.getElementById('transfer-info');
        function toggleInfo() {
            if(method.value === 'qris') {
                qris.style.display = '';
                transfer.style.display = 'none';
            } else {
                qris.style.display = 'none';
                transfer.style.display = '';
            }
        }
        method.addEventListener('change', toggleInfo);
        toggleInfo();
    });
</script>
@endsection
