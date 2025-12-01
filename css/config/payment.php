<?php
// Payment Gateway Configuration
$paymentMode = getenv('PAYMENT_MODE') ?: 'mock'; // mock | live

return [
    'mode' => $paymentMode,
    'paymob' => [
        'api_key' => 'YOUR_PAYMOB_API_KEY', // Replace with your actual API key
        'integration_id' => 'YOUR_INTEGRATION_ID', // Replace with your integration ID
        'iframe_id' => 'YOUR_IFRAME_ID', // Replace with your iframe ID
        'hmac_secret' => 'YOUR_HMAC_SECRET', // Replace with your HMAC secret
        'currency' => 'EGP',
        'api_url' => 'https://accept.paymob.com/api'
    ],
    'callback_url' => 'http://localhost:8000/payment_callback.php', // Update with your domain
    'success_url' => 'http://localhost:8000/payment_success.php',
    'failure_url' => 'http://localhost:8000/payment_failed.php'
];

