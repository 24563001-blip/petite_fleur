@extends('layouts.coquette')

@section('content')
<h1 class="page-title">Buat Pesanan Baru 🎀</h1>

<div class="card">
    @if($menus->isEmpty())
        <div class="empty-state"><span class="emoji">😢</span>Belum ada menu yang tersedia.</div>
    @else
    <form method="POST" action="{{ route('orders.store') }}" id="order-form">
        @csrf

        <label>Tanggal Pengiriman</label>
        <input type="date" name="delivery_date" min="{{ date('Y-m-d') }}" value="{{ old('delivery_date') }}" required>

        <label>Alamat Pengiriman</label>
        <textarea name="delivery_address" rows="2" required>{{ old('delivery_address') }}</textarea>

        <label>Pilih Menu</label>
        <table>
            <thead><tr><th>Menu</th><th>Harga</th><th style="width:110px;">Jumlah</th></tr></thead>
            <tbody>
                @foreach($menus as $menu)
                <tr>
                    <td>
                        <label style="display:flex; align-items:center; gap:8px; font-weight:400;">
                            <input type="checkbox" name="menu_id[]" value="{{ $menu->id }}" class="menu-check" style="width:auto; margin:0;">
                            {{ $menu->name }}
                        </label>
                    </td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td><input type="number" name="qty[]" min="1" value="1" style="margin:0;"></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="color:#a97e8e; font-size:.85rem; margin-top:10px;">
            * Centang menu yang ingin dipesan, lalu isi jumlahnya.
        </p>

        <button type="submit" class="btn btn-primary" style="margin-top:10px;">Pesan Sekarang</button>
        <a href="{{ route('orders.index') }}" class="btn btn-outline">Batal</a>
    </form>
    @endif
</div>

<script>
document.getElementById('order-form')?.addEventListener('submit', function () {
    document.querySelectorAll('.menu-check').forEach(function (cb) {
        var qtyInput = cb.closest('tr').querySelector('input[name="qty[]"]');
        if (!cb.checked) {
            qtyInput.removeAttribute('name');
            cb.removeAttribute('name');
        }
    });
});
</script>
@endsection