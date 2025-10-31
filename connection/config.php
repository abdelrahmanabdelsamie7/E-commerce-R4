<?php

$host = 'localhost';
$username = "root";
$password = "";
$db_name = "e-commerce";


try {
    $connection = mysqli_connect($host, $username, $password, $db_name);
} catch (Exception $e) {
    echo $e->getMessage();
}