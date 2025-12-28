<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Batasi akses hanya untuk admin dan cashier
        if (!auth()->check() || !in_array(auth()->user()->role, ['admin','cashier'])) {
            abort(403);
        }
        $dateStart = $request->input('date_start');
        $dateEnd = $request->input('date_end');
        $query = Order::with('items.menu', 'cashier', 'user');
        if ($dateStart && $dateEnd) {
            $query->whereBetween('created_at', [$dateStart, $dateEnd]);
        }
        $orders = $query->orderBy('created_at', 'desc')->get();

        $totalIncome = $orders->sum('grand_total');
        $totalOrder = $orders->count();
        $totalMenu = Menu::count();
        $totalCategory = Category::count();
        $totalItem = OrderItem::count();
            $topMenus = OrderItem::select('menu_id', DB::raw('SUM(qty) as total_qty'))
                ->groupBy('menu_id')
                ->orderByDesc('total_qty')
                ->with('menu')
                ->take(5)
                ->get();

        return view('reports.index', compact('orders', 'totalIncome', 'totalOrder', 'totalMenu', 'totalCategory', 'totalItem', 'topMenus', 'dateStart', 'dateEnd'));
    }
}
