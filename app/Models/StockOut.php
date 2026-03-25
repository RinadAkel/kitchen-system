<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    protected $fillable = [
        'date',
        'received_by',
        'destination_id',
        'beneficiary_group_id',
        'notes',
        'user_id',
    ];

    public function items()
    {
        return $this->hasMany(StockOutItem::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function beneficiaryGroup()
    {
        return $this->belongsTo(BeneficiaryGroup::class);
    }
}