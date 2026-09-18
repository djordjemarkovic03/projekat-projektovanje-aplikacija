<?php

$host = "localhost";
$dbname = "product_review_system";
$username = "root";
$password = "";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname
);

if($conn->connect_error)
{
    die("Greška pri povezivanju: " . $conn->connect_error);
}

$conn->set_charset("utf8");