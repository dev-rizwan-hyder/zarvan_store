<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $storeName;
    public string $currency;
    public string $contactEmail;
    public string $contactPhone;

    public function __construct(public Order $order)
    {
        $this->storeName = (string) StoreSetting::getValue('store_name', config('app.name', 'FikrHub'));
        $this->currency = (string) StoreSetting::getValue('currency_symbol', 'SAR');
        $this->contactEmail = (string) StoreSetting::getValue('contact_email', config('mail.from.address', 'info@fikrhub.com'));
        $this->contactPhone = (string) StoreSetting::getValue('contact_phone', '053-736-4173');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Confirmed: '.$this->order->order_number.' — '.$this->storeName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
        );
    }
}
