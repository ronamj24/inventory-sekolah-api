<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Cari barangnya
        $item = Item::find($request->item_id);

        if (!$item) {
            return response()->json(['message' => 'Barang tidak ditemukan!'], 404);
        }

        // 2. Simpan Transaksi (Pakai user_id petugas yang sedang login)
        $transaction = Transaction::create([
            'user_id'          => auth()->id(), // Mengambil ID dari token login kamu
            'item_id'          => $request->item_id,
            'type'             => $request->type,
            'quantity'         => $request->quantity,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        // 3. Update Stok Barang Otomatis
        if ($request->type == 'borrow') {
            $item->decrement('stock', $request->quantity);
        } else {
            $item->increment('stock', $request->quantity);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi Berhasil!',
            'data'    => $transaction
        ], 201);
    }
}