<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewBusinessNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $business;
    public $city;
    public $subcategory;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\User  $business
     * @param  string            $city
     * @param  string            $subcategory
     */
    public function __construct($business, $city, $subcategory)
    {
        $this->business    = $business;
        $this->city        = $city;
        $this->subcategory = $subcategory;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('no-reply@bizlx.com', 'Bizlx')
                    ->subject('New Business Notification')
                    ->view('emails.newBusinessNotification')
                    ->with([
                        'business'    => $this->business,
                        'city'        => $this->city,
                        'subcategory' => $this->subcategory,
                    ]);
    }
}
