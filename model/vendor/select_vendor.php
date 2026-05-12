<?php

session_start();

require_once('../../Admin/config/connect.php');


if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim(htmlentities(htmlspecialchars($_POST['email'])));
    $password  = trim(htmlentities(htmlspecialchars('password')));
    $pass_hash = password_hash($password,PASSWORD_DEFAULT);

    if(!empty($email) && !empty($password)) {

     $sql = "SELECT id,email, password FROM `vendor` WHERE `email` = '$email'";
     $query = mysqli_query($connect,$sql);

     if(mysqli_num_rows($query) > 0) {
        $vendor = mysqli_fetch_assoc($query);
                if(password_verify($password, $vendor['password']))
            {
                $_SESSION['id'] = $vendor['id'];
                $_SESSION['vendor'] = $vendor['email'];
                header('location:../../ecoo_vendor/vendor-dashboard.php');
                exit;
            }else {
        header('location:../../vendor-login.php');
        exit;
     }
    
    }

}

}