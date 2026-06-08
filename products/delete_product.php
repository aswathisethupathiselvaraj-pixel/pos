<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();
requireSubscription($user);

$id = $_POST['id'];

$check = mysqli_query($conn,"
SELECT * FROM products WHERE id='$id' AND user_id='{$user['id']}'
");

if(mysqli_num_rows($check) == 0){
    echo json_encode(["error"=>"Unauthorized"]);
    exit;
}

mysqli_query($conn,"DELETE FROM products WHERE id='$id'");

echo json_encode(["message"=>"Product deleted"]);