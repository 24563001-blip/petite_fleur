@extends('layouts.coquette')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 class="page-title">{{ auth()->user()->is_admin ? 'Semua Pesanan' : 'Pesanan Saya' }}</h1>
        <p class="page-sub">Pantau status pesanan catering di sini.</p>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
</div>

<div class="card">
@if($orders->isEmpty())
    <div class="empty-state">
        <span class="emoji">📋</span>
        Belum ada pesanan.
    </div>
@else
    <table>
        <thead>
            <tr>
                <th>#</th>
                @if(auth()->user()->is_admin)<th>Pemesan</th>@endif
                <th>Tanggal Pengiriman</th><th>Total</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @php
            $statusLabel = [
                'pending' => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'processing' => 'Diproses',
                'delivered' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
            $statusBadge = [
                'pending' => 'menunggu',
                'confirmed' => 'dikonfirmasi',
                'processing' => 'diproses',
                'delivered' => 'selesai',
                'cancelled' => 'dibatalkan',
            ];
        @endphp
        @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                @if(auth()->user()->is_admin)<td>{{ $order->user->name }}</td>@endif
                <td>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d M Y') }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td><span class="badge badge-{{ $statusBadge[$order->status] }}">{{ $statusLabel[$order->status] }}</span></td>
                <td>
                    <a class="btn btn-outline btn-sm" href="{{ route('orders.show', $order) }}">Detail</a>
                    @if(auth()->user()->is_admin)
                        <a class="btn btn-outline btn-sm" href="{{ route('orders.edit', $order) }}">Ubah Status</a>
                    @endif
                    <form method="POST" action="{{ route('orders.destroy', $order) }}" style="display:inline;" onsubmit="return confirm('Hapus pesanan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $orders->links() }}</div>
@endif
</div>
@endsection