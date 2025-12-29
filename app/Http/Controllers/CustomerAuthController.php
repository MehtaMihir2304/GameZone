<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Session;
use App\Services\TwilioService;

class CustomerAuthController extends Controller
{
    // Show register form
    public function showRegister()
    {
        return view('customer.register');
    }

    // Register new customer
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'mobile' => 'required|unique:customers',
            'email' => 'required|email|unique:customers',
            'password' => 'required|min:6|confirmed',
            'captcha' => 'required|captcha',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Customer::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.login')->with('success', 'Registration successful. Please login.');
    }

    // Show login form
    public function showLogin()
    {
        return view('customer.login');
    }

    // Login logic with FCM token saving
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'fcm_token' => 'nullable|string'
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if ($customer && Hash::check($request->password, $customer->password)) {
            session(['customer' => $customer]);

            // ✅ Save FCM token if passed
            if ($request->filled('fcm_token')) {
                $customer->fcm_token = $request->fcm_token;
                $customer->save();
            }

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid email or password.');
    }

    // Logout and clear FCM token
    public function logout()
    {
        $sessionCustomer = session('customer');

        if ($sessionCustomer) {
            $customer = Customer::find($sessionCustomer->id);
            if ($customer) {
                $customer->fcm_token = null;
                $customer->save();
            }
        }

        session()->forget('customer');
        return redirect()->route('customer.login');
    }

    // Send OTP (email or mobile)
    public function sendOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
        ]);

        $identifier = $request->identifier;

        $customer = Customer::where('email', $identifier)
            ->orWhere('mobile', $identifier)
            ->first();

        if (!$customer) {
            return back()->with('error', 'No customer found with that email or mobile number.');
        }

        $otp = rand(100000, 999999);
        $customer->otp = $otp;
        $customer->otp_expires_at = now()->addMinutes(5);
        $customer->save();

        try {
            if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                Mail::to($customer->email)->send(new SendOtpMail($otp));
                $message = 'OTP sent to your email address.';
            } else {
                $twilio = new TwilioService();
                $mobile = preg_match('/^\+91/', $customer->mobile) ? $customer->mobile : '+91' . $customer->mobile;
                $twilio->sendSms($mobile, "Your OTP is: $otp");
                $message = 'OTP sent to your mobile number.';
            }
        } catch (\Exception $e) {
            \Log::error('OTP send failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to send OTP. Try again.');
        }

        return redirect()->route('customer.otp.form', $customer->id)
            ->with('success', $message);
    }

    // Show OTP verification form
    public function showOtpForm($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customer.verify_otp', compact('customer'));
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $customer = Customer::find($request->customer_id);

        if ($customer && $customer->otp == $request->otp && now()->lt($customer->otp_expires_at)) {
            session(['customer' => $customer]);
            $customer->otp = null;
            $customer->otp_expires_at = null;
            $customer->save();

            return redirect()->route('dashboard')->with('success', 'Login successful.');
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP']);
    }

    // Resend OTP
    public function resendOtp($id)
    {
        $customer = Customer::findOrFail($id);

        $otp = rand(100000, 999999);
        $customer->otp = $otp;
        $customer->otp_expires_at = now()->addMinutes(5);
        $customer->save();

        try {
            if (filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                Mail::to($customer->email)->send(new SendOtpMail($otp));
            }

            $twilio = new TwilioService();
            $mobile = preg_match('/^\+91/', $customer->mobile) ? $customer->mobile : '+91' . $customer->mobile;
            $twilio->sendSms($mobile, "Your OTP is: $otp");
        } catch (\Exception $e) {
            \Log::error('Resend OTP failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to resend OTP. Try again.');
        }

        return back()->with('success', 'OTP resent successfully.');
    }

    // Save FCM token via API call (used in background)
    public function saveToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string'
        ]);

        $sessionCustomer = session('customer');

        if (!$sessionCustomer) {
            return response()->json(['error' => 'Customer not logged in'], 401);
        }

        $customer = Customer::find($sessionCustomer->id);
        if ($customer) {
            $customer->fcm_token = $request->fcm_token;
            $customer->save();
        }

        return response()->json(['success' => true, 'message' => 'FCM token saved']);
    }
}
