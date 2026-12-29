<?php

$dsn = "mysql:host=localhost;dbname=gestion_formation";
$user = "root";
$password = "";

try {
    $conn = new PDO($dsn,$user,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    echo "success";
} catch (Exception $e) {
    $e->getMessage();
}