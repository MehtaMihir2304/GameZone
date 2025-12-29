<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Show all orders of the logged-in customer.
     */
    public function index()
    {
        // Get customer session (supports object or array)
        $customer = session('customer');

        // Redirect to login if session missing
        if (!$customer || (is_array($customer) && !isset($customer['id'])) || (is_object($customer) && !isset($customer->id))) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $customerId = is_array($customer) ? $customer['id'] : $customer->id;

        // Fetch orders with related products
        $orders = Order::with(['items.product'])
            ->where('customer_id', $customerId)
            ->latest()
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    public function saveToken(Request $request)
    {
        $customerId = session('customer_id');
        if (!$customerId)
            return response()->json(['error' => 'Not logged in'], 401);

        $customer = Customer::find($customerId);
        $customer->fcm_token = $request->fcm_token;
        $customer->save();

        return response()->json(['success' => true]);
    }
}
