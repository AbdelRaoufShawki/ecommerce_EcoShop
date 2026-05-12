<?php 
include('layouts/navbar.php');
require_once('config/connect.php');

$sql = "SELECT * FROM `vendor`";
$vendor = mysqli_query($connect,$sql);

$sql = "SELECT * FROM `categories`";
$category = mysqli_query($connect,$sql);


$sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
    FROM products
    INNER JOIN vendor ON products.vendor_id = vendor.id 
    INNER JOIN categories ON products.category_id = categories.id ";

$select_products = mysqli_query($connect,$sql);

if(mysqli_num_rows($select_products) > 0) {

$product = mysqli_fetch_assoc($select_products);
}
?>

      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
              <div class="row align-items-center my-4">
                <div class="col">
                  <h2 class="h3 mb-0 page-title">Edit Message</h2>
                </div>

              </div>
              <form action="controller/products/update_products.php" method="POST" enctype="multipart/form-data">
                <hr class="my-4"><br>
                <div class="form-row">
                  <div class="form-group col-md-6">
                   <input type="hidden" name="id" id="id" class="form-control" value="<?php echo $product['id'];?>">
                    <label for="firstname">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo $product['name'];?>">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="description">description</label>
                    <input type="text" name="description" class="form-control" id="description" value="<?php echo $product['description'];?>">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="price">price</label>
                    <input type="text" name="price" id="price" class="form-control" value="<?php echo $product['price'];?>">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="image">image</label>
                    <input type="file" name="image" class="form-control" id="image">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="vendor_id">vendor_name</label>
                      <select name="vendor_id" id="" class="form-control" >
                      <?php  foreach($vendor as $vendor):?>
                      <option value="<?php echo $vendor['id']?>"
                      <?php
                      if($vendor['id'] == $product['vendor_id']) {
                        echo 'selected';
                      }
                      ?> ><?php echo $vendor['name']; ?></option>
                      <?php endforeach?>
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="category_id">category_id</label>
                    <select name="category_id" id="" class="form-control" >
                      <?php  foreach($category as $category):?>
                      <option value="<?php echo $category['id']?>"
                      <?php
                      if($category['id'] == $product['category_id']) {
                        echo 'selected';
                      }
                      ?>><?php echo $category['name']; ?></option>
                      <?php endforeach?>
                    </select>
                  </div>
                </div>

<br>
                <div class="form-row">
                  <div class="col-md-6">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="customPass" checked>
                      <label class="custom-control-label" for="customPass">Edit account and email generated password</label>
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
<?php include('layouts/footer.php'); ?> 