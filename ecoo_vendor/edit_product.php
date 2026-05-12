<?php 

include('layout/header.php');
require_once('../Admin/config/connect.php');

$sql = "SELECT * FROM `categories`";
$categories = mysqli_query($connect,$sql);

session_start();
$id = $_SESSION['id'];

$sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
    FROM products
    INNER JOIN vendor ON products.vendor_id = vendor.id 
    INNER JOIN categories ON products.category_id = categories.id
    WHERE vendor.id = '$id'";

$query = mysqli_query($connect,$sql);

if(mysqli_num_rows($query) > 0){
    $product = mysqli_fetch_assoc($query);
}

?>

        <main class="main-content">
          <div class="card form-card">
            <h2 class="card-title">Product details</h2>

            <form action="controller/products/update_products_vendor.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
              <input type="hidden" id="id" name="id"  value="<?php echo $product['id'] ?>" />
                <label for="product_name">Product Name</label>
                <input type="text" id="product_name" name="name"  value="<?php echo $product['name'] ?>" />
                <span class="form-error">Please enter a product name.</span>
              </div>
              <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" min="0" step="0.01" value="<?php echo $product['price'] ?>" />
                <span class="form-error">Please enter a valid price.</span>
              </div>
              <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category_id">
                  <?php foreach($categories as $category): ?>
                  <option value="<?php echo $category['id'] ?>"
                  <?php
                  if($category['id'] == $product['category_id']) {
                    echo 'selected';
                  } 
                  ?>
                  > <?php echo $category['name']; ?></option>
                  <?php endforeach;?>
                </select>
                <span class="form-error">Please select a category.</span>
              </div>
              <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description" value="<?php echo $product['description'] ?>" ></input>
                <span class="form-error">Please enter a description.</span>
              </div>
              <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*" />
                <p class="file-hint">Upload UI only — file is not sent anywhere.</p>
              </div>
              <button type="submit" class="btn btn-primary">Change Product</button>
            </form>
          </div>
        </main>
      </div>
    </div>

<?php include('layout/footer.php'); ?>