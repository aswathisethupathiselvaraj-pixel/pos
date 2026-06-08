<?php
header("Content-Type: application/json");

require '../middleware/auth.php';

$user = authenticate();

$res = mysqli_query($conn,"
SELECT s.*, c.name as customer_name
FROM sales s
LEFT JOIN customers c ON s.customer_id = c.id
WHERE s.user_id='{$user['id']}'
ORDER BY s.id DESC
");

$data = [];

while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}

echo json_encode($data);