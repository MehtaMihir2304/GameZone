<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class FcmHelper
{
    public static function sendPushNotification($token, $title, $body)
    {
        $serverKey = env('FIREBASE_SERVER_KEY');

        $response = Http::withHeaders([
            'Authorization' => 'key=' . $serverKey,
            'Content-Type' => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default',
            ],
        ]);

        return $response->json();
    }
}
