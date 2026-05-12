<?php

session_start();

require_once('../Admin/config/connect.php');

$id = $_SESSION['id'];

$sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
    FROM products
    INNER JOIN vendor ON products.vendor_id = vendor.id 
    INNER JOIN categories ON products.category_id = categories.id
    WHERE vendor.id = '$id'";

$query = mysqli_query($connect,$sql);

