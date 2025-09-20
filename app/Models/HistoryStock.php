<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item;

class HistoryStock extends Model
{
    protected $table = 'history_stock';
    protected $fillable = [
        'date',
        'item_id',
        'item',
        'type',
        'quantity',
        'description',
    ];
    	public function itemIncome()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
    
}
