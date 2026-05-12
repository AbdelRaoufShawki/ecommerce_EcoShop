<?php

require_once('../../config/connect.php');

$id = $_GET['id'];

$sql = "DELETE  FROM `categories` WHERE `id` = '$id'";

$query = mysqli_query($connect, $sql);


if($query) {

header('location:../../categories.php');
exit;

} else {

header('location:../../categories.php');
exit;
}