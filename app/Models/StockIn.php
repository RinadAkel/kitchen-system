<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    protected $fillable = [
        'date',
        'source',
        'received_by',
        'notes',
        'user_id',
    ];

    public function items()
    {
        return $this->hasMany(StockInItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}