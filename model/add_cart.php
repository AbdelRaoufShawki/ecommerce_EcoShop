<?php

require_once('../Admin/config/connect.php');

$id = $_GET['id'];

$product = mysqli_fetch_assoc(
    mysqli_query($connect,"SELECT * FROM products WHERE id = '$id'")
);

if(!$product){

    header("Location: ../index.php");
    exit();

}

$cart = [];

if(isset($_COOKIE['cart'])){

    $cart = json_decode($_COOKIE['cart'], true);

}

$found = false;

foreach($cart as &$item){

    if($item['id'] == $id){

        $item['qty'] += 1;

        $found = true;

        break;

    }

}

if(!$found){

    $cart[] = [

        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'vendor_id' => $product['vendor_id'],
        'qty' => 1

    ];

}

setcookie(
    'cart',
    json_encode($cart),
    time() + (86400 * 7),
    '/'
);

header("Location: ../cart.php");
exit();