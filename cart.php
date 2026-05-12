<?php 

include('layout/navbar.php');
require_once('Admin/config/connect.php');

$total = 0;

?>

<main>

  <div class="page-header">
    <div class="container">
      <h1>Shopping cart</h1>
      <p>Your selected products</p>
    </div>
  </div>

  <section class="section container">

    <div class="table-wrap">

      <table class="data-table">

        <thead>
          <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Delete</th>
          </tr>
        </thead>

        <tbody>

        <?php

        if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){

          foreach($_SESSION['cart'] as $key => $id){

            $sql = "SELECT products.*, 
                    vendor.name as vendor_name, 
                    categories.name as category_name
                FROM products
                INNER JOIN vendor 
                    ON products.vendor_id = vendor.id 
                INNER JOIN categories 
                    ON products.category_id = categories.id
                WHERE products.id = '$id' ";

            $select_products = mysqli_query($connect,$sql);

            $product = mysqli_fetch_assoc($select_products);

            $total += $product['price'];

        ?>

          <tr>

            <td>
              <?php echo $product['name']; ?>
            </td>

            <td>
              <input 
                type="number" 
                min="1" 
                value="1"
              >
            </td>

            <td>
              $<?php echo $product['price']; ?>
            </td>

            <td>

              <a href="model/remove_cart.php?key=<?php echo $key; ?>">
                Remove
              </a>

            </td>

          </tr>

        <?php
          }

        }else{

          echo "
            <tr>
              <td colspan='4'>
                Cart Is Empty
              </td>
            </tr>
          ";

        }

        ?>

        </tbody>

      </table>

    </div>

    <div class="cart-total-box">

      <dl>
        <dt>Subtotal</dt>

        <dd>
          $<?php echo $total; ?>
        </dd>
      </dl>

      <div style="margin-top: 1.25rem;">

        <a 
          href="checkout.php" 
          class="btn btn-primary btn-block"
        >
          Checkout
        </a>

      </div>

    </div>

  </section>

</main>

<?php include('layout/footer.php'); ?>