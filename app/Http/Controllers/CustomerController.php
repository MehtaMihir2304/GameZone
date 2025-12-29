<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Save FCM token to the logged-in customer's record
     */
    public function saveToken(Request $request)
    {
        $customer = session('customer');
        if ($customer && isset($request->fcm_token)) {
            Customer::where('id', $customer['id'])->update(['fcm_token' => $request->fcm_token]);
            return response()->json(['status' => 'Token saved']);
        }
        return response()->json(['error' => 'Not logged in'], 401);
    }


    /**
     * Send Notification to all customers with FCM tokens
     */
    public function sendNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $firebaseTokens = Customer::whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

        if (empty($firebaseTokens)) {
            return response()->json(['error' => 'No customers with tokens'], 404);
        }

        $SERVER_API_KEY = env('FCM_SERVER_KEY'); // Make sure you store your key in .env

        $data = [
            "registration_ids" => $firebaseTokens,
            "notification" => [
                "title" => $request->title,
                "body" => $request->body,
            ],
        ];

        $dataString = json_encode($data);

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);
        curl_close($ch);

        return response()->json(['success' => true, 'response' => json_decode($response)]);
    }
}
