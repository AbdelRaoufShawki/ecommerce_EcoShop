<?php


require_once('../../config/connect.php');

$id = $_GET['id'];
$sql = "DELETE FROM `vendor` WHERE `id` = '$id'";

$query = mysqli_query($connect,$sql);

if($query) {
    header('location:../../vendor.php');
    exit;
} else {
    header('location:../../vendor.php');
    exit;
}