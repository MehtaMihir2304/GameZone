<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CartAddedAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $adminData;

    public function __construct($adminData)
    {
        $this->adminData = $adminData;
    }

    public function build()
    {
        return $this->subject('Customer Cart Activity')
            ->view('emails.cart_added_admin');
    }
}

