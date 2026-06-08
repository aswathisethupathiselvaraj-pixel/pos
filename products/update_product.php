<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// INPUT
$id    = $_POST['id'] ?? '';
$name  = trim($_POST['name'] ?? '');
$price = $_POST['price'] ?? '';
$gst   = $_POST['gst'] ?? '';

if(!$id || !$name || !$price || !$gst){
    echo json_encode(["error"=>"All fields required"]);
    exit;
}

// 🔥 CHECK ONLY PRODUCT EXISTS (NOT OWNER)
$check = mysqli_query($conn,"
SELECT * FROM products WHERE id='$id'
");

if(mysqli_num_rows($check) == 0){
    echo json_encode(["error"=>"Product not found"]);
    exit;
}

// UPDATE
mysqli_query($conn,"
UPDATE products 
SET name='$name', price='$price', gst_percentage='$gst'
WHERE id='$id'
");

// GST
$gst_amount  = ($price * $gst) / 100;
$total_price = $price + $gst_amount;

// RESPONSE
echo json_encode([
    "product"=>[
        "id"=>$id,
        "name"=>$name,
        "price"=>$price,
        "gst"=>$gst,
        "gst_amount"=>$gst_amount,
        "total_price"=>$total_price
    ]
]);