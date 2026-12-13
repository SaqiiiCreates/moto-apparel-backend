<?php

namespace Webkul\Shop\Mail\Order;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Webkul\Sales\Contracts\OrderComment;
use Webkul\Shop\Mail\Mailable;

class CommentedNotification extends Mailable
{
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(public OrderComment $comment) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            to: [
                new Address($this->comment->order->customer_email, $this->comment->order->customer_full_name),
            ],
            subject: trans('shop::app.emails.orders.commented.subject'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $resolver = app(\App\Services\EmailTemplateResolver::class);

        $customContent = $resolver->resolve('customer_order_commented', [
            'comment' => $this->comment,
            'order'   => $this->comment->order,
        ]);

        if ($customContent) {
            return new Content(
                htmlString: $customContent,
            );
        }

        return new Content(
            view: 'shop::emails.orders.commented',
        );
    }
}
