<?php
   require_once("general.php");

   General::site_header();
?> 
     <div class="container my-5" style="height: 100vh;">
    <div class="row justify-content-center">
      <?php if(isset($_GET['message']) && isset($_GET['color'])) {?>
      <div class="alert alert-success text-center w-75 mx-auto" style="color: <?php echo $_GET['color']?>" role="alert"><?php echo $_GET['message']?></div>
      <?php }?>
      <div class="col-md-8">
        <div class="contact-form shadow rounded p-3">
          <h2 class="mb-4 text-center">We’d love to hear from you</h2>
          <form action="process.php" method="Post">
            <?php if(!isset($_SESSION['user'])) { ?>
              <div class="mb-3">
              <label for="name" class="form-label">Your Name</label>
              <input type="text" class="form-control" id="name" name="first_name" placeholder="Enter your name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
            </div>
            <?php } ?>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" rows="5" name="message" placeholder="Your message here..." required></textarea>
            </div>
            <button type="submit" name="feedback" class="btn btn-primary w-100">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php
   General::site_footer();
?>