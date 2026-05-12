<?php

require_once('../../config/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $email = trim(htmlentities(htmlspecialchars($_POST['email'])));
    $password = trim(htmlentities(htmlspecialchars($_POST['password'])));
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    $role = trim(htmlentities(htmlspecialchars($_POST['role'])));
    $id = $_POST['id'];

    if (!empty($name) && !empty($email) && !empty($password) && !empty($role)) {

        $sql = "UPDATE `users` SET `name` = '$name', `email` = '$email', `password` = '$pass_hash',
               `role` = '$role' WHERE   `id` = '$id' ";

        $query = mysqli_query($connect, $sql);

        if ($query) {
            header("location:../../users.php");
        }
    } else {

        header("location:../../edit_users.php");
    }
    
}
