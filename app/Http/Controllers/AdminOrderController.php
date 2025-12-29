<?php

namespace App\Http\Controllers;

use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'orderItems.product', 'address'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'orderItems.product', 'address'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $order = Order::with('customer')->findOrFail($id);
        $order->status = strtolower($request->status);
        $order->save();

        $statusText = [
            'pending' => 'Pending',
            'in_progress' => 'Work in Progress',
            'completed' => 'Completed',
        ][$order->status] ?? ucfirst($order->status);

        // ✅ Send email
        Mail::to($order->customer->email)->send(new OrderStatusUpdated($order, $statusText));

        // ✅ Send FCM push notification
        $fcmToken = $order->customer->fcm_token;
        if ($fcmToken) {
            $this->sendFcmNotification($fcmToken, "📦 Order #{$order->name} Update", "Your order status is now: {$statusText}");
        }

        return response()->json(['success' => true]);
    }

    protected function sendFcmNotification($token, $title, $body)
    {
        $serverKey = env('FCM_SERVER_KEY');
        if (!$serverKey) return;

        Http::withHeaders([
            'Authorization' => 'key=' . $serverKey,
            'Content-Type' => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'icon' => asset('images/logo.png'), // optional icon
            ],
        ]);
    }
}
