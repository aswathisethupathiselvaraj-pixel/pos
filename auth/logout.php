<?php
header("Content-Type: application/json");
require '../middleware/auth.php';

mysqli_query($conn,"UPDATE users SET token=NULL WHERE id='{$user['id']}'");

echo json_encode(["message"=>"Logged out"]);