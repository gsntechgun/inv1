<?php

// app/Http/Controllers/ItemController.php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\HistoryStock;


use App\Services\ItemService;



class ItemController extends Controller
{
    protected $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|min:1|max:20|unique:items,code',
            'name'        => 'required|string|min:3|max:100',
            'category'    => 'required|string|max:50',
            'stock'       => 'required|integer|digits_between:1,12',
            'price'       => 'required|integer|digits_between:1,12',
            'description' => 'nullable|string|min:1|max:1000',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Sanitasi semua field yang bertipe string (kecuali image)
        foreach ($validated as $key => $value) {
            // Skip non-string fields, termasuk integer dan null
            if (is_string($value)) {
                $validated[$key] = $this->itemService->sanitizeInput($value);
            }
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('inventory_items', 'public');
            $validated['image_path'] = $path;
        }

        $item = Item::create($validated);

        // Escape output untuk semua field string, supaya aman di response JSON
        foreach ($item->getAttributes() as $key => $value) {
            if (is_string($value)) {
                $item->$key = $this->itemService->escapeOutput($value);
            }
        }

        return response()->json([
            'message' => 'Item successfully added.',
            'data'    => $item
        ]);
    }
    
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'code'        => 'required|string|min:1|max:20|unique:items,code,' . $item->id,
            'name'        => 'required|string|min:1|max:100',
            'category'    => 'required|string|max:50',
            'stock'       => 'required|integer|digits_between:1,12',
            'price'       => 'required|integer|digits_between:1,12',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Sanitasi semua field string
        foreach ($validated as $key => $value) {
            if (is_string($value)) {
                $validated[$key] = $this->itemService->sanitizeInput($value);
            }
        }

        if ($request->hasFile('image')) {
            if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }

            $path = $request->file('image')->store('inventory_items', 'public');
            $validated['image_path'] = $path;
        }

        $item->update($validated);

        // Escape output semua field string sebelum return response
        foreach ($item->getAttributes() as $key => $value) {
            if (is_string($value)) {
                $item->$key = $this->itemService->escapeOutput($value);
            }
        }

        return response()->json([
            'message' => 'Item successfully updated.',
            'data'    => $item
        ]);
    }

    public function destroy(Item $item)
    {
        if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return response()->json([
            'message' => 'Item successfully deleted.'
        ]);
    }

public function index()
{
$items = Item::orderBy('created_at', 'desc')->get();

$items->transform(function ($item) {
$masuk = HistoryStock::where('item_id', $item->id)
->where('type', 'masuk')
->sum('quantity');

$keluar = HistoryStock::where('item_id', $item->id)
->where('type', 'keluar')
->sum('quantity');
$item->current_stock = $item->stock+$masuk - $keluar;
return $item;
});

return response()->json([
'data' => $items
]);
}
  

    public function show(Item $item)
    {
        return response()->json([
            'data' => $item
        ]);
    }
    
}

