<?php

namespace Webkul\Admin\Mail\Order;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Admin\Mail\Mailable;
use Webkul\Sales\Contracts\Shipment;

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
                    core()->getAdminEmailDetails()['email'],
                    core()->getAdminEmailDetails()['name']
                ),
            ],
            subject: trans('admin::app.emails.orders.shipped.subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $resolver = app(\App\Services\EmailTemplateResolver::class);

        $customContent = $resolver->resolve('admin_order_shipped', [
            'shipment' => $this->shipment,
            'order'    => $this->shipment->order,
        ]);

        if ($customContent) {
            return new Content(
                htmlString: $customContent,
            );
        }

        return new Content(
            view: 'admin::emails.orders.shipped',
        );
    }
}
