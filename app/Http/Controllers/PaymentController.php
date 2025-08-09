<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaymentController extends Controller
{
    /**
     * Redirects the user to PayPal for checkout.
     */
    
    public function paypal(Request $request)
    {
        
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $token = $provider->getAccessToken();
        $provider->setAccessToken($token);

        $order = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('success'),
                "cancel_url" => route('cancel'),
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => config('paypal.currency'),
                        "value" => "10.00" // Replace with your actual total amount
                    ]
                ]
            ]
        ]);

        
        // Redirect to PayPal for payment approval
        foreach ($order['links'] as $link) {
            if ($link['rel'] === 'approve') {
                return redirect()->away($link['href']);
            }
        }

        return redirect()->route('home')->with('error', 'Something went wrong.');
    }

    /**
     * Handles successful PayPal payment.
     */
    public function success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            // Payment was successful. You can update your order status,
            // store transaction details, and redirect to a success page.
            return "<h1>Payment Successfull </h1>";
        }

        // Payment failed. You can handle this case by showing an error message.
        return "<h1>Something Went wrong</h1>";
    }

    /**
     * Handles canceled PayPal payment.
     */
    public function cancel()
    {
        // Payment was canceled by the user.
         return "<h1>You Cancel The transaction</h1>";
    }
}
