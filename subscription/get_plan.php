<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// fetch latest subscription
$res = mysqli_query($conn, "
SELECT * FROM subscriptions 
WHERE user_id='{$user['id']}'
ORDER BY id DESC 
LIMIT 1
");

if(!$res){
    echo json_encode([
        "status" => "error",
        "message" => "Database error",
        "details" => mysqli_error($conn)
    ]);
    exit;
}

$sub = mysqli_fetch_assoc($res);


// 🔥 IF NO SUBSCRIPTION → DEFAULT FREE PLAN
if(!$sub){
    echo json_encode([
        "status" => "success",
        "message" => "No active subscription",
        "data" => [
            "user" => [
                "id" => $user['id'],
                "name" => $user['name'],
                "email" => $user['email']
            ],
            "subscription" => [
                "plan" => "free",
                "amount" => 0,
                "status" => "inactive",
                "start_date" => null,
                "end_date" => null
            ]
        ]
    ]);
    exit;
}


// 🔥 FORMAT RESPONSE
echo json_encode([
    "status" => "success",
    "message" => "Subscription details fetched",
    "data" => [
        "user" => [
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email']
        ],
        "subscription" => [
            "plan" => $sub['plan'],
            "amount" => $sub['amount'],
            "status" => $sub['status'],
            "start_date" => $sub['start_date'],
            "end_date" => $sub['end_date']
        ]
    ]
]);