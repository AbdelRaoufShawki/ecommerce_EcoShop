<?php

require_once('../../../Admin/config/connect.php');

session_start();


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(htmlentities(htmlspecialchars($_POST['name'])));
    $description = trim(htmlentities(htmlspecialchars($_POST['description'])));
    $price = trim(htmlentities(htmlspecialchars($_POST['price'])));
    $category_name = trim(htmlentities(htmlspecialchars($_POST['category_id'])));
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $id = $_POST['id'];
    $vendor_name = $_SESSION['id'];

    if (!empty($name) && !empty($description) && !empty($price) && !empty($vendor_name) && !empty($category_name)) {

        if (!empty($image_name)) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../../../Admin/uploads/" . $new_image_name;

            move_uploaded_file($tmp_name, $upload_path);
        } else {
            $new_image_name = "";
        }
        $sql = "UPDATE products SET `name` = '$name', `description` = '$description', `price` = '$price', `vendor_id` = '$vendor_name',
               `category_id` = '$category_name', `image` = '$new_image_name'  WHERE `id` = '$id'";
        $query = mysqli_query($connect, $sql);

        if($query) {
            header('location:../../my-products.php');
            exit;
        }
    } else {
        header('location:../../edit_product.php');
        exit;
    }

}