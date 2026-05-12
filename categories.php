<?php
 include('layout/navbar.php'); 
 include('model/categories/select_category.php');
?>

  <main>
    <div class="page-header">
      <div class="container">
        <h1>Categories</h1>
        <p>Choose a category to open the products page scrolled to that section — no scripts required.</p>
      </div>
    </div>

    <section class="section container">
      <div class="cards-grid">
        <?php foreach($select_categories as $categories): ?>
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
  </main>

<?php include('layout/footer.php'); ?>