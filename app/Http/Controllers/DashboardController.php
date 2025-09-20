<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Services\ItemService;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(ItemService $ItemService)
{
    $stockSummary = $ItemService->getStockSummaryThisMonth();
$data = [
"count_items"    => $ItemService->countItems(),
"stock_in_month" => $ItemService->formatNumberWithComma($stockSummary['stock_arrived_this_month']),
"stock_out_month"=>$ItemService->formatNumberWithComma($stockSummary['stock_out_this_month']),  
"inventory_value"=>$ItemService->inventoryValue(),
"items_popular"=> $ItemService->getPopularItemsWithGrowth(5),
'income_expense' => $ItemService->getIncomeExpensePerMonth(6),
'recent_activities'=>$ItemService->recentActivities()
];

return view('dashboard', [
        'title'       => 'Dashboard Admin',
        'meta_robots' => 'noindex,nofollow',
        'data'        => $data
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
