<?php

namespace Webkul\Shop\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Webkul\Core\Repositories\SubscribersListRepository;
use Webkul\Shop\Http\Controllers\Controller;

class NewsletterController extends Controller
{
    public function __construct(
        protected SubscribersListRepository $subscriptionRepository
    ) {}

    /**
     * Retrieve newsletter configuration.
     */
    public function settings(): JsonResponse
    {
        $prefix = 'customer.settings.newsletter.';

        return response()->json([
            'enabled'           => (bool) core()->getConfigData($prefix . 'subscription'),
            'eyebrow'           => core()->getConfigData($prefix . 'eyebrow'),
            'heading'           => core()->getConfigData($prefix . 'heading'),
            'description'       => core()->getConfigData($prefix . 'description'),
            'email_label'       => core()->getConfigData($prefix . 'email_label'),
            'email_placeholder' => core()->getConfigData($prefix . 'email_placeholder'),
            'button_text'       => core()->getConfigData($prefix . 'button_text'),
            'consent_text'      => core()->getConfigData($prefix . 'consent_text'),
        ]);
    }

    /**
     * Subscribe an email to the newsletter.
     */
    public function subscribe(Request $request): JsonResponse
    {
        if (! core()->getConfigData('customer.settings.newsletter.subscription')) {
            return response()->json([
                'success' => false,
                'message' => 'Newsletter subscription is currently disabled.',
            ], 403);
        }

        $validated = $request->validate([
            'email' => 'required|string|email|max:255',
        ]);

        $email = Str::lower(trim($validated['email']));

        $customer = auth()->guard('customer')->user();

        // Only associate the subscription with a customer
        // when the submitted email matches their account.
        if ($customer && Str::lower($customer->email) !== $email) {
            $customer = null;
        }

        $channelId = core()->getCurrentChannel()->id;

        try {
            $subscription = DB::transaction(function () use (
                $email,
                $customer,
                $channelId
            ) {
                $subscription = $this->subscriptionRepository
                    ->findOneByField('email', $email);

                // Do not create another active subscription.
                if ($subscription && $subscription->is_subscribed) {
                    return null;
                }

                Event::dispatch('customer.subscription.before');

                if ($subscription) {
                    // Reactivate an existing inactive subscription.
                    $subscription->update([
                        'is_subscribed' => 1,
                        'token'         => Str::random(64),
                    ]);
                } else {
                    // Create a new subscription.
                    $subscription = $this->subscriptionRepository->create([
                        'email'         => $email,
                        'channel_id'    => $channelId,
                        'is_subscribed' => 1,
                        'token'         => Str::random(64),
                        'customer_id'   => $customer?->id,
                    ]);
                }

                if (
                    $customer &&
                    (int) $subscription->customer_id === (int) $customer->id
                ) {
                    $customer->subscribed_to_news_letter = 1;
                    $customer->save();
                }

                return $subscription;
            });
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to subscribe. Please try again.',
            ], 500);
        }

        if (! $subscription) {
            return response()->json([
                'success' => false,
                'message' => trans('shop::app.subscription.already'),
            ], 409);
        }

        // Dispatch the existing Bagisto subscription event
        // after the subscription has been saved successfully.
        try {
            Event::dispatch(
                'customer.subscription.after',
                $subscription
            );
        } catch (\Exception $e) {
            report($e);
        }

        return response()->json([
            'success' => true,
            'message' => trans('shop::app.subscription.subscribe-success'),
        ]);
    }
}