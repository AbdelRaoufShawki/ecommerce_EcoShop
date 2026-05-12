<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — Vendor Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>
    <div class="sidebar-overlay" data-sidebar-overlay aria-hidden="true"></div>

    <div class="app-shell">
      <aside class="sidebar" data-sidebar aria-label="Main navigation">
        <div class="sidebar-brand">
          <a href="vendor-dashboard.php" class="sidebar-brand-link">
            <span class="sidebar-logo">E</span>
            <span class="sidebar-brand-text">EcoVendor</span>
          </a>
        </div>
        <ul class="sidebar-nav">
          <li>
            <a href="vendor-dashboard.php" data-nav="dashboard">
              <span class="sidebar-nav-icon" aria-hidden="true">◉</span>
              Dashboard
            </a>
          </li>
          <li>
            <a href="add-product.php" data-nav="add-product">
              <span class="sidebar-nav-icon" aria-hidden="true">＋</span>
              Add Product
            </a>
          </li>
          <li>
            <a href="my-products.php" data-nav="my-products">
              <span class="sidebar-nav-icon" aria-hidden="true">▤</span>
              My Products
            </a>
          </li>
          <li>
            <a href="orders.php" data-nav="orders">
              <span class="sidebar-nav-icon" aria-hidden="true">☰</span>
              Orders
            </a>
          </li>
          <li>
            <a href="earnings.php" data-nav="earnings">
              <span class="sidebar-nav-icon" aria-hidden="true">$</span>
              Earnings
            </a>
          </li>
        </ul>
      </aside>

      <div class="main-wrap">
        <header class="topbar">
          <div class="topbar-left">
            <button type="button" class="menu-toggle" data-sidebar-toggle aria-label="Open menu">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
              </svg>
            </button>
            <h1 class="page-title">Dashboard</h1>
          </div>
          <details class="topbar-user">
            <summary>
              <span class="user-avatar" aria-hidden="true">VS</span>
              <span>Vendor</span>
            </summary>
            <div class="topbar-user-menu" role="menu">
              <a href="#" role="menuitem">Profile</a>
              <a href="controller/vendor/logout.php" role="menuitem">Logout</a>
            </div>
          </details>
        </header>
