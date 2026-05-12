<?php

require_once('Admin/config/connect.php');

$cat_id = $_GET['id'] ?? 'all';

$sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
    FROM products
    INNER JOIN vendor ON products.vendor_id = vendor.id 
    INNER JOIN categories ON products.category_id = categories.id ";

    if ($cat_id != 'all') {
    $cat_id = (int)$cat_id;
    $sql .= " WHERE category_id = $cat_id";
}


$select_products = mysqli_query($connect,$sql);


// $sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
//     FROM products
//     INNER JOIN vendor ON products.vendor_id = vendor.id 
//     INNER JOIN categories ON products.category_id = categories.id 
//     WHERE LIMIT ";

// $select_products = mysqli_query($connect,$sql);

