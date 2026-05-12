<?php

require_once('../../config/connect.php');

$id = $_GET['id'];

$sql = "DELETE FROM products WHERE id = '$id'";

$query = mysqli_query($connect, $sql);

if($query) {
    header('location:../../products.php');
    exit;
} else {
    header('location:../../products.php');
    exit;
}