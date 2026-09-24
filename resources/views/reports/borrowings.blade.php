@extends('layouts.app')

@section('page-title', 'Laporan Peminjaman Terintegrasi')

@section('content')
<div class="space-y-6">
    {{-- 🌐 Status Koneksi Tailscale API --}}
    @php
        $apiStatus = 'online';
        try {
            $check = \Illuminate\Support\Facades\Http::timeout(2)->get('http://100.117.249.122:8000/api/peminjaman');
            $apiStatus = $check->successful() ? 'online' : 'offline';
        } catch (\Exception $e) {
            $apiStatus = 'offline';
        }
    @endphp
    <div class="rounded-lg border p-4 flex items-center justify-between {{ $apiStatus === 'online' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }}">
        <div class="flex items-center gap-3">
            <div class="w-2.5 h-2.5 rounded-full {{ $apiStatus === 'online' ? 'bg-green-500' : 'bg-red-500' }} animate-pulse"></div>
            <div>
                <p class="text-sm font-medium {{ $apiStatus === 'online' ? 'text-green-800' : 'text-red-800' }}">
                    {{ $apiStatus === 'online' ? 'Sinkronisasi API Inventaris & Perpustakaan: Aktif' : 'Koneksi ke API Teman Terputus (Data lokal tetap ditampilkan)' }}
                </p>
                <p class="text-xs text-gray-600">Server: 100.117.249.122:8000</p>
            </div>
        </div>
        @if($apiStatus === 'offline')
            <button onclick="location.reload()" class="text-xs px-3 py-1.5 rounded border border-red-300 bg-white hover:bg-red-50 transition text-red-700">🔄 Coba Lagi</button>
        @endif
    </div>

    {{-- 🔍 Filter Card --}}
    <div class="bg-white rounded-xl shadow-sm border p-5">
        <form method="GET" action="{{ route('reports.borrowings') }}" class="flex flex-col lg:flex-row gap-4 items-end">
            <div class="flex-1 w-full">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
            </div>
            <div class="flex-1 w-full">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
            </div>
            <div class="flex gap-2 w-full lg:w-auto">
                <button type="submit" class="flex-1 lg:flex-none px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium">🔍 Terapkan</button>
                <a href="{{ route('reports.borrowings') }}" class="flex-1 lg:flex-none px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm text-center">↺ Reset</a>
            </div>
        </form>
    </div>

    {{-- 📦 Tabel Laporan Inventaris --}}
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <div class="px-5 py-4 border-b flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h3 class="text-base font-semibold text-gray-800">📦 Laporan Peminjaman Inventaris</h3>
                <p class="text-xs text-gray-500">Menggabungkan data lokal & API eksternal</p>
            </div>
            <a href="{{ route('reports.borrowings.pdf', request()->query()) }}" class="flex items-center gap-2 px-3 py-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-xs font-medium">
                📄 Export PDF
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Peminjam</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Periode</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center">Detail Barang</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right">Total Denda</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($inventaris as $trx)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-medium text-gray-900">{{ $trx['peminjam'] }}</div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-wide">{{ $trx['source'] === 'local' ? 'Data Lokal' : 'Via API' }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-sm text-gray-700">
                            <div>Pinjam: {{ $trx['tanggal_pinjam'] ? \Carbon\Carbon::parse($trx['tanggal_pinjam'])->format('d M Y') : '-' }}</div>
                            <div class="text-xs text-gray-500">Tempo: {{ $trx['jatuh_tempo'] ? \Carbon\Carbon::parse($trx['jatuh_tempo'])->format('d M Y') : '-' }}</div>
                            @if($trx['tanggal_kembali'])
                                <div class="text-xs text-green-600 font-medium mt-1">Kembali: {{ \Carbon\Carbon::parse($trx['tanggal_kembali'])->format('d M Y') }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">
                                    {{ $trx['total_barang'] }}
                                </span>
                                <span class="text-sm text-gray-600 truncate max-w-[200px]" title="{{ $trx['daftar_barang'] }}">
                                    {{ $trx['daftar_barang'] }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($trx['total_denda'] > 0)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                    Rp {{ number_format($trx['total_denda'], 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">Rp 0</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                {{ $trx['status'] === 'dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $trx['status'] === 'dikembalikan' ? '✅ Dikembalikan' : '📖 Dipinjam' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center gap-2">
                                <span class="text-2xl">📭</span>
                                <p>Tidak ada data peminjaman pada periode ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 📚 Tabel Laporan Buku (Hanya muncul jika ada data dari API Perpustakaan) --}}
    @if($buku->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <div class="px-5 py-4 border-b">
            <h3 class="text-base font-semibold text-gray-800">📚 Laporan Peminjaman Buku (API Perpustakaan)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Peminjam</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">Periode</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center">Detail Buku</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right">Total Denda</th>
                        <th class="px-5 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($buku as $trx)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3.5 font-medium text-gray-900">{{ $trx['peminjam'] }}</td>
                        <td class="px-5 py-3.5 text-sm text-gray-700">
                            {{ $trx['tanggal_pinjam'] ? \Carbon\Carbon::parse($trx['tanggal_pinjam'])->format('d M Y') : '-' }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-purple-50 text-purple-700 text-xs font-bold">
                                    {{ $trx['total_barang'] }}
                                </span>
                                <span class="text-sm text-gray-600 truncate max-w-[200px]" title="{{ $trx['daftar_barang'] }}">
                                    {{ $trx['daftar_barang'] }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($trx['total_denda'] > 0)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                    Rp {{ number_format($trx['total_denda'], 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">Rp 0</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                {{ $trx['status'] === 'dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $trx['status'] === 'dikembalikan' ? '✅ Dikembalikan' : '📖 Dipinjam' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection