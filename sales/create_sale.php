<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate(); // 🔥 REQUIRED

// INPUT (FROM BODY)
$customer_id   = $_POST['customer_id'] ?? '';
$discount      = $_POST['discount'] ?? 0;
$payment_method= $_POST['payment_method'] ?? 'cash';
$items_json    = $_POST['items'] ?? '';

// VALIDATION
if(!$customer_id || !$items_json){
    echo json_encode([
        "status"=>"error",
        "message"=>"customer_id and items required"
    ]);
    exit;
}

// DECODE ITEMS
$items = json_decode($items_json, true);

if(!$items || !is_array($items)){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid items format"
    ]);
    exit;
}

$total = 0;
$sale_items = [];

// LOOP ITEMS
foreach($items as $item){

    $product_id = $item['product_id'];
    $qty        = $item['quantity'];

    // FETCH PRODUCT
    $res = mysqli_query($conn,"
    SELECT * FROM products WHERE id='$product_id'
    ");

    $product = mysqli_fetch_assoc($res);

    if(!$product){
        echo json_encode([
            "status"=>"error",
            "message"=>"Product not found: $product_id"
        ]);
        exit;
    }

    $price = $product['price'];
    $gst   = $product['gst_percentage'];

    $gst_amount = ($price * $gst) / 100;
    $final_price = $price + $gst_amount;

    $item_total = $final_price * $qty;

    $total += $item_total;

    $sale_items[] = [
        "product_id"=>$product_id,
        "name"=>$product['name'],
        "qty"=>$qty,
        "price"=>$price,
        "gst"=>$gst,
        "gst_amount"=>$gst_amount,
        "total"=>$item_total
    ];
}

// APPLY DISCOUNT
$final_total = $total - $discount;

// INSERT SALE
mysqli_query($conn,"
INSERT INTO sales (user_id, customer_id, total_amount, discount, final_amount, payment_method)
VALUES ('{$user['id']}', '$customer_id', '$total', '$discount', '$final_total', '$payment_method')
");

$sale_id = mysqli_insert_id($conn);

// 🔥 RESPONSE
echo json_encode([
    "status"=>"success",
    "message"=>"Sale created successfully",
    "sale"=>[
        "sale_id"=>$sale_id,
        "customer_id"=>$customer_id,
        "payment_method"=>$payment_method,
        "total"=>$total,
        "discount"=>$discount,
        "final_total"=>$final_total,
        "items"=>$sale_items
    ]
]);