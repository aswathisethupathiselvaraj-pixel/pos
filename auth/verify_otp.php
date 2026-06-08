<?php
header("Content-Type: application/json");
require '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
$otp   = $data['otp'] ?? '';

$res = mysqli_query($conn,"
SELECT * FROM temp_users WHERE email='$email' AND otp='$otp'
");

if(mysqli_num_rows($res)==0){
    echo json_encode(["error"=>"Invalid OTP"]);
    exit;
}

$user = mysqli_fetch_assoc($res);

// MOVE TO USERS
mysqli_query($conn,"
INSERT INTO users (name,email,password,role,is_verified)
VALUES ('{$user['name']}','{$user['email']}','{$user['password']}','{$user['role']}',1)
");

// DELETE TEMP
mysqli_query($conn,"DELETE FROM temp_users WHERE email='$email'");

echo json_encode([
    "status"=>"success",
    "message"=>"Verified successfully"
]);