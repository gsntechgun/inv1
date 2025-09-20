<?php 
// app/Services/ItemService.php
namespace App\Services;
use App\Models\Item;
use App\Models\HistoryStock;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use App\Models\Backup;

Carbon::setLocale('id');
class ItemService
{
public function getItem($id)
{
return Item::findOrFail($id);
}

public function updateStock(Item $item, string $type, int $quantity): void
{
$type = strtolower($type);

if ($type === 'keluar') {
$item->stock -= $quantity;
} elseif ($type === 'masuk') {
$item->stock += $quantity;
}

$item->save();
}

public function countItems(): int
{
return Item::count();
}

public function countStockin(): int
{
return HistoryStock::where('type', 'masuk')->sum('quantity');
}

public function countStockout(): int
{
return HistoryStock::where('type', 'keluar')->sum('quantity');
}

public function inventoryValue(): string
{
$items = Item::all();
$total = 0;

foreach ($items as $item) {
$masuk = HistoryStock::where('item_id', $item->id)
->where('type', 'masuk')
->sum('quantity');

$keluar = HistoryStock::where('item_id', $item->id)
->where('type', 'keluar')
->sum('quantity');

$current_stock = $item->stock + $masuk - $keluar;

$total += $current_stock * $item->price;
}
return $this->formatRupiah($total);
}

private function formatRupiah($value): string
{
if ($value <= 0) return 'Rp 0';

$result = 'Rp ';
$parts = [];

$miliar = floor($value / 1_000_000_000);
if ($miliar > 0) {
$parts[] = $miliar . ' m';
$value -= $miliar * 1_000_000_000;
}

$juta = floor($value / 1_000_000);
if ($juta > 0) {
$parts[] = $juta . ' jt';
$value -= $juta * 1_000_000;
}

$ribu = floor($value / 1_000);
if ($ribu > 0) {
$parts[] = $ribu . ' rb';
$value -= $ribu * 1_000;
}

if ($value > 0) {
$parts[] = number_format($value, 0, ',', '.');
}

return $result . implode(' ', $parts);
}

public function stockHistoryReportDetail()
{
$items = Item::all();
$report = [];

foreach ($items as $item) {
$historyRecords = HistoryStock::where('item_id', $item->id)
->orderBy('created_at', 'desc')
->get(['type', 'quantity', 'created_at', 'description', 'date']);

if ($historyRecords->isEmpty()) {
// Kalau gak ada history, tetap tampil 1 item tanpa details
$date = explode(' ', $item->updated_at)[0];
$report[] = [
'code'       => $item->code,
'name'       => $item->name,
'category'   => $item->category,
'stock'      => $item->stock,
'image_path' => $item->image_path,
'stock_in'   => 0,
'stock_out'  => 0,
'details'    => [],
'date'       => $date
];
continue; // lanjut ke item berikutnya
}

// Group history by date (tangani juga record tanpa tanggal atau tanggal null)
$historyByDate = [];
$hasDate = false;
foreach ($historyRecords as $record) {
$date = $record->date ?: 'No Date'; // kalau null kasih placeholder supaya gak hilang

if ($date !== 'No Date') $hasDate = true;

if (!isset($historyByDate[$date])) {
$historyByDate[$date] = [];
}

$historyByDate[$date][] = [
'type'        => $record->type,
'quantity'    => $record->quantity,
'created_at'  => $record->created_at->format('H:i:s'),
'description' => $record->description,
];
}

if (!$hasDate) {
// Kalau semua history gak ada tanggal, buat 1 entry tanpa grouping per tanggal
$stockIn = $historyRecords->where('type', 'masuk')->sum('quantity');
$stockOut = $historyRecords->where('type', 'keluar')->sum('quantity');

$report[] = [
'code'       => $item->code,
'name'       => $item->name,
'category'   => $item->category,
'stock'      => $item->stock,
'image_path' => $item->image_path,
'stock_in'   => $stockIn,
'stock_out'  => $stockOut,
'details'    => $historyByDate,
'date'       => null,
];
} else {
// Kalau ada tanggal, buat entry per tanggal
foreach ($historyByDate as $date => $histories) {
$stockIn = 0;
$stockOut = 0;
foreach ($histories as $history) {
if ($history['type'] === 'masuk') {
$stockIn += $history['quantity'];
} elseif ($history['type'] === 'keluar') {
$stockOut += $history['quantity'];
}
}

$report[] = [
'code'       => $item->code,
'name'       => $item->name,
'category'   => $item->category,
'stock'      => $item->stock,
'image_path' => $item->image_path,
'stock_in'   => $stockIn,
'stock_out'  => $stockOut,
'details'    => [$date => $histories],
'date'       => $date === 'No Date' ? null : $date,
];
}
}
}
return $report;
}


public function getStockSummaryThisMonth()
{
    $currentMonth = Carbon::now()->format('Y-m'); 
    
    $stockArrived = HistoryStock::where('type', 'masuk')
        ->whereYear('date', Carbon::now()->year)
        ->whereMonth('date', Carbon::now()->month)
        ->sum('quantity');

    $stockOut = HistoryStock::where('type', 'keluar')
        ->whereYear('date', Carbon::now()->year)
        ->whereMonth('date', Carbon::now()->month)
        ->sum('quantity');

    return [
        'stock_arrived_this_month' => $stockArrived,
        'stock_out_this_month'     => $stockOut,
    ];
}

 public function formatNumberWithComma($number)
 {
  return number_format($number, 0, ',', ',');
}


public function getPopularItemsWithGrowth(int $limit = 5)
{
    $now = Carbon::now();
    $stockOutThisMonth = HistoryStock::selectRaw('item_id, SUM(quantity) as total_keluar')
        ->where('type', 'keluar')
        ->whereYear('date', $now->year)
        ->whereMonth('date', $now->month)
        ->groupBy('item_id');

    // Total masuk
    $stockIn = HistoryStock::selectRaw('item_id, SUM(quantity) as total_masuk')
        ->where('type', 'masuk')
        ->groupBy('item_id');

    $items = Item::select(
            'items.id',
            'items.name',
            'items.stock',
            'this_month.total_keluar',
            'stock_in.total_masuk'
        )
        ->leftJoinSub($stockOutThisMonth, 'this_month', function ($join) {
            $join->on('items.id', '=', 'this_month.item_id');
        })
        ->leftJoinSub($stockIn, 'stock_in', function ($join) {
            $join->on('items.id', '=', 'stock_in.item_id');
        })
        ->orderByDesc('this_month.total_keluar')
        ->limit($limit)
        ->get();

    $result = [];

    foreach ($items as $item) {
        $stokMasuk = $item->total_masuk ?? 0;
        $stokAwal = $item->stock ?? 0;
        $terjual = $item->total_keluar ?? 0;
        $stokAwalTotal =  $stokAwal+$stokMasuk ;

        if ($stokAwalTotal == 0) {
            $growthPercent = 0;
        } else {
            $growthPercent = ($terjual / $stokAwalTotal) * 100;
        }

        $growthPercent = round($growthPercent, 1);
        $growthSign = $growthPercent >= 0 ? '+' : '';

        $result[] = [
            'name'    => $item->name,
            'terjual' => $terjual,
            'growth'  => "{$growthSign}{$growthPercent}%",
        ];
    }

    return $result;
}

public function getIncomeExpensePerMonth(int $monthsBack = 6): array
{
    $now = Carbon::now();
    $startDate = $now->copy()->subMonths($monthsBack)->startOfMonth();

    $histories = HistoryStock::with('itemIncome')
        ->where('date', '>=', $startDate)
        ->get();

    $summary = [];

foreach ($histories as $history) {
    $monthKey = Carbon::parse($history->date)->format('Y-m');

    if (!isset($summary[$monthKey])) {
        $summary[$monthKey] = [
            'income' => 0,
            'expense' => 0,
        ];
    }

    if ($history->type === 'keluar') {
        if (!$history->itemIncome) continue; 
        $amount = $history->quantity * $history->itemIncome->price;
        $summary[$monthKey]['expense'] += $amount;
        
    } elseif ($history->type === 'masuk') {
     if (!$history->itemIncome) continue;
        $amount = $history->quantity * $history->itemIncome->price;
        $summary[$monthKey]['income'] += $amount;
    }
}
    ksort($summary);
    return $summary;
}

// Mengambil aktivitas terbaru (stok & barang baru)

public static function recentActivities(int $limit = 6): Collection
{
    // 1. Stok Masuk/Keluar
    $stockLogs = HistoryStock::with(['itemIncome'])
        ->select('id', 'item_id', 'quantity', 'type', 'created_at')
        ->get();

    // 2. Barang Baru
    $newItems = Item::select('id', 'name', 'created_at')
        ->get()
        ->map(function ($item) {
            return (object)[
                'type' => 'baru',
                'item' => $item->name,
                'user' => (object)['name' => 'Sistem'],
                'qty' => 0,
                'created_at' => $item->created_at,
            ];
        });

    // 3. Backup Terbaru (Ambil 1 backup terakhir)
    $backups = Backup::orderByDesc('created_at')
        ->take(1)
        ->get()
        ->map(function ($backup) {
            return (object)[
                'type' => 'backup',
                'filename' => $backup->filename,
                'status' => $backup->status,
                'user' => (object)['name' => 'Sistem'],
                'created_at' => $backup->created_at,
            ];
        });

    // Gabungkan semua
    $activities = $stockLogs->concat($newItems)->concat($backups);

    // Urutkan dan ambil limit
    $recent = $activities->sortByDesc('created_at')->take($limit);

    // Format hasil
    return $recent->map(function ($log) {
        $type = $log->type ?? 'unknown';
        $userName = $log->user->name ?? 'Sistem';
        $title = $desc = '';

        switch ($type) {
            case 'masuk':
                $itemName = $log->itemIncome->name ?? '-';
                $qty = $log->quantity ?? 0;
                $title = "Stok Masuk - $itemName";
                $desc = "$qty unit ditambahkan oleh $userName";
                break;

            case 'keluar':
                $itemName = $log->itemIncome->name ?? '-';
                $qty = $log->quantity ?? 0;
                $title = "Stok Keluar - $itemName";
                $desc = "$qty unit dikeluarkan untuk penjualan";
                break;

            case 'baru':
                $itemName = $log->item ?? '-';
                $title = "Barang Baru - $itemName";
                $desc = "Ditambahkan ke inventori oleh $userName";
                break;

            case 'backup':
                $status = $log->status ?? 'unknown';
                $filename = $log->filename ?? '-';
                $title = "Backup Data - $filename";
                $desc = "Backup status: $status oleh $userName";
                break;

            default:
                $title = "Aktivitas Tidak Diketahui";
                $desc = "Dilakukan oleh $userName";
                break;
        }

        return [
            'title' => $title,
            'desc' => $desc,
            'time' => Carbon::parse($log->created_at)->diffForHumans(),
        ];
    });
}

public function sanitizeInput(?string $input): ?string
    {
        if (is_null($input)) {
            return null;
        }

        // Hapus semua tag HTML termasuk <script>, <style>, dll
        $clean = strip_tags($input);

        // Hapus karakter atau pola lain yang mencurigakan (contoh: script tag dalam bentuk encoded)
        // Bisa ditambah jika perlu

        return $clean;
    }
public function escapeOutput(?string $output): ?string
    {
        if (is_null($output)) {
            return null;
        }

        return e($output);
    }

}