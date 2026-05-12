<?php include('layout/navbar.php'); ?>

  <main>
    <div class="page-header">
      <div class="container">
        <h1>Sell on EcoShop</h1>
      </div>
    </div>

    <div class="auth-layout" style="padding-top: 0;">
      <div class="auth-card" style="max-width: 520px;">
        <h1 style="font-size: 1.35rem;">Vendor application</h1>
        <p class="subtitle">We review submissions within two business days.</p>

        <div class="form-alert" role="alert"></div>

        <form  action="model/vendor/select_vendor.php" method="POST" >
          <div class="form-group" data-required>
            <label for="email">email</label>
            <input id="email" name="email" type="text">
            <p class="form-error">This field is required.</p>
          </div>
          <div class="form-group" data-required>
            <label for="password">Password</label>
            <input id="password" name="password" type="password">
            <p class="form-error">This field is required.</p>
          </div>
          <button type="submit" class="btn btn-secondary btn-block">Submit application</button>
        </form>

        <div class="auth-footer">
          Shopping instead? <a href="register.php">Customer signup</a>
        </div>
      </div>
    </div>
  </main>

<?php include('layout/footer.php'); ?>