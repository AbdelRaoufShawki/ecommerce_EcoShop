<?php 
include('layout/navbar.php'); 
include('model/orders/select_orders.php');
?>

  <main>
    <div class="page-header">
      <div class="container">
        <h1>Your orders</h1>
        <p>Example history — swap this table for Blade partials fed by your database.</p>
      </div>
    </div>

    <section class="section container">
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Order_id</th>
              <th>Product</th>
              <th>Total</th>
              <th>Status</th>
              <th>Date</th>
              <th>Controller</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($select_orders as $orders):?>
            <tr>
              <td><?php echo $orders['id']?></td>
                    <td><?php echo $orders['product_name']; ?></td>
                    <td><?php echo $orders['total_price']; ?></td>
                    <td><span class="status-badge status-delivered"><?php echo $orders['status']; ?></span></td>
                    <td><?php echo $orders['created_at']; ?></td>
                    <td>                        
                      <div class="dropdown-menu dropdown-menu-right">
                          <a class="dropdown-item btn btn-danger" href="model/orders/delete_orders.php?id=<?php echo $orders['id'];?>">Remove</a>
                        </div>
                  </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

<?php include('layout/footer.php'); ?>