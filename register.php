<?php include('layout/navbar.php'); ?>

  <main>
    <div class="auth-layout">
      <div class="auth-card">
        <h1>Create an account</h1>
        <p class="subtitle">Join EcoShop — validation checks required fields only.</p>

        <div class="form-alert" role="alert"></div>

        <form  action="model/users/new_user.php" method="post">
          <div class="form-group" data-required>
            <label for="reg-name">Full name</label>
            <input id="reg-name" name="name" type="text" >
            <p class="form-error">This field is required.</p>
          </div>
          <div class="form-group" data-required>
            <label for="reg-email">Email</label>
            <input id="reg-email" name="email" type="email">
            <p class="form-error">This field is required.</p>
          </div>
          <div class="form-group" data-required>
            <label for="reg-password">Password</label>
            <input id="reg-password" name="password" type="password" >
            <p class="form-error">This field is required.</p>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>

        <div class="auth-footer">
          Already shopping with us? <a href="login.php">Sign in</a>
        </div>
      </div>
    </div>
  </main>

<?php include('layout/footer.php'); ?>