<?php

namespace App\Http\Controllers;

use App\Services\FirebaseBookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function page(string $book, FirebaseBookService $books): View
    {
        $book = $books->findOrFail($book);
        return view('payment.index', compact('book'));
    }

    public function cardForm(string $book, FirebaseBookService $books): View
    {
        $book = $books->findOrFail($book);
        return view('payment.card', compact('book'));
    }

    public function card(string $book, FirebaseBookService $books): RedirectResponse
    {
        $book = $books->findOrFail($book);
        return redirect()->route('payment.success', ['book' => $book])->with('success', 'Mastercard payment initiated successfully.');
    }

    public function checkout(string $book, FirebaseBookService $books): RedirectResponse
    {
        $book = $books->findOrFail($book);
        $clientId = config('services.paypal.client_id');
        $clientSecret = config('services.paypal.client_secret');

        if (blank($clientId) || blank($clientSecret)) {
            return back()->with('error', 'PayPal is not configured yet. Add PAYPAL_CLIENT_ID and PAYPAL_CLIENT_SECRET to your .env file.');
        }

        $tokenResponse = Http::asForm()
            ->withHeaders(['Accept' => 'application/json'])
            ->withBasicAuth($clientId, $clientSecret)
            ->post($this->baseUrl().'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if ($tokenResponse->failed()) {
            return back()->with('error', 'Unable to connect to PayPal. Please try again later.');
        }

        $accessToken = $tokenResponse->json('access_token');

        $orderResponse = Http::withToken($accessToken)
            ->acceptJson()
            ->post($this->baseUrl().'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => 'book-'.$book->id,
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => number_format((float) $book->price, 2, '.', ''),
                    ],
                    'description' => $book->title,
                ]],
                'application_context' => [
                    'brand_name' => 'Books101',
                    'landing_page' => 'LOGIN',
                    'user_action' => 'PAY_NOW',
                    'return_url' => route('payment.success', ['book' => $book]),
                    'cancel_url' => route('payment.cancel', ['book' => $book]),
                ],
            ]);

        if ($orderResponse->failed()) {
            return back()->with('error', 'PayPal checkout failed while creating your order.');
        }

        $approveLink = collect($orderResponse->json('links', []))
            ->firstWhere('rel', 'approve')['href'] ?? null;

        if (! $approveLink) {
            return back()->with('error', 'PayPal did not return an approval link for this order.');
        }

        return redirect()->away($approveLink);
    }

    public function success(string $book, FirebaseBookService $books): View
    {
        $book = $books->findOrFail($book);
        return view('payment.success', compact('book'));
    }

    public function cancel(string $book, FirebaseBookService $books): View
    {
        $book = $books->findOrFail($book);
        return view('payment.cancel', compact('book'));
    }

    protected function baseUrl(): string
    {
        return config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }
}
