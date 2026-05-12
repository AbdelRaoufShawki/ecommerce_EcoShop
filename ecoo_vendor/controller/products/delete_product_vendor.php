<?php

require_once('../../../Admin/config/connect.php');

$id = $_GET['id'];

$sql = "DELETE FROM `products` WHERE `id` = '$id'";

$query = mysqli_query($connect,$sql);

if($query) {
    header('location:../../my-products.php');
    exit;
} else {
    header('location:../../my-products.php');
    exit;
}