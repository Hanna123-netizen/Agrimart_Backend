<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
    ];

    // Relationship with Address
    public function addresses() {
        return $this->hasMany(Address::class);
    }

    // Relationship with Order
    public function orders() {
        return $this->hasMany(Order::class);
    }
}
