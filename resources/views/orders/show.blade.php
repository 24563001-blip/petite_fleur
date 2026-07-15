@extends('layouts.coquette')

@section('content')
@php
    $statusLabel = [
        'pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'processing' => 'Diproses',
        'delivered' => 'Selesai', 'cancelled' => 'Dibatalkan',
    ];
    $statusBadge = [
        'pending' => 'menunggu', 'confirmed' => 'dikonfirmasi', 'processing' => 'diproses',
        'delivered' => 'selesai', 'cancelled' => 'dibatalkan',
    ];
@endphp

<h1 class="page-title">Detail Pesanan #{{ $order->id }} 🎀</h1>

<div class="card">
    <div class="form-row">
        <div>
            <p><strong>Pemesan:</strong> {{ $order->user->name }}</p>
            <p><strong>Tanggal Pengiriman:</strong> {{ \Carbon\Carbon::parse($order->delivery_date)->format('d M Y') }}</p>
        </div>
        <div>
            <p><strong>Status:</strong> <span class="badge badge-{{ $statusBadge[$order->status] }}">{{ $statusLabel[$order->status] }}</span></p>
            <p><strong>Alamat:</strong> {!! nl2br(e($order->delivery_address)) !!}</p>
        </div>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0; color:var(--pink-deep);">Status Pembayaran</h3>
    @if($order->payment)
        <p><strong>Metode:</strong> {{ strtoupper($order->payment->metode) }}</p>
        <p><strong>Status:</strong>
            <span class="badge badge-{{ $order->payment->status === 'terverifikasi' ? 'selesai' : ($order->payment->status === 'ditolak' ? 'dibatalkan' : 'menunggu') }}">
                {{ str_replace('_', ' ', ucfirst($order->payment->status)) }}
            </span>
        </p>
        @if($order->payment->catatan_admin)
            <p><strong>Catatan Admin:</strong> {{ $order->payment->catatan_admin }}</p>
        @endif
    @else
        <p style="color:#a97e8e;">Pesanan ini belum dibayar.</p>
        @if(auth()->id() === $order->user_id)
            <a href="{{ route('payments.create', $order) }}" class="btn btn-primary btn-sm">Bayar Sekarang</a>
        @endif
    @endif
</div>

<div class="card">
    <table>
        <thead><tr><th>Menu</th><th>Qty</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->menu->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right; font-weight:600;">Total</td>
                <td style="font-weight:700; color:var(--pink-deep);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>

<a href="{{ route('orders.index') }}" class="btn btn-outline">← Kembali</a>
@if(auth()->user()->is_admin)
    <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary">Ubah Status</a>
@endif
@endsection