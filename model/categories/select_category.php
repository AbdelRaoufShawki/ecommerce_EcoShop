<?php 

require_once('Admin/config/connect.php');



$sql = "SELECT * FROM categories";

$select_categories = mysqli_query($connect,$sql);




$sql = "SELECT * FROM categories LIMIT 4";

$category = mysqli_query($connect,$sql);

