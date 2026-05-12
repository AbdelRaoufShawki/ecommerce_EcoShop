<?php 
include('layout/header.php'); 
include('controller/orders/select_order_vendor.php');
?>

        <main class="main-content">
          <p class="welcome-sub" style="margin-top: 0;">Recent customer orders (sample data).</p>

          <div class="card desktop-table-only">
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Total Price</th>
                  </tr>
                </thead>
                <tbody>

                <?php foreach($select_orders as $orders): ?>
                  <tr>
                    <td><?php echo $orders['id'] ?></td>
                    <td><?php echo $orders['username'] ?></td>
                    <td><?php echo $orders['product_name'] ?></td>
                    <td><span class="badge badge-primary"><?php echo $orders['status'] ?></span></td>
                    <td>$<?php echo $orders['total_price'] ?></td>
                  </tr>
                  <?php endforeach; ?>

                </tbody>
              </table>
            </div>
          </div>
        </main>
      </div>
    </div>

<?php include('layout/footer.php'); ?>