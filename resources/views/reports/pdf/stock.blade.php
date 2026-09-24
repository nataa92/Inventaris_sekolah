<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p.subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #11998e; color: white; text-transform: uppercase; font-size: 10px; }
        .text-center { text-align: center; }
        .danger { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        .safe { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h2>LAPORAN STOK INVENTARIS</h2>
    <p class="subtitle">Monitoring Aset Perpustakaan - Dicetak: {{ date('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="30">No</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th class="text-center">Total Stok</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->category->name ?? '-' }}</td>
                <td class="text-center">{{ $book->stock }}</td>
                <td class="text-center">
                    @if($book->stock <= 0) <span class="danger">HABIS</span>
                    @elseif($book->stock <= 3) <span class="warning">MENIPIS</span>
                    @else <span class="safe">AMAN</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>