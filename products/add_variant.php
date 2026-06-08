<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// INPUT
$product_id   = $_POST['product_id'] ?? '';
$variant_name = trim($_POST['variant_name'] ?? '');
$price        = $_POST['price'] ?? '';

if(!$product_id || !$variant_name || !$price){
    echo json_encode([
        "status"=>"error",
        "message"=>"All fields required"
    ]);
    exit;
}

// 🔥 CHECK PRODUCT EXISTS (OPTIONAL BUT GOOD)
$check = mysqli_query($conn,"
SELECT * FROM products 
WHERE id='$product_id' AND user_id='{$user['id']}'
");

if(mysqli_num_rows($check) == 0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Product not found or unauthorized"
    ]);
    exit;
}

// INSERT VARIANT
$res = mysqli_query($conn,"
INSERT INTO product_variants (product_id, variant_name, price)
VALUES ('$product_id', '$variant_name', '$price')
");

if(!$res){
    echo json_encode([
        "status"=>"error",
        "message"=>"DB error",
        "details"=>mysqli_error($conn)
    ]);
    exit;
}

$variant_id = mysqli_insert_id($conn);

// 🔥 FINAL RESPONSE (WITH DATA)
echo json_encode([
    "status"=>"success",
    "message"=>"Variant added successfully",
    "variant"=>[
        "id"=>$variant_id,
        "product_id"=>(int)$product_id,
        "variant_name"=>$variant_name,
        "price"=>(float)$price
    ]
]);