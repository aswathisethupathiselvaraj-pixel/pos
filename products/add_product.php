<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// 🔥 INPUT
$name  = trim($_POST['name'] ?? '');
$price = $_POST['price'] ?? '';
$gst   = $_POST['gst'] ?? '';

// 🔥 VALIDATION
if(!$name || !$price || !$gst){
    echo json_encode([
        "status"=>"error",
        "message"=>"All fields required"
    ]);
    exit;
}

// 🔥 IMAGE UPLOAD
$image_name = '';
if(isset($_FILES['image']) && $_FILES['image']['name']){
    $image_name = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
}

// 🔥 GST CALCULATION
$gst_amount  = ($price * $gst) / 100;
$total_price = $price + $gst_amount;

// 🔥 INSERT PRODUCT
$res = mysqli_query($conn,"
INSERT INTO products (user_id, name, price, gst_percentage, image)
VALUES ('{$user['id']}', '$name', '$price', '$gst', '$image_name')
");

if(!$res){
    echo json_encode([
        "status"=>"error",
        "message"=>"Database error",
        "details"=>mysqli_error($conn)
    ]);
    exit;
}

// 🔥 GET INSERTED ID
$product_id = mysqli_insert_id($conn);

// 🔥 GENERATE BARCODE
$barcode_text = "PROD" . (int)$product_id;

// 🔥 UPDATE BARCODE IN DB (SAFE)
$stmt = mysqli_prepare($conn,"
    UPDATE products 
    SET barcode = ? 
    WHERE id = ?
");

mysqli_stmt_bind_param($stmt, "si", $barcode_text, $product_id);
mysqli_stmt_execute($stmt);

// 🔥 FINAL RESPONSE
echo json_encode([
    "status"=>"success",
    "message"=>"Product added successfully",
    "product"=>[
        "id"=>$product_id,
        "name"=>$name,
        "base_price"=>(float)$price,
        "gst_percentage"=>(float)$gst,
        "gst_amount"=>$gst_amount,
        "total_price"=>$total_price,
        "barcode"=>$barcode_text,
        "image"=>$image_name
    ]
]);