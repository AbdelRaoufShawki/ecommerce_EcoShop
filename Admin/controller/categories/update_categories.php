<?php

require_once('../../config/connect.php');




if($_SERVER['REQUEST_METHOD'] == 'POST') {


    $name = trim(htmlspecialchars(htmlentities($_POST['name'])));
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $id = $_POST['id'];

    if (!empty($name)) {

        if (!empty($image_name)) {
            $new_image_name = time() . "_" . $image_name;
            $upload_path = "../../uploads/" . $new_image_name;

            move_uploaded_file($tmp_name, $upload_path);
        } else {
            $new_image_name = "";
        }

        $sql = "UPDATE `categories` SET `name` = '$name', `image` = '$new_image_name' WHERE `id` = '$id' ";
        
        $query = mysqli_query($connect,$sql);

        if($query) {

          header('location:../../categories.php');
          exit;
        } else {
            header('location:../../add_categories.php');
            exit;
        }
}


}




