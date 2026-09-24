<?php

use Illuminate\Support\Facades\Route;
use App\Models\Item;
use App\Models\Borrowing;

// API: Ambil semua barang inventaris
Route::get('/items', function () {
    $items = Item::with('category')->get()->map(function ($item) {
        return [
            'id'       => $item->id,
            'code'     => $item->code ?? $item->kode ?? '-',
            'name'     => $item->name,
            'stock'    => $item->stock,
            'category' => optional($item->category)->name ?? '-',
        ];
    });
    return response()->json(['data' => $items]);
});

// API: Ambil satu barang
Route::get('/items/{id}', function ($id) {
    $item = Item::with('category')->find($id);
    if (!$item) {
        return response()->json(['error' => 'Barang tidak ditemukan'], 404);
    }
    return response()->json([
        'data' => [
            'id'       => $item->id,
            'code'     => $item->code ?? $item->kode ?? '-',
            'name'     => $item->name,
            'stock'    => $item->stock,
            'category' => optional($item->category)->name ?? '-',
        ]
    ]);
});

// API: Pinjam barang (stok berkurang)
Route::post('/borrow', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'item_id'  => 'required|integer|exists:items,id',
        'quantity' => 'required|integer|min:1',
    ]);

    $item = Item::find($request->item_id);

    if ($item->stock < $request->quantity) {
        return response()->json([
            'error' => 'Stok tidak mencukupi! Tersedia: ' . $item->stock
        ], 400);
    }

    $item->decrement('stock', $request->quantity);

    return response()->json([
        'success'    => true,
        'message'    => 'Stok berhasil dikurangi',
        'stok_sisa'  => $item->fresh()->stock,
        'item_name'  => $item->name,
    ]);
});

// API: Kembalikan barang (stok bertambah)
Route::post('/return', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'item_id'  => 'required|integer|exists:items,id',
        'quantity' => 'required|integer|min:1',
    ]);

    $item = Item::find($request->item_id);
    $item->increment('stock', $request->quantity);

    return response()->json([
        'success'   => true,
        'message'   => 'Stok berhasil dikembalikan',
        'stok_sisa' => $item->fresh()->stock,
        'item_name' => $item->name,
    ]);
});

// API: Data peminjaman inventaris (untuk laporan di web perpustakaan)
Route::get('/peminjaman-inventaris', function () {
    $data = \App\Models\Borrowing::with('item')->latest()->get()->map(function ($b) {
        return [
            'id'              => $b->id,
            'peminjam'        => $b->borrower_name,
            'barang'          => optional($b->item)->name ?? '-',
            'item_id'         => $b->item_id,
            'jumlah'          => $b->quantity,
            'tanggal_pinjam'  => $b->borrow_date?->format('Y-m-d'),
            'jatuh_tempo'     => $b->due_date?->format('Y-m-d'),
            'tanggal_kembali' => $b->return_date?->format('Y-m-d'),
            'denda'           => $b->denda ?? 0,
            'status'          => $b->status,
        ];
    });
    return response()->json(['data' => $data]);
});