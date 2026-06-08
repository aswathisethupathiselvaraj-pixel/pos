<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// INPUT
$order_id   = $_POST['order_id'] ?? '';
$payment_id = $_POST['payment_id'] ?? '';
$plan       = $_POST['plan'] ?? 'basic';

if(!$order_id || !$payment_id){
    echo json_encode([
        "status" => "error",
        "message" => "Missing order_id or payment_id"
    ]);
    exit;
}

// 🔥 PLAN LOGIC
$amount = ($plan == "premium") ? 1000 : 500;

// 🔥 SUBSCRIPTION DATES
$start = date("Y-m-d H:i:s");
$end   = date("Y-m-d H:i:s", strtotime("+30 days"));

// 🔥 STORE PAYMENT
mysqli_query($conn,"
INSERT INTO payments (user_id, order_id, payment_id, amount, status)
VALUES ('{$user['id']}', '$order_id', '$payment_id', '$amount', 'success')
");

// 🔥 ACTIVATE SUBSCRIPTION
mysqli_query($conn,"
INSERT INTO subscriptions (user_id, plan, amount, status, start_date, end_date)
VALUES ('{$user['id']}', '$plan', '$amount', 'active', '$start', '$end')
");

// 🔥 RESPONSE (FULL DATA)
echo json_encode([
    "status" => "success",
    "message" => "Payment successful and subscription activated",

    "data" => [
        "user" => [
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email']
        ],

        "payment" => [
            "order_id" => $order_id,
            "payment_id" => $payment_id,
            "amount" => $amount,
            "status" => "success"
        ],

        "subscription" => [
            "plan" => $plan,
            "status" => "active",
            "start_date" => $start,
            "end_date" => $end
        ]
    ]
]);