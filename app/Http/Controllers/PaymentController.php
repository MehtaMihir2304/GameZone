<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Address;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Show payment page
     */
    public function show(Request $request)
    {
        $customer = session('customer');
        if (!$customer || !isset($customer['id'])) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $addressId = $request->input('address_id');
        $address = Address::where('customer_id', $customer['id'])
            ->where('id', $addressId)
            ->firstOrFail();

        $cartItems = Cart::where('customer_id', $customer['id'])->get();
        $cartTotal = $cartItems->sum(fn($item) => $item->price * ($item->quantity ?? 1));

        return view('customer.checkout.payment', compact('customer', 'address', 'cartItems', 'cartTotal'));
    }

    /**
     * Place the order
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|string|in:UPI,Credit Card,Debit Card,EMI,Cash on Delivery',
        ]);

        $customer = session('customer');
        if (!$customer || !isset($customer['id'])) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $cartItems = Cart::where('customer_id', $customer['id'])->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.view')->with('error', 'Your cart is empty.');
        }

        $totalAmount = $cartItems->sum(fn($item) => $item->price * ($item->quantity ?? 1));

        // ✅ Razorpay: Create order if not COD
        if ($request->payment_method !== 'Cash on Delivery') {
            try {
                $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

                $razorpayOrder = $api->order->create([
                    'receipt' => 'ORD_' . Str::random(8),
                    'amount' => $totalAmount * 100,
                    'currency' => 'INR',
                ]);
            } catch (\Exception $e) {
                return back()->with('error', 'Razorpay Error: ' . $e->getMessage());
            }
        }

        // ✅ Store order
        $order = Order::create([
            'customer_id' => $customer['id'],
            'address_id' => $request->address_id,
            'payment_method' => $request->payment_method,
            'amount' => $totalAmount,
            'status' => 'Pending',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity ?? 1,
                'price' => $item->price,
            ]);
        }

        // ✅ Clear cart
        Cart::where('customer_id', $customer['id'])->delete();

        // ✅ Load customer + products
        $order->load(['items.product', 'customer']);

        // ✅ Send confirmation email
        if ($order->customer && $order->customer->email) {
            Mail::to($order->customer->email)->send(new OrderConfirmationMail($order));
        }

        // ✅ Firebase Push Notification

        if ($order->customer && $order->customer->fcm_token) {
            try {
                Http::withHeaders([
                    'Authorization' => 'key=' . env('FCM_SERVER_KEY'),
                    'Content-Type' => 'application/json',
                ])->post('https://fcm.googleapis.com/fcm/send', [
                            'to' => $order->customer->fcm_token,
                            'notification' => [
                                'title' => 'Order Confirmed!',
                                'body' => 'Your order #' . $order->id . ' was successfully placed.',
                            ],
                            'priority' => 'high',
                        ]);
            } catch (\Exception $e) {
                \Log::error("❌ FCM send error: " . $e->getMessage());
            }
        }
        return redirect()->route('checkout.confirmation')->with('success', 'Order placed successfully.');
    }

    /**
     * Confirmation Page
     */
    public function confirmation()
    {
        return view('customer.checkout.confirmation');
    }
}
