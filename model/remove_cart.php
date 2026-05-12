<?php

// var_dump($_GET);
// exit;

session_start();

$key = $_GET['key'];

// حذف المنتج
unset($_SESSION['cart'][$key]);

// ترتيب الarray من جديد
$_SESSION['cart'] = array_values($_SESSION['cart']);

header("Location:../cart.php");
exit();

?>