<?php
$conn = mysqli_connect("localhost","root","","pos_db");
if(!$conn){
    echo json_encode(["error"=>"DB connection failed"]);
    exit;
}
?>