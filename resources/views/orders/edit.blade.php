@extends('layouts.coquette')

@section('content')
<h1 class="page-title">Ubah Status Pesanan #{{ $order->id }} 🎀</h1>

<div class="card" style="max-width:480px;">
    <p><strong>Pemesan:</strong> {{ $order->user->name }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

    <form method="POST" action="{{ route('orders.update', $order) }}">
        @csrf
        @method('PUT')

        <label>Status</label>
        <select name="status">
            @foreach(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'processing' => 'Diproses', 'delivered' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">Update Status</button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline">Batal</a>
    </form>
</div>
@endsection