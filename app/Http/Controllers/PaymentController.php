<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->payment) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Pesanan ini sudah memiliki data pembayaran.');
        }

        return view('payments.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $data = $request->validate([
            'metode' => 'required|in:transfer,cod',
            'bukti_transfer' => 'required_if:metode,transfer|nullable|image|max:2048',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            $data['bukti_transfer'] = $request->file('bukti_transfer')->store('payments', 'public');
        }

        Payment::create([
            'order_id' => $order->id,
            'metode' => $data['metode'],
            'jumlah_bayar' => $order->total_price,
            'bukti_transfer' => $data['bukti_transfer'] ?? null,
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil dikirim, menunggu verifikasi admin.');
    }

    public function index()
    {
        abort_unless(Auth::user()->is_admin, 403);
        $payments = Payment::with('order.user')->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function edit(Payment $payment)
    {
        abort_unless(Auth::user()->is_admin, 403);
        $payment->load('order.user');
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        abort_unless(Auth::user()->is_admin, 403);

        $data = $request->validate([
            'status' => 'required|in:terverifikasi,ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $payment->update($data);

        if ($data['status'] === 'terverifikasi') {
            $payment->order->update(['status' => 'confirmed']);
        }

        return redirect()->route('payments.index')->with('success', 'Status pembayaran diperbarui.');
    }
}