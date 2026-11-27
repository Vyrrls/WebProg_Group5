<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['user_id', 'address', 'total'];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function getCodeAttribute(): string
    {
        return sprintf('TR%03d', $this->id);
    }
}
