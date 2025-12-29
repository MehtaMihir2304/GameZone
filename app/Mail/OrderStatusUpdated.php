<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $statusText;

    public function __construct(Order $order, $statusText)
    {
        $this->order = $order;
        $this->statusText = $statusText;
    }

    public function build()
    {
        return $this->subject('Order Status Updated')
            ->view('emails.order_status_updated');
    }
}

