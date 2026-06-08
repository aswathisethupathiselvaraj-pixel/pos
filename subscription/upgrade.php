<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate(); // 🔥 IMPORTANT

// INPUT
$plan = $_POST['plan'] ?? '';

if(!$plan){
    echo json_encode(["error"=>"Plan is required"]);
    exit;
}

// VALIDATE PLAN
if(!in_array($plan, ['basic','premium'])){
    echo json_encode(["error"=>"Invalid plan"]);
    exit;
}

// SET AMOUNT
$amount = ($plan == "basic") ? 500 : 1000;

// OPTIONAL: expiry (30 days)
$start = date("Y-m-d H:i:s");
$end   = date("Y-m-d H:i:s", strtotime("+30 days"));

// INSERT
$result = mysqli_query($conn,"
INSERT INTO subscriptions 
(user_id,plan,amount,status,start_date,end_date)
VALUES 
('{$user['id']}','$plan','$amount','active','$start','$end')
");

if(!$result){
    echo json_encode([
        "error"=>"DB error",
        "details"=>mysqli_error($conn)
    ]);
    exit;
}

// RESPONSE
echo json_encode([
    "message"=>"Plan upgraded successfully",
    "user_id"=>$user['id'],
    "plan"=>$plan,
    "amount"=>$amount,
    "start_date"=>$start,
    "end_date"=>$end
]);