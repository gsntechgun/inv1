<?php

namespace App\Http\Controllers;

use App\Models\HistoryStock;
use Illuminate\Http\Request;
use App\Services\ItemService;

class HistoryStockController extends Controller
{
    // Tampilkan semua data
    public function index(ItemService $itemService)
    {
        $historyStocks = HistoryStock::orderBy('created_at', 'desc')->get();

        // Escape output
        $escaped = $historyStocks->map(function ($stock) use ($itemService) {
            foreach ($stock->getAttributes() as $key => $value) {
                if (is_string($value)) {
                    $stock->$key = $itemService->escapeOutput($value);
                }
            }
            return $stock;
        });

        return response()->json([
            'data' => $escaped
        ]);
    }

    // Tampilkan form buat tambah data (kalau pakai API bisa di-skip)
    public function create() {}

    // Simpan data baru
    public function store(Request $request, ItemService $itemService)
    {
        $validated = $request->validate([
            'item_id'     => 'required|exists:items,id',
            'date'        => 'required|date',
            'item'        => 'required|string|max:50',
            'type'        => 'required|string|max:20',
            'quantity'    => 'required|integer|digits_between:1,12',
            'description' => 'required|string|max:30',
        ]);

        // Sanitize input strings
        foreach ($validated as $key => $value) {
            if (is_string($value)) {
                $validated[$key] = $itemService->sanitizeInput($value);
            }
        }

        $item = $itemService->getItem($validated['item_id']);
        $type = strtolower($validated['type']);
        $quantity = $validated['quantity'];

        if ($type === 'keluar' && $quantity > $item->stock) {
            return response()->json([
                'code'             => 'QUANTITY_EXCEEDS_LIMIT',
                'message'          => 'Gagal menyimpan. Quantity keluar melebihi stok yang tersedia.',
                'stok_tersedia'    => $item->stock,
                'quantity_diminta' => $quantity
            ], 422);
        }

        $historyStock = HistoryStock::create($validated);

        // Escape output before returning
        foreach ($historyStock->getAttributes() as $key => $value) {
            if (is_string($value)) {
                $historyStock->$key = $itemService->escapeOutput($value);
            }
        }

        return response()->json([
            'message' => 'Data berhasil disimpan.',
            'data'    => $historyStock
        ], 201);
    }

    // Tampilkan data spesifik
    public function show($id, ItemService $itemService)
    {
        $historyStock = HistoryStock::findOrFail($id);

        // Escape output
        foreach ($historyStock->getAttributes() as $key => $value) {
            if (is_string($value)) {
                $historyStock->$key = $itemService->escapeOutput($value);
            }
        }

        return response()->json($historyStock);
    }

    // Update data
    public function update(Request $request, $id, ItemService $itemService)
    {
        $historyStock = HistoryStock::findOrFail($id);

        $validated = $request->validate([
            'date'        => 'required|date',
            'item'        => 'required|string|max:50',
            'type'        => 'required|string|max:20',
            'quantity'    => 'required|integer|digits_between:1,12',
            'description' => 'required|string|max:30',
        ]);

        // Sanitize inputs
        foreach ($validated as $key => $value) {
            if (is_string($value)) {
                $validated[$key] = $itemService->sanitizeInput($value);
            }
        }

        $historyStock->update($validated);

        // Escape output
        foreach ($historyStock->getAttributes() as $key => $value) {
            if (is_string($value)) {
                $historyStock->$key = $itemService->escapeOutput($value);
            }
        }

        return response()->json($historyStock);
    }

    // Hapus data
    public function destroy($id)
    {
        $historyStock = HistoryStock::findOrFail($id);
        $historyStock->delete();

        return response()->json(null, 204);
    }
}
