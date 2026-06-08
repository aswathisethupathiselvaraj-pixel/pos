<?php
header("Content-Type: application/json");

// 🔥 DEBUG (REMOVE IN PRODUCTION)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../config/db.php';

// 🔹 GET INPUT (JSON + FORM-DATA SAFE)
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    $data = $_POST;
}

// 🔹 INPUT VALUES
$name     = trim($data['name'] ?? '');
$email    = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

// 🔹 VALIDATION
if (!$name || !$email || !$password) {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required",
        "received" => $data
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email format"
    ]);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode([
        "status" => "error",
        "message" => "Password must be at least 8 characters"
    ]);
    exit;
}

if (!preg_match('/[A-Z]/', $password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Password must contain uppercase letter"
    ]);
    exit;
}

if (!preg_match('/[0-9]/', $password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Password must contain number"
    ]);
    exit;
}

// 🔹 CHECK DUPLICATE EMAIL
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (!$check) {
    echo json_encode([
        "status" => "error",
        "message" => "DB error (check query)",
        "details" => mysqli_error($conn)
    ]);
    exit;
}

if (mysqli_num_rows($check) > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email already exists"
    ]);
    exit;
}

// 🔹 HASH PASSWORD
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 🔹 INSERT USER (FORCE ADMIN + VERIFIED)
$insert = mysqli_query($conn, "
    INSERT INTO users (name, email, password, role, is_verified)
    VALUES ('$name', '$email', '$hashed_password', 'admin', 1)
");

if (!$insert) {
    echo json_encode([
        "status" => "error",
        "message" => "Insert failed",
        "details" => mysqli_error($conn)
    ]);
    exit;
}

// 🔹 SUCCESS RESPONSE
echo json_encode([
    "status" => "success",
    "message" => "User registered successfully",
    "data" => [
        "name" => $name,
        "email" => $email,
        "role" => "admin",
        "is_verified" => 1
    ]
]);