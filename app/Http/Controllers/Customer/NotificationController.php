<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class NotificationController extends Controller
{
    public function saveToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $customer = session('customer');

        if ($customer && isset($customer['id'])) {
            $model = Customer::find($customer['id']);
            if ($model) {
                $model->fcm_token = $request->fcm_token;
                $model->save();

                return response()->json(['message' => 'FCM token saved.']);
            }
        }

        return response()->json(['error' => 'Customer not found.'], 404);
    }
}
