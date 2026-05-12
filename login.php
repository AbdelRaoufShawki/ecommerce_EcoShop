<?php include('layout/navbar.php'); ?>

  <main>
    <div class="auth-layout">
      <div class="auth-card">
        <h1>Welcome back</h1>
        <p class="subtitle">Sign in with your email and password.</p>

        <div class="form-alert" role="alert"></div>

        <form  action="model/users/select_user.php" method="POST" >
          <div class="form-group" data-required>
            <label for="login-email">Email</label>
            <input id="login-email" name="email" type="email">
            <p class="form-error">This field is required.</p>
          </div>
          <div class="form-group" data-required>
            <label for="login-password">Password</label>
            <input id="login-password" name="password" type="password">
            <p class="form-error">This field is required.</p>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>

        <div class="auth-footer">
          No account yet? <a href="register.php">Create one</a>
        </div>
      </div>
    </div>
  </main>

<?php include('layout/footer.php'); ?>