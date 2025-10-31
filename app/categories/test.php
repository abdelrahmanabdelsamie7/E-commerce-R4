<?php
include_once "../../connection/config.php";
header('Content-Type: application/json; charset=utf-8');

$result = mysqli_query($connection, "SELECT * FROM categories");
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
$response = ['status' => 'success', 'data' => $data];

echo json_encode($response);




// Railway =>  