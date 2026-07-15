@extends('layouts.coquette')

@section('content')
<h1 class="page-title">Edit Menu 🎀</h1>

<div class="card" style="max-width:640px;">
    @if($menu->image)
        <img class="menu-photo" style="width:90px;height:90px;margin-bottom:14px;" src="{{ asset('storage/' . $menu->image) }}" alt="">
    @endif

    <form method="POST" action="{{ route('menus.update', $menu) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Kategori</label>
        <select name="category_id">
            <option value="">— Tanpa kategori —</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $menu->category_id) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <label>Nama Menu</label>
        <input type="text" name="name" value="{{ old('name', $menu->name) }}" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="3">{{ old('description', $menu->description) }}</textarea>

        <label>Harga (Rp)</label>
        <input type="number" name="price" min="0" step="100" value="{{ old('price', $menu->price) }}" required>

        <label>Ganti Foto (opsional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('menus.index') }}" class="btn btn-outline">Batal</a>
    </form>
</div>
@endsection