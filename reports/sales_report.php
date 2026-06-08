<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

// 🔥 ADMIN ONLY ACCESS
if($user['role'] !== 'admin'){
    echo json_encode([
        "status"=>"error",
        "message"=>"Admin access only"
    ]);
    exit;
}

// 🔥 TOTAL SALES
$res = mysqli_query($conn,"
SELECT SUM(final_amount) AS total 
FROM sales
");

if(!$res){
    echo json_encode([
        "status"=>"error",
        "message"=>"Database error",
        "details"=>mysqli_error($conn)
    ]);
    exit;
}

$data = mysqli_fetch_assoc($res);

echo json_encode([
    "status"=>"success",
    "total_sales"=>(float)($data['total'] ?? 0)
]);