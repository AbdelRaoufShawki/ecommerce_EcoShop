<?php

require_once('../../config/connect.php');

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE `id` = '$id'";

$query = mysqli_query($connect, $sql);


if ($query) {

    header('location:../../users.php');
    exit;
} else {

    header('location:../../users.php');
    exit;
}
