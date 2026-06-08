<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// 🔥 ADMIN ONLY ACCESS
if($user['role'] !== 'admin'){
    echo json_encode([
        "status"=>"error",
        "message"=>"Admin access only"
    ]);
    exit;
}

// 🔥 TOTAL USERS WITH SUBSCRIPTION
$total_users = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(DISTINCT user_id) AS total FROM subscriptions
"))['total'] ?? 0;

// 🔥 BASIC COUNT
$basic = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM subscriptions WHERE plan='basic'
"))['total'] ?? 0;

// 🔥 PREMIUM COUNT
$premium = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM subscriptions WHERE plan='premium'
"))['total'] ?? 0;

// 🔥 ACTIVE
$active = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM subscriptions WHERE status='active'
"))['total'] ?? 0;

// 🔥 EXPIRED
$expired = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM subscriptions WHERE status='expired'
"))['total'] ?? 0;

// 🔥 RESPONSE
echo json_encode([
    "status"=>"success",
    "data"=>[
        "total_users"=>(int)$total_users,
        "basic_plan"=>(int)$basic,
        "premium_plan"=>(int)$premium,
        "active"=>(int)$active,
        "expired"=>(int)$expired
    ]
]);