<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function store(Request $request, Order $order) {
        $data = $request->validate([
            'method' => 'required|in:cash,card,qris,transfer',
            'amount' => 'required|numeric|min:1',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method'   => $data['method'],
            'amount'   => $data['amount'],
            'status'   => 'success',
            'ref_no'   => Str::uuid(),
        ]);

        // update status order jika sudah lunas
        if ($order->payments()->sum('amount') >= $order->grand_total) {
            $order->update(['status'=>'paid']);
        }

        return back()->with('success','Pembayaran berhasil dicatat');
    }
}