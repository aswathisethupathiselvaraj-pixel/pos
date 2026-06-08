<?php
require __DIR__ . '/../vendor/autoload.php';

use Razorpay\Api\Api;

function getRazorpayInstance() {

    $config = require __DIR__ . '/../config/razorpay_config.php';

    return new Api($config['key'], $config['secret']);
}

/**
 * Create Order
 */
function createOrder($amount) {
    $api = getRazorpayInstance();

    return $api->order->create([
        'receipt' => 'rcpt_' . time(),
        'amount' => $amount * 100, // rupees → paise
        'currency' => 'INR'
    ]);
}

/**
 * Verify Payment Signature
 */
function verifyPayment($data) {
    $api = getRazorpayInstance();

    try {
        $api->utility->verifyPaymentSignature($data);
        return true;
    } catch (Exception $e) {
        return false;
    }
}