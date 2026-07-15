@extends('layouts.coquette')

@section('content')
<h1 class="page-title">Edit Kategori 🎀</h1>

<div class="card" style="max-width:520px;">
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('categories.index') }}" class="btn btn-outline">Batal</a>
    </form>
</div>
@endsection