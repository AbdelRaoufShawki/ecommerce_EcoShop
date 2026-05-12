<?php 

session_start();
require_once('../Admin/config/connect.php');

$sql = "SELECT * FROM `vendor` WHERE `id` = '$_SESSION[id]'";

$query = mysqli_query($connect,$sql);

if(mysqli_num_rows($query)) {

$vendor = mysqli_fetch_assoc($query);
}
