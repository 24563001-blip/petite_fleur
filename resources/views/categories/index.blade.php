@extends('layouts.coquette')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 class="page-title">Kategori Menu</h1>
        <p class="page-sub">Kelola kategori seperti Nasi Box, Snack Box, Prasmanan, dll.</p>
    </div>
    @if(auth()->user()->is_admin)
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    @endif
</div>

<div class="card">
@if($categories->isEmpty())
    <div class="empty-state">
        <span class="emoji">🎀</span>
        Belum ada kategori. Yuk tambahkan kategori pertama!
    </div>
@else
    <table>
        <thead>
            <tr>
                <th>#</th><th>Nama Kategori</th><th>Jumlah Menu</th>
                @if(auth()->user()->is_admin)<th>Aksi</th>@endif
            </tr>
        </thead>
        <tbody>
        @foreach($categories as $cat)
            <tr>
                <td>#{{ $cat->id }}</td>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->menus_count }}</td>
                @if(auth()->user()->is_admin)
                <td>
                    <a class="btn btn-outline btn-sm" href="{{ route('categories.edit', $cat) }}">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $categories->links() }}</div>
@endif
</div>
@endsection