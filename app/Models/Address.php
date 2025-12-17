<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $table = 'address';

    protected $fillable = [
        'customer_id',
        'address',
        'apartment',
        'city',
        'state',
        'zip',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
