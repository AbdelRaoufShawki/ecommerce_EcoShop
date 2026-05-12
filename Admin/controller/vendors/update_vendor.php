<?php

require_once('../../config/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $email = trim(htmlentities(htmlspecialchars($_POST['email'])));
    $password = trim(htmlentities(htmlspecialchars($_POST['password'])));
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    $phone = trim(htmlentities(htmlspecialchars($_POST['phone'])));
    $store_name = trim(htmlentities(htmlspecialchars($_POST['store_name'])));
    $id = $_POST['id'];

    
    if (!empty($name) && !empty($email) && !empty($password) && !empty($phone) && !empty($store_name)) {


        $sql = "UPDATE `vendor` SET `name` = '$name', `email` = '$email', `password` = '$pass_hash', 
                `phone` = '$phone', `store_name` = '$store_name' WHERE `id` = '$id'";

        $query = mysqli_query($connect, $sql);

        if ($query) {
            header('location:../../vendor.php');
            exit;
        }
    } else {

        header('location:../../add_vendor.php');
        exit;
    }
}
