<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $storeName;
    public string $currency;

    public function __construct(public Order $order)
    {
        $this->storeName = (string) StoreSetting::getValue('store_name', config('app.name', 'FikrHub'));
        $this->currency = (string) StoreSetting::getValue('currency_symbol', 'SAR');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->order->customer_email],
            subject: 'New Order '.$this->order->order_number.' ('.$this->currency.' '.number_format((float) $this->order->total, 0).') — '.$this->order->customer_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-order-admin',
        );
    }
}
