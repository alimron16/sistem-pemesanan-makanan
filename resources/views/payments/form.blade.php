<div class="card mb-3">
  <div class="card-body">
    <form action="{{ route('orders.payments.store', $order) }}" method="POST" class="row g-2 align-items-end justify-content-end">
      @csrf
      <div class="col-md-4">
        <label for="amount" class="form-label">Jumlah Bayar</label>
        <div class="input-group mb-2">
          <span class="input-group-text">Rp</span>
          <input type="text" class="form-control" value="{{ number_format($order->grand_total,0,',','.') }}" readonly>
        </div>
        <div id="cash-amount-group" style="display:none;">
          <label for="cash_amount" class="form-label">Uang Tunai Diterima</label>
          <div class="input-group mb-2">
            <span class="input-group-text">Rp</span>
            <input type="number" min="0" step="100" name="amount" id="cash_amount" class="form-control" placeholder="Masukkan nominal tunai" oninput="hitungKembalian()">
          </div>
          <div class="small text-muted">Kembalian: <span id="kembalian-view">Rp 0</span></div>
        </div>
        <input type="hidden" name="amount" value="{{ $order->grand_total }}" id="default-amount">
      </div>
      <div class="col-md-4">
        <label for="method" class="form-label">Metode Pembayaran</label>
        <select name="method" id="method" class="form-select" required onchange="togglePaymentInfo()">
          @if(Auth::user()->role == 'admin' || Auth::user()->role == 'cashier')
            <option value="cash">Tunai</option>
          @endif
          <option value="qris">QRIS</option>
          <option value="transfer">Transfer</option>
        </select>
      </div>
      <div class="col-12" id="qris-info" style="display:none;">
        <label class="form-label">Scan QRIS</label>
        <div class="border rounded p-3 text-center bg-light">
          <img src="/assets/img/qris-sample.png" alt="QRIS" style="max-width:200px;">
          <div class="small text-muted mt-2">Scan QR ini dengan aplikasi pembayaran Anda.</div>
        </div>
      </div>
      <div class="col-12" id="transfer-info" style="display:none;">
        <label class="form-label">Transfer ke Rekening</label>
        <div class="border rounded p-3 bg-light">
          @php $banks = \App\Models\BankAccount::where('is_active',1)->get(); @endphp
          @foreach($banks as $acc)
            <div class="mb-2">
              <strong>{{ $acc->bank_name }}</strong><br>
              a.n. {{ $acc->account_name }}<br>
              No: {{ $acc->account_number }}
            </div>
          @endforeach
        </div>
      </div>



      <div class="row mt-4">
        <div class="col-12 d-flex flex-wrap gap-2 justify-content-end align-items-center">
          <button type="submit" class="btn btn-success">Bayar</button>
        </div>
      </div>
    </form>
    <script>
    function togglePaymentInfo() {
      var method = document.getElementById('method').value;
      document.getElementById('qris-info').style.display = (method === 'qris') ? '' : 'none';
      document.getElementById('transfer-info').style.display = (method === 'transfer') ? '' : 'none';
      var cashGroup = document.getElementById('cash-amount-group');
      var defaultAmount = document.getElementById('default-amount');
      if (cashGroup) {
        if (method === 'cash') {
          cashGroup.style.display = '';
          defaultAmount.disabled = true;
          document.getElementById('cash_amount').required = true;
        } else {
          cashGroup.style.display = 'none';
          defaultAmount.disabled = false;
          document.getElementById('cash_amount').required = false;
        }
      }
    }
    function hitungKembalian() {
      var cash = parseInt(document.getElementById('cash_amount').value || 0);
      var total = {{ $order->grand_total }};
      var kembali = cash - total;
      document.getElementById('kembalian-view').innerText = 'Rp ' + (kembali > 0 ? kembali.toLocaleString('id-ID') : '0');
    }
    document.addEventListener('DOMContentLoaded', function() {
      togglePaymentInfo();
      document.getElementById('method').addEventListener('change', togglePaymentInfo);
    });
    </script>
    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'cashier')
    <div class="d-flex flex-wrap gap-2 justify-content-end align-items-center mt-2">
      <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Batalkan Pesanan</button>
      </form>
    </div>
    @endif

  <script>
    function togglePaymentInfo() {
      var method = document.getElementById('method').value;
      document.getElementById('qris-info').style.display = (method === 'qris') ? '' : 'none';
      document.getElementById('transfer-info').style.display = (method === 'transfer') ? '' : 'none';
    }
    document.addEventListener('DOMContentLoaded', function() {
      togglePaymentInfo();
      document.getElementById('method').addEventListener('change', togglePaymentInfo);
    });
  </script>
</div>
