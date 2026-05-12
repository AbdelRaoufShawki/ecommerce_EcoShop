<?php

require_once('config/connect.php');

$sql = "SELECT * FROM `vendor`";

$select_vendor = mysqli_query($connect, $sql);

