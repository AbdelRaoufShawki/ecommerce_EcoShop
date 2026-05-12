<?php 
include('layout/header.php');
include('controller/vendor/show_vendor.php');
include('count/count_products.php');
?>
        <main class="main-content">
          <h2 class="welcome-heading">Welcome back <?php echo $vendor['name'];?></h2>
          <p class="welcome-sub">Here’s a quick overview of your store performance.</p>

          <div class="summary-grid">
            <div class="summary-card">
              <span class="summary-card-label">Total Products</span>
              <span class="summary-card-value accent-primary"><?php echo getcount('*','products')?></span>
            </div>
            <div class="summary-card">
              <span class="summary-card-label">Total Orders</span>
              <span class="summary-card-value"><?php echo getcount('*','orders')?></span>
            </div>
            <div class="summary-card">
              <span class="summary-card-label">Total Earnings</span>
              <span class="summary-card-value accent-secondary">$<?php echo getprice('total_price','orders')?></span>
            </div>
          </div>

          <div class="card">
            <h3 class="card-title">Getting started</h3>
            <p style="margin: 0; color: var(--color-text-muted); font-size: 0.9375rem;">
              Add new products, track orders, and review earnings from the sidebar. This panel is static and ready to wire up to your backend when you’re ready.
            </p>
          </div>
        </main>
      </div>
    </div>

<?php 
include('layout/footer.php');
?>