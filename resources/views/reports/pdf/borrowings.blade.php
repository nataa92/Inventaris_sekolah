<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #333; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 11px; }
        h3.judul { font-size: 13px; margin: 20px 0 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        table th, table td { border: 1px solid #000; padding: 5px; text-align: left; font-size: 10px; }
        table th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; color: white; }
        .badge-success { background-color: #28a745; }
        .badge-warning { background-color: #ffc107; color: black; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Peminjaman Buku & Barang Inventaris</h2>
        <p>Inventaris Sekolah & Perpustakaan</p>
    </div>

    <h3 class="judul">📚 Peminjaman Buku</h3>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Anggota</th>
                <th width="22%">Buku</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="13%">Harus Kembali</th>
                <th width="13%">Dikembalikan</th>
                <th width="10%">Denda</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $b)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $b['peminjam'] }}</td>
                    <td>{{ $b['barang'] }}</td>
                    <td class="text-center">{{ $b['tanggal_pinjam'] ? \Carbon\Carbon::parse($b['tanggal_pinjam'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $b['jatuh_tempo'] ? \Carbon\Carbon::parse($b['jatuh_tempo'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $b['tanggal_kembali'] ? \Carbon\Carbon::parse($b['tanggal_kembali'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ !is_null($b['denda']) ? 'Rp ' . number_format($b['denda'], 0, ',', '.') : '-' }}</td>
                    <td class="text-center">
                        @if ($b['status'] === 'dikembalikan')
                            <span class="badge badge-success">Dikembalikan</span>
                        @else
                            <span class="badge badge-warning">Dipinjam</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Tidak ada peminjaman buku.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="judul">📦 Peminjaman Barang Inventaris</h3>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">Anggota</th>
                <th width="22%">Barang</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="13%">Harus Kembali</th>
                <th width="13%">Dikembalikan</th>
                <th width="10%">Denda</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $b)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $b['peminjam'] }}</td>
                    <td>{{ $b['barang'] }}</td>
                    <td class="text-center">{{ $b['tanggal_pinjam'] ? \Carbon\Carbon::parse($b['tanggal_pinjam'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $b['jatuh_tempo'] ? \Carbon\Carbon::parse($b['jatuh_tempo'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $b['tanggal_kembali'] ? \Carbon\Carbon::parse($b['tanggal_kembali'])->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ !is_null($b['denda']) ? 'Rp ' . number_format($b['denda'], 0, ',', '.') : '-' }}</td>
                    <td class="text-center">
                        @if ($b['status'] === 'dikembalikan')
                            <span class="badge badge-success">Dikembalikan</span>
                        @else
                            <span class="badge badge-warning">Dipinjam</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Tidak ada peminjaman barang inventaris.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>