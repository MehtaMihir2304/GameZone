<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'customer_id',
        'product_id',
        'size_id',
        'color_id',
        'price',
        'image',
    ];

    // app/Models/Cart.php
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }
    public function dashboard()
    {
        $customer = session('customer');

        $cartCount = 0;

        if ($customer && isset($customer['id'])) {
            $cartCount = Cart::where('customer_id', $customer['id'])->count();
        }

        return view('customer.dashboard', compact('cartCount'));
    }
}
