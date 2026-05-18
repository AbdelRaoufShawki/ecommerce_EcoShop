<?php

require_once('../../Admin/config/connect.php');

session_start();
$user_id = $_SESSION['id'];

$total = 0;

/* cart من الكوكيز */
if(!isset($_COOKIE['cart'])){

    header("Location: ../../cart.php");
    exit();

}

$cart = json_decode($_COOKIE['cart'], true);

if(empty($cart)){

    header("Location: ../../cart.php");
    exit();

}

/* loop products */
foreach($cart as $item){

    $product_id = $item['id'];

    $product = mysqli_fetch_assoc(
        mysqli_query($connect,"SELECT * FROM products WHERE id='$product_id'")
    );

    $total += $product['price'];

    mysqli_query($connect, "
        INSERT INTO orders (user_id, product_id, total_price, vendor_id)
        VALUES ('$user_id', '$product_id', '$total', '{$product['vendor_id']}')
    ");

}

/* clear cookie */
setcookie('cart', '', time() - 3600, '/');

header("Location: ../../orders.php");
exit();

?>