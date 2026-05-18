<?php

$cart = json_decode($_COOKIE['cart'], true);

$key = $_GET['key'];

unset($cart[$key]);

$cart = array_values($cart);

setcookie(
    'cart',
    json_encode($cart),
    time() + 86400,
    '/'
);

header("Location: ../cart.php");
exit();