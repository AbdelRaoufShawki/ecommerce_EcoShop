<?php 


require_once('../../Admin/config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $email = trim(htmlentities(htmlspecialchars($_POST['email'])));
    $phone = trim(htmlentities(htmlspecialchars($_POST['phone'])));
    $store_name = trim(htmlentities(htmlspecialchars($_POST['store_name'])));
    $password  = trim(htmlentities(htmlspecialchars('password')));
    $pass_hash = password_hash($password,PASSWORD_DEFAULT);
    
    if(!empty($name) && !empty($email) && !empty($phone) && !empty($store_name) && !empty($password)) {


      $sql = "INSERT INTO `vendor` (`name`,`email`,`phone`,`store_name`,`password`) 
           VALUES ('$name','$email','$phone','$store_name','$pass_hash')";
      $query = mysqli_query($connect,$sql);

      if($query) {
        header('location:../../vendor-login.php');
        exit;
      }
    } else {

    header('location:../../vendor-register.php');
    exit;
    }
    }