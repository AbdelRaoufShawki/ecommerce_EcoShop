<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EcoShop — Home</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container site-header-inner">
      <a class="logo" href="index.php">
        <img src="images/logo.svg" alt="" width="36" height="36">
        EcoShop
      </a>
      <button type="button" class="nav-toggle" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <nav class="main-nav" aria-label="Main">
        <ul class="main-nav-links">
          <li><a href="index.php" aria-current="page">Home</a></li>
          <li><a href="products.php">Products</a></li>
          <li><a href="categories.php">Categories</a></li>
        <?php 
        session_start();
        if(isset($_SESSION['user'])):?>
          <li><a href="orders.php">Orders</a></li>
          <li><a href="model/users/logout.php">logout</a></li>
        </ul>
        <?php else:?>
        <div class="nav-actions">
          <a class="btn btn-ghost btn-sm" href="login.php">Login</a>
          <a class="btn btn-outline btn-sm" href="register.php">Register</a>
          <a class="btn btn-primary btn-sm" href="vendor-register.php">Vendor</a>
        </div>
        <?php endif; ?>
      </nav>
    </div>
  </header>
