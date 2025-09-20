<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ItemService;

class StockReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(ItemService $itemService)
{
    $total_items = $itemService->countItems();
    $stock_in = $itemService->countStockin();
    $stock_out = $itemService->countStockout();
    $inventory_value = $itemService->inventoryValue();
    $stockHistoryReportDetail = $itemService->stockHistoryReportDetail();

    // Escape semua data string/berpotensi disisipkan script
    $data = [
        'total_items'      => $itemService->escapeOutput($itemService->formatNumberWithComma($total_items)),
        'stock_in'         => $itemService->escapeOutput($itemService->formatNumberWithComma($stock_in)),
        'stock_out'        => $itemService->escapeOutput($itemService->formatNumberWithComma($stock_out)),
        'inventory_value'  => $itemService->escapeOutput($inventory_value),
        'stock_report'     => collect($stockHistoryReportDetail)->map(function ($item) use ($itemService) {

            foreach ($item as $key => $val) {
                if (is_string($val)) {
                    $item[$key] = $itemService->escapeOutput($val);
                }
            }
            return $item;
        })->toArray(),
    ];

    return view('stock_report', [
        'title'        => 'Laporan Stok',
        'meta_robots'  => 'noindex,nofollow',
        'data'         => $data,
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
