<?php

namespace Webkul\Shop\Mail\Order;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Sales\Contracts\Shipment;
use Webkul\Shop\Mail\Mailable;

class ShippedNotification extends Mailable
{
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(public Shipment $shipment) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address(
                    $this->shipment->order->customer_email,
                    $this->shipment->order->customer_full_name
                ),
            ],
            subject: trans('shop::app.emails.orders.shipped.subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $resolver = app(\App\Services\EmailTemplateResolver::class);

        $customContent = $resolver->resolve('customer_order_shipped', [
            'shipment' => $this->shipment,
            'order'    => $this->shipment->order,
        ]);

        if ($customContent) {
            return new Content(
                htmlString: $customContent,
            );
        }

        return new Content(
            view: 'shop::emails.orders.shipped',
        );
    }
}
