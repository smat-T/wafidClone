<?php
require_once __DIR__ . '/../vendor/autoload.php';

// IMPORTANT: Replace with your Stripe secret key, preferably from an environment variable.
// For testing, you can get your keys from the Stripe dashboard.
$stripeSecretKey = 'sk_test_51SDnWrF4rAU3UMfso5juwPsTCFMKNrqZlv47x4HnIdRvlTpgQ6hkaZ7CkTK2j7O8akD8kiJzcFZxHblLzsu9vJkD00Ey2AAcJ0'; // <--- REPLACE THIS

\Stripe\Stripe::setApiKey($stripeSecretKey);

header('Content-Type: application/json');

try {
    // Create a PaymentIntent with the order amount and currency
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => 1000, // Amount in cents ($10.00)
        'currency' => 'usd',
        'automatic_payment_methods' => [
            'enabled' => true,
        ],
    ]);

    $output = [
        'clientSecret' => $paymentIntent->client_secret,
    ];

    echo json_encode($output);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
