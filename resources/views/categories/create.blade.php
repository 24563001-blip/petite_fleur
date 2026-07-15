@extends('layouts.coquette')

@section('content')
<h1 class="page-title">Tambah Kategori 🎀</h1>

<div class="card" style="max-width:520px;">
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <label>Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="cth: Nasi Box" required>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('categories.index') }}" class="btn btn-outline">Batal</a>
    </form>
</div>
@endsection