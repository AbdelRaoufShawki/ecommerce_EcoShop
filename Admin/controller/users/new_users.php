<?php

require_once('../../config/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $email = trim(htmlentities(htmlspecialchars($_POST['email'])));
    $password = trim(htmlentities(htmlspecialchars($_POST['password'])));
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    $role = trim(htmlentities(htmlspecialchars($_POST['role'])));

    if (!empty($name) && !empty($email) && !empty($password) && !empty($role)) {

        $sql = "INSERT INTO  `users` (`name`,`email`,`role`,`password`) 
                VALUES ('$name','$email','$role','$pass_hash')";

        $query = mysqli_query($connect, $sql);

        if ($query) {
            header("location:../../users.php");
        }
    } else {

        header("location:../../add_users.php");
    }
    
}
