<?php 

include('layout/header.php');
require_once('../Admin/config/connect.php');

$sql = "SELECT id,name FROM `categories`";
$query = mysqli_query($connect,$sql);

?>

        <main class="main-content">
          <div class="card form-card">
            <h2 class="card-title">Product details</h2>
            <form action="controller/products/add_product_vendor.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" id="product_name" name="name"  placeholder="e.g. Organic Cotton Tee" />
                <span class="form-error">Please enter a product name.</span>
              </div>
              <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" min="0" step="0.01" placeholder="0.00" />
                <span class="form-error">Please enter a valid price.</span>
              </div>
              <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category_id">
                  <?php foreach($query as $category): ?>
                  <option value="<?php echo $category['id'] ?>"><?php echo $category['name']; ?></option>
                  <?php endforeach;?>
                </select>
                <span class="form-error">Please select a category.</span>
              </div>
              <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Describe your product…"></textarea>
                <span class="form-error">Please enter a description.</span>
              </div>
              <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*" />
                <p class="file-hint">Upload UI only — file is not sent anywhere.</p>
              </div>
              <button type="submit" class="btn btn-primary">Save Product</button>
            </form>
          </div>
        </main>
      </div>
    </div>

<?php include('layout/footer.php'); ?>