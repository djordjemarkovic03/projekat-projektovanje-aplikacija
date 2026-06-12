<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

require_once "classes/Product.php";

$product = new Product();

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $product->delete($id);
}

header("Location: products.php");
exit();