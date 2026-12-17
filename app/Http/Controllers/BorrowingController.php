<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index()
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $borrowings */
        if (auth()->user()->role === 'admin') {
            $borrowings = Borrowing::with(['item', 'user'])->latest()->paginate(10);
        } else {
            $borrowings = Borrowing::with(['item', 'user'])
                ->where('user_id', auth()->id())
                ->latest()->paginate(10);
        }
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Admin tidak dapat melakukan peminjaman.');
        }
        
        /** @var \Illuminate\Database\Eloquent\Collection $items */
        $items = Item::with('category')->get();
        
        // Menggunakan view 'borrowings.create' sesuai aslinya (tidak diubah)
        return view('borrowings.create', compact('items'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Admin tidak dapat melakukan peminjaman.');
        }

        $validated = $request->validate([
            'item_id'        => 'required|exists:items,id',
            'borrower_name'  => 'required|string|max:255',
            'borrower_phone' => 'nullable|string|max:20',
            'quantity'       => 'required|integer|min:1',
            'due_date'       => 'required|date|after:today',
        ]);

        /** @var \App\Models\Item $item */
        $item = Item::findOrFail($validated['item_id']);

        if ($item->availableStock() < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi! Tersedia: ' . $item->availableStock()]);
        }

        Borrowing::create([
            'item_id'        => $validated['item_id'],
            'user_id'        => auth()->id(),
            'borrower_name'  => $validated['borrower_name'],
            'borrower_phone' => $validated['borrower_phone'] ?? null,
            'quantity'       => $validated['quantity'],
            'borrow_date'    => Carbon::today(),
            'due_date'       => $validated['due_date'],
            'status'         => 'dipinjam',
        ]);

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman barang berhasil dicatat!');
    }

    public function returnIndex()
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $borrowings */
        if (auth()->user()->role === 'admin') {
            // Admin lihat semua yang sedang dipinjam
            $borrowings = Borrowing::with(['item', 'user'])
                ->where('status', 'dipinjam')
                ->latest()
                ->paginate(10);
        } else {
            // Staff lihat peminjaman yang dia catat dan belum dikembalikan
            $borrowings = Borrowing::with(['item', 'user'])
                ->where('status', 'dipinjam')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);
        }

        return view('borrowings.return', compact('borrowings'));
    }

    public function processReturn(Borrowing $borrowing)
    {
        // Staff hanya bisa kembalikan yang dia catat sendiri
        if (auth()->user()->role !== 'admin') {
            if ($borrowing->user_id !== auth()->id()) {
                return redirect()->route('borrowings.return.index')
                    ->with('error', 'Anda tidak berhak mengembalikan barang ini.');
            }
        }

        $borrowing->update([
            'return_date' => Carbon::today(),
            'status'      => now()->gt($borrowing->due_date) ? 'terlambat' : 'dikembalikan',
        ]);

        return redirect()->route('borrowings.return.index')
            ->with('success', 'Barang berhasil dikembalikan!');
    }

    public function destroy(Borrowing $borrowing)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Hanya admin yang dapat menghapus data.');
        }

        $borrowing->delete();
        return redirect()->route('borrowings.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}