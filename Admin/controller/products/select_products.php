<?php

require_once('config/connect.php');

// $sql = "SELECT * FROM `products`";
$sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
    FROM products
    INNER JOIN vendor ON products.vendor_id = vendor.id 
    INNER JOIN categories ON products.category_id = categories.id ";

$select_products = mysqli_query($connect,$sql);