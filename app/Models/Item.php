<?php
// app/Models/Item.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'stock', 'price', 'description', 'image_path'
    ];

    protected static function booted()
    {
        static::deleting(function ($item) {
            if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }
        });
    }
}
