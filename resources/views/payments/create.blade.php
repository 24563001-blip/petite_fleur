@extends('layouts.coquette')

@section('content')
<div>
    <h1 class="page-title">Pembayaran</h1>
    <p class="page-sub">Pesanan #{{ $order->id }} — Total: Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</p>
</div>

<div class="card">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:16px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('payments.store', $order) }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode" id="metode" class="form-control" required onchange="toggleBukti()">
                <option value="">-- Pilih metode --</option>
                <option value="cod" {{ old('metode') == 'cod' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                <option value="transfer" {{ old('metode') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
            </select>
        </div>

        <div class="form-group" id="bukti-wrapper" style="display:none;">
            <label>Bukti Transfer</label>
            <input type="file" name="bukti_transfer" class="form-control">
            <small>Wajib diisi jika memilih Transfer Bank (maks. 2MB, format gambar).</small>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pembayaran</button>
    </form>
</div>

<script>
    function toggleBukti() {
        const metode = document.getElementById('metode').value;
        const wrapper = document.getElementById('bukti-wrapper');
        wrapper.style.display = (metode === 'transfer') ? 'block' : 'none';
    }
    toggleBukti();
</script>
@endsection