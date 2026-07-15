<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::with('user', 'items.menu')->latest();

        if (! Auth::user()->is_admin) {
            $query->where('user_id', Auth::id());
        }

        $orders = $query->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('orders.create', compact('menus'));
    }

    // ---------------- PROSES: buat pesanan baru ----------------
    public function store(Request $request)
    {
        // ---- INPUT + validasi ----
        $request->validate([
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_address' => 'required|string',
            'menu_id' => 'required|array|min:1',
            'menu_id.*' => 'exists:menus,id',
            'qty' => 'required|array',
            'qty.*' => 'integer|min:1',
        ]);

        // ---- PROSES: hitung total, simpan dalam transaksi ----
        $order = DB::transaction(function () use ($request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_date' => now(),
                'delivery_date' => $request->delivery_date,
                'delivery_address' => $request->delivery_address,
                'status' => 'pending',
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($request->menu_id as $i => $menuId) {
                $menu = Menu::findOrFail($menuId);
                $qty = $request->qty[$i];
                $total += $menu->price * $qty;

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $qty,
                    'price' => $menu->price,
                ]);
            }

            $order->update(['total_price' => $total]);

            return $order;
        });

        // ---- OUTPUT ----
        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat');
    }

    public function show(Order $order)
    {
        abort_unless(Auth::user()->is_admin || $order->user_id === Auth::id(), 403);
        $order->load('items.menu', 'user', 'payment');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        abort_unless(Auth::user()->is_admin, 403);
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        abort_unless(Auth::user()->is_admin, 403);

        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,delivered,cancelled',
        ]);

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Status pesanan diupdate');
    }

    public function destroy(Order $order)
    {
        abort_unless(Auth::user()->is_admin || $order->user_id === Auth::id(), 403);
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pesanan dihapus');
    }
}