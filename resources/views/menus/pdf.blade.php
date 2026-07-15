<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #3b82f6; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9fafb; }
    </style>
</head>
<body>
    <h2>Daftar Menu</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $i => $menu)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $menu->name }}</td>
                <td>{{ $menu->category->name ?? '-' }}</td>
                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td>{{ $menu->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>