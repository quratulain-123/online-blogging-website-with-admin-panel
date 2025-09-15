<?php
  require_once("general.php");

  General::site_header();
?>
  <div class="container py-5">
    <div class="row justify-content-center">
      <?php if(isset($_GET['message']) && isset($_GET['color'])) {?>
      <div class="alert alert-success text-center w-75 mx-auto" style="color: <?php echo $_GET['color']?>" role="alert"><?php echo $_GET['message']?></div>
      <?php }
      else if(isset($_GET['fail']) && isset($_GET['color'])) {
        ?>
        <div class="alert alert-danger text-center w-75 mx-auto" style="color: <?php echo $_GET['color']?>" role="alert"><?php echo $_GET['fail']?></div>
        <?php
      }
      ?>
        <div class="col-md-6 col-lg-5 shadow rounded p-4">
          <h2 class="mb-4 text-center">Login</h2>
      <form action="process.php" method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        </div>
        <div class="mb-3 d-flex justify-content-between align-items-center">
          <a href="forgot_password.php" class="link-primary">Forgot password?</a>
        </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
      </form>
        <div class="col-12 text-center mt-4">
            <p>Don't have an account click <a href="register.php" class="text-decoration-none">Here</a> to create</p>
        </div>
      </div>
    </div>
  </div>
<?php General::site_footer();?>