<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'supplier_id',
        'transaction_code',
        'type',
        'recipient',
        'transaction_code',
        'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockTransactionDetails()
    {
        return $this->hasMany(StockTransactionDetail::class);
    }
}
