<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

$res = mysqli_query($conn,"
SELECT * FROM customers WHERE user_id='{$user['id']}'
ORDER BY id DESC
");

$data = [];

while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}

echo json_encode($data);