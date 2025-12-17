<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'amount',
        'order_status',
        'customer_id',
        'address_id',
        'product_id',
        'payment_method'
    ];

    // Relationship with Customer
    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    // Relationship with Address
    public function address() {
        return $this->belongsTo(Address::class);
    }

    public function items()
{
    return $this->hasMany(OrderItem::class);
}

}
