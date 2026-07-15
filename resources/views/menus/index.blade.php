@extends('layouts.coquette')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 class="page-title">Daftar Menu</h1>
        <p class="page-sub">Semua menu catering yang tersedia untuk dipesan.</p>
    </div>
    @if(auth()->user()->is_admin)
        <div style="display:flex; gap:8px;">
            <a href="{{ route('menus.export-pdf') }}" class="btn btn-outline">📄 Export PDF</a>
            <a href="{{ route('menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
        </div>
    @endif
</div>

<div class="card">
@if($menus->isEmpty())
    <div class="empty-state">
        <span class="emoji">🍱</span>
        Belum ada menu. Tambahkan menu pertama kamu!
    </div>
@else
    <table>
        <thead>
            <tr>
                <th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th>
                @if(auth()->user()->is_admin)<th>Aksi</th>@endif
            </tr>
        </thead>
        <tbody>
        @foreach($menus as $menu)
            <tr>
                <td>
                    @if($menu->image)
                        <img class="menu-photo" src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                    @else
                        <div class="menu-photo" style="display:flex;align-items:center;justify-content:center;background:var(--pink-soft);">🎀</div>
                    @endif
                </td>
                <td>{{ $menu->name }}</td>
                <td>{{ $menu->category->name ?? '—' }}</td>
                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                @if(auth()->user()->is_admin)
                <td>
                    <a class="btn btn-outline btn-sm" href="{{ route('menus.edit', $menu) }}">Edit</a>
                    <form method="POST" action="{{ route('menus.destroy', $menu) }}" style="display:inline;" onsubmit="return confirm('Hapus menu ini?');">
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
    <div style="margin-top:16px;">{{ $menus->links() }}</div>
@endif
</div>
@endsection