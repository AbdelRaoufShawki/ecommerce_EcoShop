<?php 
include('layout/navbar.php');

include('model/products/select_products.php');
include('model/categories/select_category.php');

?>



<main>
  <div class="page-header">
    <div class="container">
      <h1>Products</h1>
      <p>Static product grid grouped by category. Category links scroll here from the categories page.</p>
    </div>
  </div>

  <div class="categories">
  <a href="products.php">All</a>
   <?php foreach ($select_categories as $cats): ?>
  <a href="products.php?id=<?php echo $cats['id'];?>"><?php echo $cats['name'];?></a>
    <?php endforeach ?>
  </div>

    <section class="section container category-anchor" id="electronics">
      <h2 class="section-title">Electronics</h2>
      <p class="section-intro">Compact gadgets and accessories.</p>
      <div class="cards-grid">

          <?php foreach($select_products as $products):  ?>
        <article class="card">
          <div class="card-image">
            <img src="Admin/uploads/<?php echo $products['image']; ?>" width="600" height="600" alt="Wireless earbuds">
          </div>
          <div class="card-body">
            <h3><?php echo $products['name'];?></h3>
            <p><?php echo $products['description'];?></p>
            <p class="card-price">$<?php echo $products['price'];?></p>
            <div class="card-actions">
              <a class="btn btn-primary btn-sm" href="product-details.php?id=<?php echo $products['id']; ?>">View details</a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

  </main>

<?php include('layout/footer.php'); ?>