<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransactionDetail extends Model
{
    protected $fillable = [
        'stock_transaction_id',
        'product_id',
        'quantity'
    ];

    public function  stockTransaction()
    {
        return $this->belongsTo(StockTransaction::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
