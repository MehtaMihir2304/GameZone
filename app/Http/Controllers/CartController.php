<?php

namespace App\Http\Controllers;

use App\Mail\CartAddedAdminMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Size;
use App\Models\Color;

class CartController extends Controller
{
    private function getAuthenticatedCustomer()
    {
        $customer = session('customer');
        if (!$customer || !isset($customer['id']) || !Customer::find($customer['id'])) {
            return null;
        }
        return $customer;
    }

    public function index()
    {
        $products = Product::all();
        return view('customer.products.index', compact('products'));
    }

    public function view()
    {
        $customer = $this->getAuthenticatedCustomer();
        if (!$customer) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $cartItems = Cart::with(['product', 'size', 'color'])
            ->where('customer_id', $customer['id'])
            ->get();

        return view('customer.products.cart.cart', compact('cartItems'));
    }

    public function add(Request $request, $id)
    {
        $customer = $this->getAuthenticatedCustomer();
        if (!$customer) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $product = Product::findOrFail($id);

        $request->validate([
            'selected_size' => 'nullable|exists:sizes,id',
            'selected_color' => 'nullable|exists:colors,id',
        ]);

        $exists = Cart::where('customer_id', $customer['id'])
            ->where('product_id', $id)
            ->where('size_id', $request->selected_size)
            ->where('color_id', $request->selected_color)
            ->first();

        if ($exists) {
            return redirect()->route('cart.view')->with('success', 'Product already in cart!');
        }

        // ✅ Save cart item
        Cart::create([
            'customer_id' => $customer['id'],
            'product_id'  => $product->id,
            'size_id'     => $request->selected_size,
            'color_id'    => $request->selected_color,
            'price'       => $product->price,
            'image'       => $product->image,
        ]);

        // ✅ Get size & color names
        $sizeName = Size::find($request->selected_size)?->name ?? 'N/A';
        $colorName = Color::find($request->selected_color)?->name ?? 'N/A';

        // ✅ Send to admin only
        $adminData = [
            'customer_name'  => $customer['name'] ?? 'Unknown',
            'customer_email' => $customer['email'] ?? 'unknown@example.com',
            'product_name'   => $product->name,
            'product_price'  => $product->price,
            'quantity'       => 1,
            'size_name'      => $sizeName,
            'color_name'     => $colorName,
        ];

        Mail::to('mehtamihir2304@gmail.com')->send(new CartAddedAdminMail($adminData));

        return redirect()->route('cart.view')->with('success', 'Product added to cart. Admin notified!');
    }

    public function remove($id)
    {
        $customer = $this->getAuthenticatedCustomer();
        if (!$customer) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        $cart = Cart::where('id', $id)
            ->where('customer_id', $customer['id'])
            ->first();

        if ($cart) {
            $cart->delete();
            return redirect()->route('cart.view')->with('success', 'Item removed from cart.');
        }

        return redirect()->route('cart.view')->with('error', 'Item not found in your cart.');
    }

    public function clear()
    {
        $customer = $this->getAuthenticatedCustomer();
        if (!$customer) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }

        Cart::where('customer_id', $customer['id'])->delete();

        return redirect()->route('cart.view')->with('success', 'Cart cleared!');
    }
}
