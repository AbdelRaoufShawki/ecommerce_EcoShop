<?php

require_once('config/connect.php');



$sql = "SELECT * FROM categories";

$select_categories = mysqli_query($connect,$sql);

