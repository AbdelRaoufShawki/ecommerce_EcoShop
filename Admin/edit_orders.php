<?php
 include('layouts/navbar.php'); 
 require_once('config/connect.php');

$sql = "SELECT id,name  FROM `users`";
$users = mysqli_query($connect,$sql);

$sql = "SELECT id,name  FROM `vendor`";
$vendor = mysqli_query($connect,$sql);

$sql = "SELECT id,name  FROM `products`";
$products = mysqli_query($connect,$sql);

$sql = "SELECT orders.*, users.name as username, vendor.name as vendor_name, products.name as product_name
    FROM orders
    INNER JOIN users ON orders.user_id = users.id 
    INNER JOIN vendor ON orders.vendor_id = vendor.id 
    INNER JOIN products ON orders.product_id = products.id  ";

$select_orders = mysqli_query($connect,$sql);

if(mysqli_num_rows($select_orders) > 0 ) {

$order = mysqli_fetch_assoc($select_orders);
}



?>
      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
              <div class="row align-items-center my-4">
                <div class="col">
                  <h2 class="h3 mb-0 page-title">Edit Projects</h2>
                </div>

              </div>

              <form action="controller/orders/update_orders.php" method="POST">
                <hr class="my-4">

                <div class="form-row">
                  <div class="form-group col-md-6">
                 <input type="hidden" name="id" class="form-control" id="id" value="<?php echo $order['id']; ?>">
                    <label for="firstname">Name</label>
                    <select name="user_id" id="user_id" class="form-control">
                      <?php foreach($users as $user):?>
                        <option value="<?php echo $user['id']; ?>" 
                        <?php 
                        if($user['id'] == $order['user_id']) {
                          echo 'selected';
                        }
                        ?>
                        ><?php echo $user['name'];?></option>
                        <?php endforeach ?>
                    </select>
                  </div>
                                    <div class="form-group col-md-6">
                    <label for="product_id">product</label>
                    <select name="product_id" id="product_id" class="form-control">
                      <?php foreach($products as $products):?>
                        <option value="<?php echo $products['id']; ?>"
                         <?php 
                        if($products['id'] == $order['product_id']) {
                          echo 'selected';
                        }
                        ?>
                        ><?php echo $products['name'];?></option>
                        <?php endforeach ?>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="vendor_id">Name</label>
                    <select name="vendor_id" id="vendor_id" class="form-control">
                      <?php foreach($vendor as $vendor):?>
                        <option value="<?php echo $vendor['id']; ?>"
                    <?php 
                        if($vendor['id'] == $order['vendor_id']) {
                          echo 'selected';
                        }
                        ?>
                        ><?php echo $vendor['name'];?></option>
                        <?php endforeach ?>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="total_price">total_price</label>
                    <input type="text" name="total_price" class="form-control" id="total_price" value="<?php echo $order['total_price']; ?>">
                  </div>
                </div>
                <div class="form-row ">
                  <div class="form-group col-md-6 m-auto">
                    <label for="status">status</label>
                    <select name="status" id="status" class="form-control">
                      <option value="pending" <?php 
                      if($order['status'] == 'pending') {
                        echo 'selected';
                      }
                      ?>>pending</option>
                      <option value="paid"
                      <?php 
                      if($order['status'] == 'paid') {
                        echo 'selected';
                      }
                      ?>
                      >paid</option>
                      <option value="shipped"
                      <?php
                      if($order['status'] == 'shipped') {
                        echo 'selected';
                      }
                      ?>
                      >shipped</option>
                    </select>
                  </div>
                </div> 
<br>
                <div class="form-row">
                  <div class="col-md-6">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="customPass" checked>
                      <label class="custom-control-label" for="customPass"></label>
                    </div>
                  </div>
                  <div class="col-md-6 text-right">
                    <button type="submit" class="btn btn-primary">Save Change</button>
                  </div>
                </div>
              </form>
            </div> <!-- .col-12 -->
          </div> <!-- .row -->
        </div> <!-- .container-fluid -->
        <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <div class="list-group list-group-flush my-n3">
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-box fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Package has uploaded successfull</strong></small>
                        <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                        <small class="badge badge-pill badge-light text-muted">1m ago</small>
                      </div>
                    </div>
                  </div>
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-download fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Widgets are updated successfull</strong></small>
                        <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                        <small class="badge badge-pill badge-light text-muted">2m ago</small>
                      </div>
                    </div>
                  </div>
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-inbox fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Notifications have been sent</strong></small>
                        <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                        <small class="badge badge-pill badge-light text-muted">30m ago</small>
                      </div>
                    </div> <!-- / .row -->
                  </div>
                  <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                      <div class="col-auto">
                        <span class="fe fe-link fe-24"></span>
                      </div>
                      <div class="col">
                        <small><strong>Link was attached to menu</strong></small>
                        <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                        <small class="badge badge-pill badge-light text-muted">1h ago</small>
                      </div>
                    </div>
                  </div> <!-- / .row -->
                </div> <!-- / .list-group -->
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">Shortcuts</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body px-5">
                <div class="row align-items-center">
                  <div class="col-6 text-center">
                    <div class="squircle bg-success justify-content-center">
                      <i class="fe fe-cpu fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Control area</p>
                  </div>
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-activity fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Activity</p>
                  </div>
                </div>
                <div class="row align-items-center">
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-droplet fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Droplet</p>
                  </div>
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-upload-cloud fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Upload</p>
                  </div>
                </div>
                <div class="row align-items-center">
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-users fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Users</p>
                  </div>
                  <div class="col-6 text-center">
                    <div class="squircle bg-primary justify-content-center">
                      <i class="fe fe-settings fe-32 align-self-center text-white"></i>
                    </div>
                    <p>Settings</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main> <!-- main -->
    </div> <!-- .wrapper -->
<?php include('layouts/footer.php') ?>