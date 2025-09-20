<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Backup;
use App\Models\Item;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use ZipArchive;
use App\Services\ItemService; // asumsi ada service sanitasi + escape

class BackupController extends Controller
{
protected $sanitizer;

public function __construct(ItemService $sanitizer)
{
$this->sanitizer = $sanitizer;
}

public function index()
{
$title = "Backup & Restore Data";

$lastBackup = Backup::where('status', 'success')
->orderBy('created_at', 'desc')
->first();

$backups = Backup::orderBy('created_at', 'desc')->get();

// Escape output agar view aman
$backups->transform(function ($b) {
foreach ($b->getAttributes() as $key => $val) {
if (is_string($val)) {
$b->$key = $this->sanitizer->escapeOutput($val);
}
}
return $b;
});

if ($lastBackup && is_string($lastBackup->filename)) {
$lastBackup->filename = $this->sanitizer->escapeOutput($lastBackup->filename);
}

return view('backup_and_restore', [
'title'       => $this->sanitizer->escapeOutput($title),
'meta_robots' => 'noindex,nofollow',
'backups'     => $backups,
'lastBackup'  => $lastBackup,
]);
}

public function backupNow()
{
try {
$timestamp = Carbon::now()->format('Ymd_His');
$zipFilename = "backup_{$timestamp}.zip";
$sqlFilename = "items.sql";
$backupPath = storage_path("app/private/backups/{$zipFilename}");

$tables = ['categories', 'items', 'history_stock'];
$sqlDump = '';

foreach ($tables as $table) {
// Pastikan nama tabel valid (hardcoded di list) => mencegah injection nama tabel
$rows = DB::table($table)->get();
if ($rows->isEmpty()) continue;

foreach ($rows as $row) {
// Escape atau sanitasi nilai tiap kolom
$columns = array_map(function ($val) {
// jika null, biarkan; kalau bukan string/int/float, serialize atau cast
if (is_null($val)) {
return null;
} elseif (is_string($val)) {
// escape single quote dan backslash
return addslashes($val);
} else {
return $val;
}
}, (array)$row);

$keys = array_map(function ($k) {
// sanitasi nama kolom: hanya alphanumeric dan underscore
return preg_replace('/[^A-Za-z0-9_]/', '', $k);
}, array_keys($columns));

// Bangun insert
$sqlDump .= "INSERT INTO `{$table}` (`" 
. implode('`, `', $keys) 
. "`) VALUES ('" 
. implode("', '", array_map(function ($v) {
return is_null($v) ? '' : $v;
}, $columns)) 
. "');\n";
}
}

$tempDir = storage_path("app/temp/{$timestamp}");
File::makeDirectory($tempDir, 0755, true, true);

File::put("{$tempDir}/{$sqlFilename}", $sqlDump);

$sourceDir = public_path('storage/inventory_items');
$destDir = "{$tempDir}/items";
if (File::exists($sourceDir)) {
File::copyDirectory($sourceDir, $destDir);
}

$zip = new ZipArchive();
if ($zip->open($backupPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
throw new \Exception("Gagal membuat file ZIP.");
}

// Tambahkan SQL dump
$zip->addFile("{$tempDir}/{$sqlFilename}", $sqlFilename);

// Tambahkan folder items/
if (File::exists($destDir)) {
$files = File::allFiles($destDir);
foreach ($files as $file) {
$relativePath = 'items/' . $file->getFilename();
$zip->addFile($file->getRealPath(), $relativePath);
}
}

$zip->close();

File::deleteDirectory($tempDir);

$backup = Backup::create([
'filename' => $zipFilename,
'type'     => 'zip',
'size'     => filesize($backupPath),
'status'   => 'success',
]);

return response()->json([
'success'  => true,
'message'  => 'Backup berhasil!',
'filename' => $this->sanitizer->escapeOutput($zipFilename),
'size'     => filesize($backupPath),
'id'       => $backup->id
]);
} catch (\Exception $e) {
Log::error("Backup Gagal: " . $e->getMessage());

Backup::create([
'filename' => 'backup_failed_' . Carbon::now()->format('Ymd_His') . '.zip',
'type'     => 'zip',
'size'     => 0,
'status'   => 'failed',
]);

return response()->json([
'success' => false,
'message' => 'Backup gagal: ' . $this->sanitizer->escapeOutput($e->getMessage()),
], 500);
}
}

public function restore(Request $request)
{
$request->validate([
'backup_file' => 'required|file|mimes:zip|max:2048000', // batasi tipe & ukuran
]);

try {
$file = $request->file('backup_file');
$tempDir = storage_path('app/restore_temp');

if (File::exists($tempDir)) {
File::deleteDirectory($tempDir);
}
File::makeDirectory($tempDir, 0755, true);

$zip = new ZipArchive;
if ($zip->open($file->getRealPath()) !== TRUE) {
throw new \Exception('Gagal mengekstrak ZIP.');
}
$zip->extractTo($tempDir);
$zip->close();

$sqlFile = "{$tempDir}/items.sql";
if (!file_exists($sqlFile)) {
throw new \Exception('File items.sql tidak ditemukan di ZIP.');
}

$sql = file_get_contents($sqlFile);

// Pastikan sql dump hanya berisi insert statements yang valid, minimal lakukan pengecekan
// Bisa simple: cek tidak ada DROP atau DELETE di luar table yang diizinkan
if (stripos($sql, 'DROP TABLE') !== false || stripos($sql, 'DELETE FROM') !== false) {
throw new \Exception('SQL dump berisi perintah yang tidak diizinkan.');
}

DB::statement('SET FOREIGN_KEY_CHECKS=0;');
DB::table('categories')->truncate();
DB::table('items')->truncate();
DB::table('history_stock')->truncate();

foreach (explode(";\n", $sql) as $statement) {
$stmt = trim($statement);
if (!empty($stmt)) {
DB::statement($stmt);
}
}

DB::statement('SET FOREIGN_KEY_CHECKS=1;');

$itemsFolder = "{$tempDir}/items";
if (File::exists($itemsFolder)) {
$destination = public_path('storage/inventory_items');
// Hapus isi lama & rebuild folder
File::deleteDirectory($destination);
File::makeDirectory($destination, 0755, true);
File::copyDirectory($itemsFolder, $destination);
}

File::deleteDirectory($tempDir);

return response()->json([
'success' => true,
'message' => 'Restore berhasil!',
]);
} catch (\Exception $e) {
Log::error("Restore Gagal: " . $e->getMessage());

return response()->json([
'success' => false,
'message' => 'Restore gagal: ' . $this->sanitizer->escapeOutput($e->getMessage()),
], 500);
}
}

public function downloadBackup($id)
{
$backup = Backup::findOrFail($id);

$path = storage_path('app/private/backups/' . $backup->filename);
if (!File::exists($path)) {
return redirect()->back()->with('error', 'File backup tidak ditemukan!');
}

// escape filename kalau muncul di view/error
$escapedFilename = is_string($backup->filename) ? $this->sanitizer->escapeOutput($backup->filename) : $backup->filename;

return response()->download($path, $escapedFilename);
}

public function deleteBackup($id)
{
$backup = Backup::findOrFail($id);

// validasi path file backup
$filename = $backup->filename;
if (Storage::disk('local')->exists('private/backups/' . $filename)) {
Storage::disk('local')->delete('private/backups/' . $filename);
}

$backup->delete();

return response()->json([
'success' => true,
'message' => 'Backup berhasil dihapus',
]);
}

public function saveSettings(Request $request)
{
$data = $request->validate([
'auto_backup' => 'required|boolean',
'frequency'   => 'required|string|in:daily,weekly,monthly',
'time'        => 'required|string', // bisa validasi tambahan waktu jika format spesifik
'retention'   => 'required|integer|min:1',
]);

// Sanitasi input string yang mungkin user-supplied
if (isset($data['frequency']) && is_string($data['frequency'])) {
$data['frequency'] = $this->sanitizer->sanitizeInput($data['frequency']);
}
if (isset($data['time']) && is_string($data['time'])) {
$data['time'] = $this->sanitizer->sanitizeInput($data['time']);
}

return response()->json([
'message'  => 'Pengaturan backup otomatis berhasil disimpan',
'settings' => $data,
]);
}
}
