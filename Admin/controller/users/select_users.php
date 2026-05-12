<?php

require_once('config/connect.php');


$sql = "SELECT * FROM users";

$select_users = mysqli_query($connect,$sql);