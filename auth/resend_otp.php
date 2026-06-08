<?php
header("Content-Type: application/json");
require '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';

$otp = rand(100000,999999);

mysqli_query($conn,"
UPDATE temp_users SET otp='$otp' WHERE email='$email'
");

echo json_encode([
    "status"=>"success",
    "message"=>"OTP resent",
    "otp"=>$otp
]);