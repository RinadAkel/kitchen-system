<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockInItem extends Model
{
    protected $fillable = [
        'stock_in_id',
        'item_id',
        'item_number',
        'item_description',
        'unit_of_measure',
        'quantity_of_measure',
        'quantity_ordered',
        'total',
        'notes',
        'quantity',
    ];

    public function stockIn()
    {
        return $this->belongsTo(StockIn::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}