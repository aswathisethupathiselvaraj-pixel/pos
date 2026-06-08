<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

$product_id = $_GET['product_id'];

$res = mysqli_query($conn,"
SELECT pv.* FROM product_variants pv
JOIN products p ON pv.product_id = p.id
WHERE pv.product_id='$product_id'
AND p.user_id='{$user['id']}'
");

$data = [];

while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}

echo json_encode($data);