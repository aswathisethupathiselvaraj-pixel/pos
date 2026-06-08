<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// FETCH PRODUCTS (only current user)
$res = mysqli_query($conn,"
SELECT * FROM products 
WHERE user_id='{$user['id']}'
ORDER BY id DESC
");

if(!$res){
    echo json_encode([
        "status"=>"error",
        "message"=>"DB error",
        "details"=>mysqli_error($conn)
    ]);
    exit;
}

$products = [];

while($row = mysqli_fetch_assoc($res)){

    // 🔥 GST CALCULATION
    $gst_amount  = ($row['price'] * $row['gst_percentage']) / 100;
    $total_price = $row['price'] + $gst_amount;

    $products[] = [
        "id" => $row['id'],
        "name" => $row['name'],
        "base_price" => (float)$row['price'],
        "gst_percentage" => (float)$row['gst_percentage'],
        "gst_amount" => $gst_amount,
        "total_price" => $total_price,
        "image" => $row['image']
    ];
}

// 🔥 FINAL RESPONSE
echo json_encode([
    "status"=>"success",
    "message"=>"Products fetched successfully",
    "count"=>count($products),
    "products"=>$products
]);