<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\PeminjamanInventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class InventarisController extends Controller
{
   protected $apiUrl = 'http://100.82.2.8:8000/api';

    protected function ambilSemuaItem(): array
    {
        try {
            $response = Http::timeout(5)->get($this->apiUrl . '/items');
            if ($response->successful()) {
                $json = $response->json();
                return $json['data'] ?? $json;
            }
        } catch (\Exception $e) {
        }
        return [];
    }

    protected function ambilItem(int $itemId): ?array
    {
        foreach ($this->ambilSemuaItem() as $item) {
            if (($item['id'] ?? null) == $itemId) return $item;
        }
        return null;
    }

    public function index()
    {
        $items = [];
        $error = null;
        try {
            $response = Http::timeout(5)->get($this->apiUrl . '/items');
            if ($response->successful()) {
                $json = $response->json();
                $items = $json['data'] ?? $json;
            } else {
                $error = 'API inventaris error kode: ' . $response->status();
            }
        } catch (\Exception $e) {
            $error = 'Tidak bisa terhubung ke server inventaris.';
        }
        return view('admin.inventaris.index', compact('items', 'error'));
    }

    public function formPinjam(int $itemId)
    {
        $item = $this->ambilItem($itemId);
        if (!$item) {
            return redirect()->route('inventaris.index')->with('error', 'Barang tidak ditemukan.');
        }
        $anggotas = Anggota::where('status', 'aktif')->get();
        return view('admin.inventaris.form-pinjam', compact('item', 'anggotas'));
    }

    public function simpanPinjam(Request $request)
    {
        $validated = $request->validate([
            'id_anggota'        => 'required|exists:anggotas,id',
            'item_id'           => 'required',
            'tgl_pinjam'        => 'required|date',
            'tgl_harus_kembali' => 'nullable|date',
        ]);

        $item = $this->ambilItem((int) $validated['item_id']);
        if (!$item) {
            return back()->with('error', 'Barang tidak ditemukan.')->withInput();
        }
        if (($item['stock'] ?? 0) <= 0) {
            return back()->with('error', 'Stok habis.')->withInput();
        }

        try {
            $response = Http::timeout(5)->post($this->apiUrl . '/borrow', [
                'item_id'  => $validated['item_id'],
                'quantity' => 1,
            ]);
            if (!$response->successful()) {
                return back()->with('error', 'Server inventaris menolak (kode ' . $response->status() . ').')->withInput();
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke server inventaris.')->withInput();
        }

        PeminjamanInventaris::create([
            'id_anggota'        => $validated['id_anggota'],
            'item_id'           => $validated['item_id'],
            'item_code'         => $item['code'] ?? '-',
            'item_name'         => $item['name'] ?? '-',
            'tgl_pinjam'        => $validated['tgl_pinjam'],
            'tgl_harus_kembali' => $validated['tgl_harus_kembali'] ?? null,
            'status'            => 'dipinjam',
            'denda'             => 0,
        ]);

        return redirect()->route('inventaris.riwayat')->with('success', '✅ Peminjaman tercatat!');
    }

    public function riwayat()
    {
        $riwayats = PeminjamanInventaris::with('anggota')->latest()->get();
        return view('admin.inventaris.riwayat', compact('riwayats'));
    }

    // KEMBALIKAN + HITUNG DENDA OTOMATIS
    public function kembalikanRiwayat(int $id)
    {
        $record = PeminjamanInventaris::findOrFail($id);

        try {
            $response = Http::timeout(5)->post($this->apiUrl . '/return', [
                'item_id'  => $record->item_id,
                'quantity' => 1,
            ]);
            if (!$response->successful()) {
                return back()->with('error', 'Server inventaris menolak (kode ' . $response->status() . ').');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke server inventaris.');
        }

        // Denda Rp 1.000/hari jika telat
        $denda = 0;
        if ($record->tgl_harus_kembali) {
            $tglHarus = Carbon::parse($record->tgl_harus_kembali);
            if (Carbon::today()->greaterThan($tglHarus)) {
                $denda = (int) Carbon::today()->diffInDays($tglHarus) * 1000;
            }
        }

        $record->update([
            'status'      => 'dikembalikan',
            'tgl_kembali' => now()->toDateString(),
            'denda'       => $denda,
        ]);

        return back()->with('success', '✅ Barang dikembalikan! Denda: Rp ' . number_format($denda, 0, ',', '.'));
    }

    public function kembalikanCepat(Request $request)
    {
        try {
            $response = Http::timeout(5)->post($this->apiUrl . '/return', [
                'item_id'  => $request->input('item_id'),
                'quantity' => 1,
            ]);
            if ($response->successful()) {
                return back()->with('success', '✅ Stok inventaris bertambah 1.');
            }
            return back()->with('error', 'Server menolak (kode ' . $response->status() . ').');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke server inventaris.');
        }
    }
}