<?php
header("Content-Type: application/json");

require '../middleware/auth.php';
require '../vendor/autoload.php';

use Razorpay\Api\Api;

$user = authenticate();

// 🔥 CONFIG
$api = new Api("rzp_test_SbKzdlDnXo0opu", "uQ86S1Wc6kN52if66S5qooKt");

// INPUT (optional plan)
$plan = $_POST['plan'] ?? 'basic';

// SET AMOUNT
$amount = ($plan == "premium") ? 1000 : 500;
$amount_paise = $amount * 100;

// CREATE ORDER
$order = $api->order->create([
    'receipt' => 'rcpt_' . time(),
    'amount' => $amount_paise,
    'currency' => 'INR'
]);

// 🔥 FINAL RESPONSE
echo json_encode([
    "status" => "success",
    "message" => "Order created successfully",

    "data" => [
        "user" => [
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email']
        ],

        "subscription_plan" => $plan,

        "payment" => [
            "order_id" => $order['id'],
            "amount_rupees" => $amount,
            "amount_paise" => $amount_paise,
            "currency" => "INR",
            "status" => "created"
        ]
    ]
]);