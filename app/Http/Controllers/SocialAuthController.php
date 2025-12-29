<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\Customer;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('customer.login')->with('error', 'Authentication failed.');
        }

        $customer = Customer::where('email', $user->getEmail())->first();

        if (!$customer) {
            // Register new customer
            $customer = Customer::create([
                'name' => $user->getName() ?? $user->getNickname(),
                'email' => $user->getEmail(),
                'mobile' => '0000000000', // default or prompt later
                'password' => bcrypt(uniqid()), // random password
            ]);
        }

        session(['customer' => $customer->toArray()]);

        return redirect()->route('dashboard');
    }
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('customer.login')->with('error', 'Google login failed.');
        }

        // Check if the customer exists
        $customer = Customer::where('email', $user->getEmail())->first();

        // If not, create one
        if (!$customer) {
            $customer = Customer::create([
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'mobile' => '0000000000',
                'password' => bcrypt(Str::random(16)), // random password
            ]);
        }

        // Store in session
        session(['customer' => $customer->toArray()]);

        return redirect()->route('dashboard');
    }
}

