<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username', 'name', 'email', 'password', 'address', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
