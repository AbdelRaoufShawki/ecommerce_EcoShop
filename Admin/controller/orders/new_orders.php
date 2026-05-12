<?php

require_once('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim(htmlentities(htmlspecialchars($_POST['user_id'])));
    $vendor_name = trim(htmlentities(htmlspecialchars($_POST['vendor_id'])));
    $product_name = trim(htmlentities(htmlspecialchars($_POST['product_id'])));
    $total_price = trim(htmlentities(htmlspecialchars($_POST['total_price'])));
    $status = trim(htmlentities(htmlspecialchars($_POST['status'])));

    if(!empty($username) && !empty($total_price) && !empty($status)) {
        $sql = "INSERT INTO `orders` (`user_id`,`total_price`,`status`,`vendor_id`,`product_id`) 
                 VALUES ('$username','$total_price','$status','$vendor_name','$product_name')";
        $query = mysqli_query($connect,$sql);

        if($query) {
            header('location:../../orders.php');
            exit;
        }
    } else {
        header('location:../../add_orders.php');
        exit;
    }
}