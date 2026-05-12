<?php
// session_start();
 include('layout/header.php');
 include('count/count_products.php');
 include('controller/orders/select_order_vendor.php');

 ?>

        <main class="main-content">
          <div class="earnings-cards">
            <div class="summary-card">
              <span class="summary-card-label">Total Earnings</span>
              <span class="summary-card-value accent-secondary">$<?php echo getprice('total_price','orders')?></span>
            </div>
            <div class="summary-card">
              <span class="summary-card-label">This Month</span>
              <span class="summary-card-value accent-primary">$<?php echo totalpricemanth('total_price','orders') ?></span>
            </div>
          </div>

          <h2 class="section-heading">Recent transactions</h2>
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