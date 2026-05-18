<?php

require_once('Admin/config/connect.php');

$total = 0;

$cart = [];

if(isset($_COOKIE['cart'])){

    $cart = json_decode($_COOKIE['cart'], true);

}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-center mb-4">
        🛒 Checkout
    </h2>

    <div class="row">

        <!-- Products -->
        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="mb-3">
                        Your Products
                    </h5>

                    <?php

                    if(!empty($cart)){

                        foreach($cart as $item){

                            $subtotal = $item['price'] * $item['qty'];

                            $total += $subtotal;

                    ?>

                    <div class="d-flex justify-content-between border-bottom py-2">

                        <div>

                            <strong>
                                <?= $item['name'] ?>
                            </strong>

                            <br>

                            <small>
                                Qty : <?= $item['qty'] ?>
                            </small>

                        </div>

                        <div class="text-success fw-bold">

                            <?= $subtotal ?> EGP

                        </div>

                    </div>

                    <?php
                        }

                    }else{

                        echo "
                        <p class='text-center text-muted'>
                            Cart is empty
                        </p>
                        ";

                    }

                    ?>

                </div>

            </div>

        </div>

        <!-- Summary -->
        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h5 class="mb-3">
                        Order Summary
                    </h5>

                    <div class="d-flex justify-content-between mb-2">

                        <span>
                            Subtotal
                        </span>

                        <span>
                            <?= $total ?> EGP
                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>
                            Shipping
                        </span>

                        <span class="text-success">
                            Free
                        </span>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">

                        <span>
                            Total
                        </span>

                        <span>
                            <?= $total ?> EGP
                        </span>

                    </div>

                    <form action="model/orders/new_orders.php" method="POST" class="mt-3">

                        <button class="btn btn-dark w-100">

                            Confirm Order

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>