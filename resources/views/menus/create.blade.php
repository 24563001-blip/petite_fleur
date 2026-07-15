@extends('layouts.coquette')

@section('content')
<h1 class="page-title">Tambah Menu 🎀</h1>

<div class="card" style="max-width:640px;">
    <form method="POST" action="{{ route('menus.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Kategori</label>
        <select name="category_id">
            <option value="">— Tanpa kategori —</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <label>Nama Menu</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="3">{{ old('description') }}</textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" min="0" step="100" value="{{ old('price') }}" required>

        <label>Foto Menu (opsional, maks 2MB)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('menus.index') }}" class="btn btn-outline">Batal</a>
    </form>
</div>
@endsection