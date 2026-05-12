<?php

session_start();
require_once('../../Admin/config/connect.php');

$vendor = $_POST['vendor_id'];
$user_id = $_SESSION['id'];
// $payment_method = $_POST['payment_method'];

$total = 0;

if(isset($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $id){

        $product = mysqli_fetch_assoc(
            mysqli_query($connect,"SELECT * FROM products WHERE id='$id'")
        );

        $total += $product['price'];

        mysqli_query($connect, "
            INSERT INTO orders (user_id, product_id ,total_price,vendor_id)
            VALUES ('$user_id', '$id', '$total','$vendor')
        ");
    }

    unset($_SESSION['cart']);

    header("Location: ../../orders.php");
    exit();

} else {

    header("Location: ../../cart.php");
    exit();

}

?>