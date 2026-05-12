<?php 
include('layout/header.php'); 
include('controller/products/select_products_vendor.php');


?>

        <main class="main-content">
          <p class="welcome-sub" style="margin-top: 0;">Manage your catalog. Actions below are UI-only.</p>

          <div class="card desktop-table-only">
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>description</th>
                    <th>Price</th>
                    <th>Category_name</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($query as $products): ?>
                  <tr>
                    <td><?php echo $products['id'] ?></td>
                    <td><img src="../Admin/uploads/<?php echo $products['image']; ?>" alt=""
                        height="50px" width="50px"></td>
                    <td><?php echo $products['name']; ?></td>
                    <td><?php echo $products['description']; ?></td>
                    <td>$<?php echo $products['price']; ?></td>
                    <td><?php echo $products['category_name']; ?></td>
                    <td>
                      <div class="table-actions">
                        <a href="edit_product.php?id=<?php echo $products['id'] ?>" class="btn btn-outline btn-sm" >Edit</a>
                        <a  href="controller/products/delete_product_vendor.php?id=<?php echo $products['id'] ?>" class="btn btn-danger-outline btn-sm">Delete</a>
                      </div>
                    </td>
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