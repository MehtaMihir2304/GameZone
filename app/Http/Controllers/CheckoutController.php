<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Show all addresses for the logged-in customer
     */
    public function selectAddress()
    {
        $customer = session('customer');

        if (!$customer || !isset($customer['id'])) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $addresses = Address::where('customer_id', $customer['id'])->get();

        return view('customer.checkout.address', compact('addresses'));
    }

    /**
     * Store a new delivery address for the logged-in customer
     */
    public function storeAddress(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'mobile'   => 'required|digits:10',
            'address'  => 'required|string|max:255',
            'city'     => 'required|string|max:100',
            'state'    => 'required|string|max:100',
            'pincode'  => 'required|digits:6',
        ]);

        $customer = session('customer');

        if (!$customer || !isset($customer['id'])) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        Address::create([
            'customer_id' => $customer['id'],
            'name'        => $request->name,
            'mobile'      => $request->mobile,
            'address'     => $request->address,
            'city'        => $request->city,
            'state'       => $request->state,
            'pincode'     => $request->pincode,
        ]);

        return redirect()->route('checkout.address')->with('success', 'Address added successfully!');
    }
}
