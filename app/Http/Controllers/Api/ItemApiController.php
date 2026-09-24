<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    // Menampilkan semua barang
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Item::with('category')->get()
        ]);
    }

    // Dipanggil website perpustakaan saat pinjam
    public function borrow(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($item->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi'
            ], 400);
        }

        $item->stock -= $request->quantity;
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil',
            'stock' => $item->stock
        ]);
    }

    // Dipanggil saat pengembalian
    public function returnItem(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Item::findOrFail($request->item_id);

        $item->stock += $request->quantity;
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian berhasil',
            'stock' => $item->stock
        ]);
    }
}