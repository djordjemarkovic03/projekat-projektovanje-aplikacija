<?php

require_once "classes/Product.php";

$product = new Product();

$data = [
    'name' => 'iPhone 15',
    'description' => 'Apple telefon',
    'category' => 'Telefoni',
    'image' => 'iphone.jpg'
];

if($product->create($data)){
    echo "Proizvod dodat!";
}else{
    echo "Greška!";
}