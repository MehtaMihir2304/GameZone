<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_id', 'address_id', 'payment_method', 'amount', 'status'];

    public function orderItems() // ✅ Renamed from items() to orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }


    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

}
