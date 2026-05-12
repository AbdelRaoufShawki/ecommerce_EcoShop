<?php

 require_once('../../Admin/config/connect.php');

 if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $email = trim(htmlentities(htmlspecialchars($_POST['email'])));
    $password  = trim(htmlentities(htmlspecialchars('password')));
    $pass_hash = password_hash($password,PASSWORD_DEFAULT);

    if(!empty($name) && !empty($email) && !empty($password)) {

    $sql = "INSERT INTO `users` (`name`,`email`,`password`) VALUES ('$name','$email','$pass_hash')";
    $query = mysqli_query($connect,$sql);

    if($query) {

    header('location:../../login.php');
    exit;
    }
    } else {
        header('location:../../register.php');
        exit;
    }
 }