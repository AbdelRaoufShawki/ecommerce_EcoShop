<?php 
include('layout/navbar.php'); 
include('model/products/select_products.php');
include('model/categories/select_category.php');
include('function/function.php');
?>

  <main>
    <section class="hero">
      <div class="container hero-inner">
        <div>
          <h1>Thoughtful products for everyday life</h1>
          <p>Browse curated categories, discover featured picks, and enjoy a calm shopping experience — built to plug into your backend when you are ready.</p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="products.php">Shop products</a>
            <a class="btn btn-outline" href="categories.php">Explore categories</a>
          </div>
        </div>
        <div class="hero-visual">
          <img src="https://picsum.photos/seed/ecoohero/800/600" width="800" height="600" alt="Warm lifestyle scene">
        </div>
      </div>
    </section>

    <section class="section container">
      <h2 class="section-title">Shop by category</h2>
      <p class="section-intro">Jump into a collection — each card links to the matching section on the products page.</p>
      <div class="cards-grid">
                <?php foreach($category  as $categories): ?>

        <article class="card category-card">
          <a class="card-link" href="products.php?id=<?php echo $categories['id'];?>">
            <div class="card-image">
              <img src="Admin/uploads/<?php echo $categories['image']; ?>" width="600" height="400" alt="">
            </div>
            <div class="card-body">
              <h3><?php echo $categories['name'];?></h3>
              <a href="products.php?id=<?php echo $categories['id'];?>" class="btn btn-primary btn-sm">Browse</a>
            </div>
          </a>
        </article>

        <?php endforeach; ?>

      </div>
    </section>

    <section class="section container" style="padding-top: 0;">
      <h2 class="section-title">Featured products</h2>
      <p class="section-intro">A small grid of highlights — static markup you can swap for Blade loops later.</p>
      <div class="cards-grid">
    <?php foreach(getlatest('*','products','8') as $products):?>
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
      <p style="margin-top: 2rem;">
        <a class="btn btn-secondary" href="products.php">See all products</a>
      </p>
    </section>
  </main>

<?php include('layout/footer.php'); ?>