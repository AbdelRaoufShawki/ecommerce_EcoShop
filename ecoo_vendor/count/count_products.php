<?php

// session_start();

require_once('../Admin/config/connect.php');

// $sql = "SELECT COUNT(*) AS total FROM `products` WHERE `vendor_id` = '$_SESSION[id]'";

// $query = mysqli_query($connect,$sql);

// if($query) {

// $products = mysqli_fetch_assoc($query);

// }


// echo $products['total'];



function getcount($item,$table) {

    global $connect;
    $sql = "SELECT COUNT($item) FROM $table WHERE `vendor_id` = '$_SESSION[id]'";
    $res = mysqli_query($connect,$sql);

if($res) {
         $blog = mysqli_fetch_row($res);

         return $blog[0];
}
}


function getprice($item,$table) {

    global $connect;
    $sql = "SELECT SUM($item) FROM $table WHERE `vendor_id` = '$_SESSION[id]'";
    $res = mysqli_query($connect,$sql);

if($res) {
         $blog = mysqli_fetch_row($res);

         return $blog[0];
}
}




function totalpricemanth($item,$table) {

    global $connect;
    $sql = "SELECT SUM($item) FROM $table WHERE `vendor_id` = '$_SESSION[id]' AND MONTH(`created_at`) = MONTH(CURRENT_DATE())";
    $res = mysqli_query($connect,$sql);

if($res) {
         $blog = mysqli_fetch_row($res);

         return $blog[0];
}
}



