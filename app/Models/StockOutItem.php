<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOutItem extends Model
{
    protected $fillable = [
        'stock_out_id',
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

    public function stockOut()
    {
        return $this->belongsTo(StockOut::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}