<?php
header("Content-Type: application/json");

require '../config/db.php';

// 🔥 SUPPORT JSON + FORM-DATA
$data = json_decode(file_get_contents("php://input"), true);

// INPUT
$email = strtolower(trim($data['email'] ?? $_POST['email'] ?? ''));
$password = $data['password'] ?? $_POST['password'] ?? '';

// 🔥 VALIDATION
if(!$email || !$password){
    echo json_encode([
        "status"=>"error",
        "message"=>"Email and password required"
    ]);
    exit;
}

// 🔥 FETCH USER
$res = mysqli_query($conn,"
SELECT * FROM users WHERE email='$email'
");

if(mysqli_num_rows($res)==0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid credentials"
    ]);
    exit;
}

$user = mysqli_fetch_assoc($res);

// 🔥 PASSWORD CHECK
if(!password_verify($password, $user['password'])){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid credentials"
    ]);
    exit;
}

// 🔥 CHECK VERIFIED
if($user['is_verified'] == 0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Please verify OTP first"
    ]);
    exit;
}

// 🔥 STRONG TOKEN
$token = bin2hex(random_bytes(32));

// 🔥 CLEAN RESPONSE (ONLY REQUIRED DATA)
echo json_encode([
    "status"=>"success",
    "message"=>"Login successful",
    "token"=>$token,
    "user"=>[
        "id"=>$user['id'],
        "name"=>$user['name'],
        "email"=>$user['email'],
        "role"=>$user['role']
    ]
]);