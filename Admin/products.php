<?php 
include('layouts/navbar.php');
include('controller/products/select_products.php');
?>

      <main role="main" class="main-content">
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="row align-items-center my-4">
                <div class="col">
                  <h2 class="h3 mb-0 page-title">Products</h2>
                </div>
                <div class="col-auto">
                  <a href="add_products.php" type="button" class="btn btn-primary"><span class="fe fe-filter fe-12 mr-2"></span>Create</a>
                </div>
              </div>
              <!-- table -->
              <div class="card shadow">
                <div class="card-body">
                  <table class="table table-borderless table-hover">
                    <thead>
                      <tr>
                        <th>
                          <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="all2">
                            <label class="custom-control-label" for="all2"></label>
                          </div>
                        </th>
                        <th>ID</th>
                        <th>User</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Vendor_Name</th>
                        <th>Category_Name</th>
                        <th>Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach($select_products as $products):?>
                      <tr>
                        <td>
                          <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="2474">
                            <label class="custom-control-label" for="2474"></label>
                          </div>
                        </td>
                        <td><?php echo $products['id'];?></td>
                        <td>
                          <p class="mb-0 text-muted"><strong><?php echo $products['name'];?></strong></p>
                        </td>
                        <td>
                          <p class="mb-0 text-muted"><?php echo $products['description'];?></p>
                         </td>
                        <td>
                          <p class="mb-0 text-muted"><a href="#" class="text-muted"><?php echo $products['price'];?></a></p>
                        </td>
                         <td><img src="uploads/<?php echo $products['image']; ?>" alt=""
                        height="100px" width="100px"></td>
                        <td class="text-muted"><?php echo $products['vendor_name'];?></td>
                        <td class="text-muted"><?php echo $products['category_name'];?></td>
                        <td class="text-muted">13/09/2020</td>
                        <td><button class="btn btn-sm dropdown-toggle more-horizontal" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="text-muted sr-only">Action</span>
                          </button>
                          <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="edit_products.php?id=<?php echo $products['id'];?>">Edit</a>
                            <a class="dropdown-item" href="controller/products/delete_products.php?id=<?php echo $products['id'];?>">Delete</a>
                          </div>
                        </td>
                      </tr>
                      <?php endforeach;?>
                    </tbody>
                  </table>
                </div>
              </div>

              <nav aria-label="Table Paging" class="my-3">
                <ul class="pagination justify-content-end mb-0">
                  <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                  <li class="page-item active"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
              </nav>
            </div> <!-- .col-12 -->
          </div> <!-- .row -->
        </div> <!-- .container-fluid -->
      </main> <!-- main -->
      
    </div> <!-- .wrapper -->
<?php include('layouts/footer.php'); ?>