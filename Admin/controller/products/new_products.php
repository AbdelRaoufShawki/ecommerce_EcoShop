<?php

require_once('../../config/connect.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $description = trim(htmlentities(htmlspecialchars($_POST['description'])));
    $price = trim(htmlentities(htmlspecialchars($_POST['price'])));
    $vendor_name = trim(htmlentities(htmlspecialchars($_POST['vendor_id'])));
    $category_name = trim(htmlentities(htmlspecialchars($_POST['category_id'])));
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];

    if (!empty($name) && !empty($description) && !empty($price) && !empty($vendor_name) && !empty($category_name)) {

        if (!empty($image_name)) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../../uploads/" . $new_image_name;

            move_uploaded_file($tmp_name, $upload_path);
        } else {
            $new_image_name = "";
        }

        $sql = "INSERT INTO `products` (`name`,`description`,`price`,`vendor_id`,`category_id`,`image`) 
        VALUES ('$name','$description','$price','$vendor_name','$category_name','$new_image_name')";
        $query = mysqli_query($connect, $sql);

        if($query) {
            header('location:../../products.php');
            exit;
        }
    } else {
        header('location:../../products.php');
        exit;
    }

}