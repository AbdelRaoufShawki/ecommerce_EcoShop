<?php
 include('layout/navbar.php'); 

require_once('Admin/config/connect.php');

$id = $_GET['id'];
$sql = "SELECT products.*, vendor.name as vendor_name, categories.name as category_name
    FROM products
    INNER JOIN vendor ON products.vendor_id = vendor.id 
    INNER JOIN categories ON products.category_id = categories.id 
    WHERE  products.id =' $id'";

$select_products = mysqli_query($connect,$sql);

if(mysqli_num_rows($select_products) > 0) {

$product = mysqli_fetch_assoc($select_products);

}

?>

  <main>
    <section class="product-detail container">
      <nav class="breadcrumb">
        <a href="index.php">Home</a> / <a href="products.php">Products</a> / <span>Aura Desk Lamp</span>
      </nav>
      <div class="product-detail-grid">
        <div class="product-gallery">
          <img src="Admin/uploads/<?php echo $product['image']; ?>" width="900" height="900" alt="Aura Desk Lamp">
        </div>
        <div class="product-info">
          <h1 data-product-name><?php echo $product['name']; ?></h1>
          <p class="price">$<?php echo $product['price'] ?></p>
          <p class="desc"><?php echo $product['description']; ?></p>
          <div class="product-actions-row">
            <a href="model/add_cart.php?id=<?php echo $product['id'];?>" type="button" class="btn btn-secondary" >Add to cart</a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include('layout/footer.php'); ?>