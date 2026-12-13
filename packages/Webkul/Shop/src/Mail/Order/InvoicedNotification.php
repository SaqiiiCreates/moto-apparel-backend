<?php

namespace Webkul\Shop\Mail\Order;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Sales\Contracts\Invoice;
use Webkul\Shop\Mail\Mailable;

class InvoicedNotification extends Mailable
{
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(public Invoice $invoice) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address(
                    $this->invoice->order->customer_email,
                    $this->invoice->order->customer_full_name
                ),
            ],
            subject: trans('shop::app.emails.orders.invoiced.subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $resolver = app(\App\Services\EmailTemplateResolver::class);

        $customContent = $resolver->resolve('customer_order_invoiced', [
            'invoice' => $this->invoice,
            'order'   => $this->invoice->order,
        ]);

        if ($customContent) {
            return new Content(
                htmlString: $customContent,
            );
        }

        return new Content(
            view: 'shop::emails.orders.invoiced',
        );
    }
}
