<?php


require_once('../../Admin/config/connect.php');

$id = $_GET['id'];

$sql = "DELETE FROM `orders` WHERE `id` = '$id'";

$query = mysqli_query($connect,$sql);

if($query) {
    header('location:../../orders.php');
    exit;
} else {
    header('location:../../orders.php');
    exit;
}