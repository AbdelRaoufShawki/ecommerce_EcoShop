<?php

require_once('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim(htmlentities(htmlspecialchars($_POST['user_id'])));
    $vendor_name = trim(htmlentities(htmlspecialchars($_POST['vendor_id'])));
    $product_name = trim(htmlentities(htmlspecialchars($_POST['product_id'])));
    $total_price = trim(htmlentities(htmlspecialchars($_POST['total_price'])));
    $status = trim(htmlentities(htmlspecialchars($_POST['status'])));
    $id = $_POST['id'];

    if(!empty($username) && !empty($total_price) && !empty($status) && !empty($vendor_name) && !empty($product_name)) {

        $sql = "UPDATE `orders` SET `user_id` = '$username', `total_price` = '$total_price', `status` = '$status',
                `vendor_id` = '$vendor_name', `product_id` = '$product_name'  WHERE `id` = '$id' ";
        $query = mysqli_query($connect,$sql);

        if($query) {
            header('location:../../orders.php');
            exit;
        }
    } else {
        header('location:../../edit_orders.php');
        exit;
    }
}