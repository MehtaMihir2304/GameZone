<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class TokenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $sessionCustomer = session('customer');

        if (!$sessionCustomer) {
            return response()->json(['error' => 'Not logged in'], 401);
        }

        $customer = is_array($sessionCustomer)
            ? Customer::find($sessionCustomer['id'])
            : Customer::find($sessionCustomer->id);

        if (!$customer) {
            return response()->json(['error' => 'Customer not found'], 404);
        }

        $customer->fcm_token = $request->fcm_token;
        $customer->save();

        return response()->json(['success' => true]);
    }
}

