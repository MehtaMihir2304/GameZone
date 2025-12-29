<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomerApiAuthController extends Controller
{
    // ✅ Register API
    // public function register(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|string|max:255',
    //         'mobile' => 'required|unique:customers',
    //         'email' => 'required|email|unique:customers',
    //         'password' => 'required|min:6',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    //     }

    //     $customer = Customer::create([
    //         'name' => $request->name,
    //         'mobile' => $request->mobile,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //     ]);

    //     return response()->json(['status' => true, 'message' => 'Registered successfully', 'data' => $customer]);
    // }

    // // ✅ Login API
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'identifier' => 'required', // mobile or email
    //         'password' => 'required',
    //         'fcm_token' => 'nullable|string'
    //     ]);

    //     $customer = Customer::where('email', $request->identifier)
    //         ->orWhere('mobile', $request->identifier)
    //         ->first();

    //     if (!$customer || !Hash::check($request->password, $customer->password)) {
    //         return response()->json(['status' => false, 'message' => 'Invalid credentials'], 401);
    //     }

    //     // Optional: update FCM token
    //     if ($request->filled('fcm_token')) {
    //         $customer->fcm_token = $request->fcm_token;
    //         $customer->save();
    //     }

    //     return response()->json(['status' => true, 'message' => 'Login successful', 'data' => $customer]);
    // }

    // // ✅ GET Customer Profile
    // public function profile($id)
    // {
    //     $customer = Customer::find($id);

    //     if (!$customer) {
    //         return response()->json(['status' => false, 'message' => 'Customer not found'], 404);
    //     }

    //     return response()->json(['status' => true, 'data' => $customer]);
    // }

    public function fetch(Request $request)
    {
        $id = $request->input('id'); // get ID from form-data

        if ($id) {
            $customer = Customer::find($id);

            if (!$customer) {
                return response()->json(['status' => false, 'message' => 'Customer not found'], 404);
            }

            // Convert to IST
            $customer->created_at = Carbon::parse($customer->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $customer->updated_at = Carbon::parse($customer->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');

            return response()->json(['status' => true, 'data' => $customer]);
        }

        // All customers if ID not given
        $customers = Customer::all()->map(function ($customer) {
            $customer->created_at = Carbon::parse($customer->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $customer->updated_at = Carbon::parse($customer->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            return $customer;
        });

        return response()->json(['status' => true, 'data' => $customers]);
    }



}

