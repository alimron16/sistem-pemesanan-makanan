<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class ShopController extends Controller
{

    public function paymentForm($orderId)
    {
        $order = Order::findOrFail($orderId);
        // Hanya customer pemilik pesanan yang boleh akses
        if (auth()->user()->role !== 'customer' || $order->user_id !== auth()->id()) {
            abort(403);
        }
        $bankAccounts = \App\Models\BankAccount::where('is_active', 1)->get();
        return view('shop.payment', compact('order', 'bankAccounts'));
    }

    public function pay(Request $request)
    {
        $request->validate([
            'method' => 'required|in:qris,transfer',
            'proof' => 'required|image|max:2048',
            'order_id' => 'required|exists:orders,id',
        ]);
        $order = Order::findOrFail($request->order_id);
        if (auth()->user()->role !== 'customer' || $order->user_id !== auth()->id()) {
            abort(403);
        }
        $path = $request->file('proof')->store('payment_proofs', 'public');
        \App\Models\Payment::create([
            'order_id' => $order->id,
            'method' => $request->input('method'),
            'amount' => $order->grand_total,
            'status' => 'pending',
            'ref_no' => $path,
        ]);
        $order->update(['status' => 'unpaid']);
        return redirect()->route('orders.index')->with('success', 'Bukti pembayaran berhasil dikirim, menunggu verifikasi admin.');
    }
    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (!isset($cart[$id])) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan di keranjang.');
        }

        if ($request->action === 'increment') {
            $cart[$id]['qty']++;
        } elseif ($request->action === 'decrement' && $cart[$id]['qty'] > 1) {
            $cart[$id]['qty']--;
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Jumlah menu di keranjang diperbarui.');
    }
    public function index()
    {
        $menus = Menu::where('stock', '>', 0)->paginate(12);
        return view('shop.index', compact('menus'));
    }

    public function addToCart(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                "name" => $menu->name,
                "qty" => 1,
                "price" => $menu->price,
                "category" => $menu->category->name ?? '-'
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Menu ditambahkan ke keranjang!');
    }

    public function cart()
    {
        return view('shop.cart');
    }

    public function checkout()
    {
        $cart = session()->get('cart');
        if(!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        $order = null;
        DB::transaction(function() use ($cart, &$order) {
            $total = 0;
            foreach($cart as $id => $details) {
                $total += $details['price'] * $details['qty'];
            }

            $order = Order::create([
                'order_no' => 'ORD-' . strtoupper(Str::random(6)),
                'user_id' => Auth::id(),
                'status' => 'unpaid',
                'grand_total' => $total,
                'source' => 'online',
            ]);

            foreach($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $id,
                    'qty' => $details['qty'],
                    'price' => $details['price'],
                    'subtotal' => $details['price'] * $details['qty']
                ]);
                $menu = Menu::find($id);
                if($menu) {
                    $menu->decrement('stock', $details['qty']);
                }
            }
            session()->forget('cart');
        });

        // Redirect ke form pembayaran transfer/qris
        return redirect()->route('shop.payment', $order->id);
    }
}