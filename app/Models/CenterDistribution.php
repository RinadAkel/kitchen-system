<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CenterDistribution extends Model
{
    protected $fillable = [
        'date',
        'center',
        'item',
        'quantity',
        'size',
        'organization',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}