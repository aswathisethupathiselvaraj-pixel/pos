<?php
require '../config/db.php';

function authenticate(){

    $headers = getallheaders();

    if(!isset($headers['Authorization'])){
        echo json_encode(["error"=>"Token missing"]);
        exit;
    }

    $token = str_replace("Bearer ", "", $headers['Authorization']);

    // 🔥 SIMPLE LOGIC (DEMO PURPOSE)
    // You can attach user_id inside token if needed

    if(!$token){
        echo json_encode(["error"=>"Invalid token"]);
        exit;
    }

    // 👉 TEMP: get first user (or improve later)
    global $conn;
    $res = mysqli_query($conn,"SELECT * FROM users LIMIT 1");

    return mysqli_fetch_assoc($res);
}