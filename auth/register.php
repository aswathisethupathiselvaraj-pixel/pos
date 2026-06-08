<?php
header("Content-Type: application/json");

require '../config/db.php';
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

// 🔥 READ JSON
$data = json_decode(file_get_contents("php://input"), true);

$name     = trim($data['name'] ?? '');
$email    = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

// 🔥 BASIC VALIDATION
if(!$email){
    echo json_encode(["error"=>"Email required"]);
    exit;
}

// 🔥 CHECK TEMP USERS (RESEND OTP)
$checkTemp = mysqli_query($conn,"SELECT * FROM temp_users WHERE email='$email'");

if(mysqli_num_rows($checkTemp) > 0){

    $otp = rand(100000,999999);

    mysqli_query($conn,"
    UPDATE temp_users SET otp='$otp' WHERE email='$email'
    ");

    sendOTP($email, $otp);

    echo json_encode([
        "status"=>"success",
        "message"=>"OTP resent successfully",
        "data"=>[
            "email"=>$email,
            "otp"=>$otp,   // ⚠️ REMOVE IN FINAL
            "plans"=>[
                ["name"=>"Basic","price"=>500],
                ["name"=>"Premium","price"=>1000]
            ]
        ]
    ]);
    exit;
}

// 🔥 CHECK USERS (ALREADY REGISTERED → SEND OTP LOGIN)
$checkUser = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($checkUser) > 0){

    $otp = rand(100000,999999);

    // Store login OTP in temp table
    mysqli_query($conn,"
    INSERT INTO temp_users (name,email,password,role,otp)
    VALUES ('','','','user','$otp')
    ");

    sendOTP($email, $otp);

    echo json_encode([
        "status"=>"success",
        "message"=>"OTP sent for login",
        "data"=>[
            "email"=>$email,
            "otp"=>$otp,   // ⚠️ REMOVE IN FINAL
            "plans"=>[
                ["name"=>"Basic","price"=>500],
                ["name"=>"Premium","price"=>1000]
            ]
        ]
    ]);
    exit;
}

// 🔥 NEW USER
if(!$name || !$password){
    echo json_encode(["error"=>"Name and password required"]);
    exit;
}

// ADMIN LOGIC
$checkAdmin = mysqli_query($conn,"SELECT id FROM users WHERE role='admin'");
$role = (mysqli_num_rows($checkAdmin)==0) ? 'admin' : 'user';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$otp = rand(100000,999999);

// INSERT INTO TEMP USERS
mysqli_query($conn,"
INSERT INTO temp_users (name,email,password,role,otp)
VALUES ('$name','$email','$hashed_password','$role','$otp')
");

sendOTP($email, $otp);

// 🔥 FINAL RESPONSE WITH PLANS
echo json_encode([
    "status"=>"success",
    "message"=>"OTP sent successfully",
    "data"=>[
        "name"=>$name,
        "email"=>$email,
        "role"=>$role,
        "otp"=>$otp,   // ⚠️ REMOVE IN FINAL
        "plans"=>[
            ["name"=>"Basic","price"=>500],
            ["name"=>"Premium","price"=>1000]
        ]
    ]
]);

// 🔥 MAIL FUNCTION
function sendOTP($email,$otp){
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'aswathi8683@mountzion.ac.in';      // 🔥 CHANGE
    $mail->Password = 'ymbgkmsizfnwmvyl';        // 🔥 CHANGE
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('aswathi8683@mountzion.ac.in', 'POS System');
    $mail->addAddress($email);

    $mail->Subject = "OTP Verification";
    $mail->Body = "Your OTP is: $otp";

    $mail->send();
}