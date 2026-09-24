<!DOCTYPE html>
<html>
<head>
    <title>Laporan Buku</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p.subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #667eea; color: white; text-transform: uppercase; font-size: 10px; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA BUKU</h2>
    <p class="subtitle">Inventaris Perpustakaan - Dicetak: {{ date('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th class="text-center" width="30">No</th>
                <th>Judul</th>
                <th>ISBN</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th class="text-center">Tahun</th>
                <th class="text-center">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->isbn ?? '-' }}</td>
                <td>{{ $book->category->name ?? '-' }}</td>
                <td>{{ $book->author->name ?? '-' }}</td>
                <td>{{ $book->publisher->name ?? $book->publisher ?? '-' }}</td>
                <td class="text-center">{{ $book->publication_year ?? '-' }}</td>
                <td class="text-center">{{ $book->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Total Judul: {{ count($books) }} | Total Stok: {{ $books->sum('stock') }}</div>
</body>
</html>