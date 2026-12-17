<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class ReportController extends Controller
{
    // ==========================================
    // 1. LAPORAN BARANG
    // ==========================================
    public function items()
    {
        $books = Item::with(['category'])->latest()->get();
        return view('reports.books', compact('books'));
    }

    public function itemsPdf()
    {
        $books = Item::with(['category'])->latest()->get();
        $pdf = Pdf::loadView('reports.pdf.books', compact('books'));
        return $pdf->download('Laporan-Barang-' . date('Y-m-d') . '.pdf');
    }

    // ==========================================
    // 2. LAPORAN STOK
    // ==========================================
    public function stock()
    {
        $books = Item::with(['category'])->orderBy('stock', 'asc')->get();
        return view('reports.stock', compact('books'));
    }

    public function stockPdf()
    {
        $books = Item::with(['category'])->orderBy('stock', 'asc')->get();
        $pdf = Pdf::loadView('reports.pdf.stock', compact('books'));
        return $pdf->download('Laporan-Stok-' . date('Y-m-d') . '.pdf');
    }

    // ==========================================
    // HELPER METHODS
    // ==========================================
    protected function namaPeminjam($b)
    {
        foreach (['borrower_name', 'peminjam', 'nama_peminjam', 'nama', 'member_name', 'user_name'] as $col) {
            if (!empty($b->{$col})) return $b->{$col};
        }
        foreach (['borrower', 'member', 'peminjam', 'user', 'anggota'] as $rel) {
            try {
                if (method_exists($b, $rel)) {
                    $r = $b->{$rel};
                    if ($r) {
                        $n = $r->name ?? $r->nama ?? $r->username ?? null;
                        if ($n) return $n;
                    }
                }
            } catch (\Throwable $e) {
            }
        }
        foreach (['user_id', 'borrower_id', 'member_id', 'peminjam_id', 'anggota_id'] as $fk) {
            if (!empty($b->{$fk})) {
                $u = User::find($b->{$fk});
                if ($u) return $u->name ?? $u->nama ?? $u->username ?? $u->email;
            }
        }
        return '-';
    }

    protected function normalisasiStatus($status)
    {
        $s = strtolower((string) $status);
        if (str_contains($s, 'kembali') || str_contains($s, 'return') || $s === 'dikembalikan') {
            return 'dikembalikan';
        }
        return 'dipinjam';
    }

    // ==========================================
    // 3. LOGIKA DATA LAPORAN PEMINJAMAN (GROUPING)
    // ==========================================
    protected function dataLaporan(Request $request)
    {
        $rawData = collect();

        // (a) Ambil dari database web inventaris lokal
        $localData = Borrowing::with(['item', 'user'])->get()->map(function ($b) {
            /** @var \App\Models\Borrowing $b */
            return [
                'trx_id'          => $b->id, 
                'source'          => 'local',
                'peminjam'        => $this->namaPeminjam($b),
                'barang'          => optional($b->item)->name ?? 'Barang Inventaris',
                'tanggal_pinjam'  => $b->borrow_date ? \Carbon\Carbon::parse($b->borrow_date)->format('Y-m-d') : null,
                'jatuh_tempo'     => $b->due_date ? \Carbon\Carbon::parse($b->due_date)->format('Y-m-d') : null,
                'tanggal_kembali' => $b->return_date ? \Carbon\Carbon::parse($b->return_date)->format('Y-m-d') : null,
                'denda'           => (float) ($b->denda ?? 0),
                'status'          => $this->normalisasiStatus($b->status ?? 'dipinjam'),
            ];
        });
        $rawData = $rawData->merge($localData);

        // (b) Ambil dari API Teman (Inventaris via Tailscale)
        try {
            $resInv = Http::timeout(5)->get('http://100.117.249.122:8000/api/peminjaman-inventaris');
            if ($resInv->successful()) {
                $itemsMap = Item::all()->keyBy('id'); 
                $apiInv = collect($resInv->json('data'))->map(function ($b) use ($itemsMap) {
                    /** @var array $b */
                    $namaBarang = $b['barang'] ?? '-';
                    if (($namaBarang === '-' || empty($namaBarang)) && !empty($b['id_item'])) {
                        $localItem = $itemsMap->get($b['id_item']);
                        if ($localItem) $namaBarang = $localItem->name;
                    }
                    return [
                        'trx_id'          => $b['id'] ?? $b['transaction_id'] ?? md5(($b['peminjam'] ?? '').($b['tanggal_pinjam'] ?? '')),
                        'source'          => 'api_inv',
                        'peminjam'        => $b['peminjam'] ?? '-',
                        'barang'          => $namaBarang,
                        'tanggal_pinjam'  => $b['tanggal_pinjam'] ?? null,
                        'jatuh_tempo'     => $b['jatuh_tempo'] ?? null,
                        'tanggal_kembali' => $b['tanggal_kembali'] ?? null,
                        'denda'           => (float) ($b['denda'] ?? 0),
                        'status'          => $this->normalisasiStatus($b['status'] ?? null),
                    ];
                });
                $rawData = $rawData->merge($apiInv);
            }
        } catch (\Exception $e) {
            // Abaikan jika API error
        }

        // (c) Ambil dari API Teman (Perpustakaan/Buku)
        try {
            $resBuku = Http::timeout(5)->get('http://100.117.249.122:8000/api/peminjaman');
            if ($resBuku->successful()) {
                $apiBuku = collect($resBuku->json('data'))->map(function ($b) {
                    /** @var array $b */
                    return [
                        'trx_id'          => $b['id'] ?? $b['transaction_id'] ?? md5(($b['peminjam'] ?? '').($b['tanggal_pinjam'] ?? '')),
                        'source'          => 'api_buku',
                        'peminjam'        => $b['peminjam'] ?? '-',
                        'barang'          => $b['barang'] ?? 'Buku',
                        'tanggal_pinjam'  => $b['tanggal_pinjam'] ?? null,
                        'jatuh_tempo'     => $b['jatuh_tempo'] ?? null,
                        'tanggal_kembali' => $b['tanggal_kembali'] ?? null,
                        'denda'           => (float) ($b['denda'] ?? 0),
                        'status'          => $this->normalisasiStatus($b['status'] ?? null),
                    ];
                });
                $rawData = $rawData->merge($apiBuku);
            }
        } catch (\Exception $e) {
            // Abaikan jika API error
        }

        // Filter Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $rawData = $rawData->filter(function ($item) use ($request) {
                $tgl = $item['tanggal_pinjam'];
                return $tgl && $tgl >= $request->start_date && $tgl <= $request->end_date;
            });
        }

        // 🌟 KUNCI SOLUSI: GROUPING DATA
        $groupedData = $rawData->groupBy(fn($r) => $r['source'] . '-' . $r['trx_id'])->map(function ($group, $key) {
            $first = $group->first();
            $daftar = $group->pluck('barang')->unique()->implode(', ');
            $denda  = $group->sum('denda');
            return [
                'trx_id'          => $key,
                'peminjam'        => $first['peminjam'],
                'tanggal_pinjam'  => $first['tanggal_pinjam'],
                'jatuh_tempo'     => $first['jatuh_tempo'],
                'tanggal_kembali' => $group->max('tanggal_kembali'),
                'total_barang'    => $group->count(),
                'daftar_barang'   => $daftar,
                'total_denda'     => $denda,
                'barang'          => $daftar,
                'denda'           => $denda,
                'status'          => $group->contains('status', 'dipinjam') ? 'dipinjam' : 'dikembalikan',
                'source'          => $first['source'],
            ];
        });

        // Urutkan berdasarkan tanggal pinjam terbaru
        $groupedData = $groupedData->sortByDesc('tanggal_pinjam')->values();

        // Pisahkan kembali untuk view
        $inventaris = $groupedData->filter(fn($i) => $i['source'] !== 'api_buku')->values();
        $buku = $groupedData->filter(fn($i) => $i['source'] === 'api_buku')->values();

        return [$inventaris, $buku];
    }

    // ==========================================
    // 4. HALAMAN & EXPORT PDF PEMINJAMAN
    // ==========================================
    public function borrowings(Request $request)
    {
        [$inventaris, $buku] = $this->dataLaporan($request);
        return view('reports.borrowings', compact('inventaris', 'buku'));
    }

    public function borrowingsPdf(Request $request)
    {
        [$inventaris, $buku] = $this->dataLaporan($request);
        $pdf = Pdf::loadView('reports.pdf.borrowings', compact('inventaris', 'buku'));
        return $pdf->download('Laporan-Peminjaman-' . date('Y-m-d') . '.pdf');
    }
}