<?php

use App\Models\Book;
use Illuminate\Support\Facades\Http;

it('redirects to PayPal checkout when a book payment is created', function () {
    Http::fake([
        'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response([
            'access_token' => 'test-token',
            'token_type' => 'Bearer',
        ], 200),
        'https://api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
            'id' => 'PAY-123',
            'links' => [
                ['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=PAY-123'],
            ],
        ], 201),
    ]);

    config()->set('services.paypal.client_id', 'test-client-id');
    config()->set('services.paypal.client_secret', 'test-client-secret');
    config()->set('services.paypal.mode', 'sandbox');

    $book = Book::create([
        'title' => 'The Book',
        'author' => 'Test Author',
        'description' => 'Sample description',
        'price' => 24.99,
        'category' => 'Fiction',
    ]);

    $response = $this->post(route('payment.checkout', $book));

    $response->assertRedirect('https://www.sandbox.paypal.com/checkoutnow?token=PAY-123');
});
