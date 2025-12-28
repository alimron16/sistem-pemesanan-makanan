<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
        // Cetak struk pesanan offline
        public function print(Order $order) {
            if ($order->source !== 'offline') {
                abort(404);
            }
            return view('orders.print', compact('order'));
        }
    public function index() {
        $query = Order::with('items.menu', 'cashier');

        // Filter khusus untuk customer
        if (Auth::user()->role == 'customer') {
            $query->where('user_id', Auth::id());
        }

        $orders = $query->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create() {
        $menus = Menu::active()->get();
        return view('orders.create', compact('menus'));
    }

    public function store(Request $request) {
        $order = Order::create([
            'order_no' => 'ORD-'.Str::random(6),
            'user_id'  => auth()->id(),
            'status'   => 'draft',
            'grand_total' => 0,
            'source' => 'offline',
        ]);
        return redirect()->route('orders.edit',$order)->with('success','Pesanan dibuat');
    }

    public function edit(Order $order) {
        // Proteksi: Customer tidak boleh melihat pesanan orang lain
        if (Auth::user()->role == 'customer' && $order->user_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $menus = Menu::active()->get();
        return view('orders.edit', compact('order','menus'));
    }

    public function update(Request $request, Order $order) {

        // Admin/cashier verifikasi pembayaran online: status -> dikirim
        if ($request->has('verify_paid') && (auth()->user()->role == 'admin' || auth()->user()->role == 'cashier')) {
            // Update status order
            $order->update(['status' => 'dikirim']);
            // Update semua payment terkait order ini menjadi success
            foreach ($order->payments as $payment) {
                if ($payment->status == 'pending') {
                    $payment->update(['status' => 'success']);
                }
            }
            return redirect()->route('orders.edit', $order)->with('success', 'Pembayaran diverifikasi, pesanan siap dikirim!');
        }

        // Konfirmasi pesanan diterima (admin/cashier/customer): status -> completed
        if ($request->has('confirm_received') && (auth()->user()->role == 'admin' || auth()->user()->role == 'cashier' || auth()->user()->role == 'customer')) {
            $order->update(['status' => 'completed']);
            return redirect()->route('orders.edit', $order)->with('success', 'Pesanan selesai!');
        }

        // Admin/cashier update status manual
        if ($request->has('status') && (auth()->user()->role == 'admin' || auth()->user()->role == 'cashier')) {
            $order->update(['status' => $request->status]);
            return redirect()->route('orders.edit', $order)->with('success', 'Status pesanan diperbarui!');
        }

        // Settle payment (admin/cashier)
        if ($request->has('settle_payment') && (auth()->user()->role == 'admin' || auth()->user()->role == 'cashier')) {
            $order->update(['status' => 'settled']);
            return redirect()->route('orders.edit', $order)->with('success', 'Pembayaran pesanan diselesaikan!');
        }

        // Jika ada request tambah item
        if ($request->has(['menu_id','qty'])) {
            $request->validate([
                'menu_id' => 'required|exists:menus,id',
                'qty' => 'required|integer|min:1',
            ]);
            $menu = Menu::findOrFail($request->menu_id);
            if ($menu->stock < $request->qty) {
                return back()->with('error','Stok menu tidak cukup!');
            }
            // Cek jika item sudah ada, update qty, jika belum buat baru
            $item = $order->items()->where('menu_id', $menu->id)->first();
            if ($item) {
                $newQty = $item->qty + $request->qty;
                if ($menu->stock < $newQty) {
                    return back()->with('error','Stok menu tidak cukup!');
                }
                $item->qty = $newQty;
                $item->subtotal = $newQty * $menu->price;
                $item->save();
            } else {
                $order->items()->create([
                    'menu_id' => $menu->id,
                    'qty' => $request->qty,
                    'price' => $menu->price,
                    'subtotal' => $menu->price * $request->qty,
                ]);
            }
            // Kurangi stok menu
            $menu->decrement('stock', $request->qty);
        }
        // hitung ulang total
        $grandTotal = $order->items()->sum('subtotal');
        $order->update(['grand_total'=>$grandTotal,'status'=>'unpaid']);
        return redirect()->route('orders.edit',$order)->with('success','Item pesanan ditambahkan!');
    }

    public function destroy(Order $order) {
        if (Auth::user()->role == 'customer') {
            abort(403);
        }
        $order->delete();
        return redirect()->route('orders.index')->with('success','Pesanan dihapus');
    }

    // Hapus item pesanan
    public function destroyItem(Order $order, OrderItem $item) {
        if (Auth::user()->role == 'customer') {
            abort(403);
        }
        // Kembalikan stok menu
        $item->menu->increment('stock', $item->qty);
        $item->delete();
        // Update grand_total
        $grandTotal = $order->items()->sum('subtotal');
        $order->update(['grand_total'=>$grandTotal]);
        return redirect()->route('orders.edit', $order)->with('success','Item pesanan dihapus!');
    }
}