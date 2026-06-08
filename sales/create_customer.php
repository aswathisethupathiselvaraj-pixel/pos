<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate(); // 🔥 REQUIRED

// INPUT (from body, not URL)
$name  = trim($_POST['name'] ?? '');
$phone = $_POST['phone'] ?? '';

if(!$name || !$phone){
    echo json_encode([
        "status"=>"error",
        "message"=>"Name and phone required"
    ]);
    exit;
}

// INSERT
$res = mysqli_query($conn,"
INSERT INTO customers (user_id, name, phone)
VALUES ('{$user['id']}', '$name', '$phone')
");

if(!$res){
    echo json_encode([
        "status"=>"error",
        "message"=>"DB error",
        "details"=>mysqli_error($conn)
    ]);
    exit;
}

$customer_id = mysqli_insert_id($conn);

// RESPONSE (SHOW DATA)
echo json_encode([
    "status"=>"success",
    "message"=>"Customer created successfully",
    "customer"=>[
        "id"=>$customer_id,
        "name"=>$name,
        "phone"=>$phone
    ]
]);