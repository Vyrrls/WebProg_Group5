<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    public $timestamps = false;

    protected $fillable = ['transaction_id', 'product_id', 'name', 'price', 'quantity'];

    public function getSubtotalAttribute(): int
    {
        return $this->price * $this->quantity;
    }
}
