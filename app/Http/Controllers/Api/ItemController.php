<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller {
    public function index(Request $request) {
       // 1. Ambil keyword search
    $search = $request->query('search');

    // 2. Ambil data barang
    $items = \App\Models\Item::when($search, function ($query, $search) {
        return $query->where('name', 'like', '%' . $search . '%');
    })->get();

    // 3. Modifikasi hasil untuk link gambar (pakai cara manual yang aman)
    $data = $items->map(function ($item) {
        return [
            'id'    => $item->id,
            'name'  => $item->name,
            'stock' => $item->stock,
            // Pakai url() supaya otomatis jadi http://127.0.0.1:8000/storage/...
            'image' => url('storage/' . $item->image), 
        ];
    });

    return response()->json([
        'success' => true,
        'data'    => $data
    ], 200);
    }

    public function store(Request $request) {
    $imagePath = $request->file('image') ? $request->file('image')->store('items', 'public') : null;
    $item = \App\Models\Item::create([
        'name' => $request->name,
        'category_id' => $request->category_id,
        'stock' => $request->stock,
        'image' => $imagePath
    ]);
    return response()->json($item, 201);
}
}