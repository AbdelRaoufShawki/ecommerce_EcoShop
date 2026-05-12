<?php

// session_start();

require_once('Admin/config/connect.php');

$sql = "SELECT orders.*, users.name as username, vendor.name as vendor_name, products.name as product_name
    FROM orders
    INNER JOIN users ON orders.user_id = users.id 
    INNER JOIN vendor ON orders.vendor_id = vendor.id 
    INNER JOIN products ON orders.product_id = products.id 
    WHERE users.id = '$_SESSION[id]'";

$select_orders = mysqli_query($connect,$sql);


