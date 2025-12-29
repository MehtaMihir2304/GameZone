<?php

namespace App\Services;

use Twilio\Rest\Client;
use Exception;

class TwilioService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    public function sendSms($to, $message)
    {
        try {
            $this->client->messages->create($to, [
                'from' => config('services.twilio.from'), // Must be Twilio SMS-enabled number
                'body' => $message,
            ]);
        } catch (Exception $e) {
            \Log::error('Failed to send SMS: ' . $e->getMessage());
            throw $e;
        }
    }
}

