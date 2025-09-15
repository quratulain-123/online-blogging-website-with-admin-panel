<?php
require_once("database.php");
require_once("general.php");
General::site_header();
General::slider();

$query = "SELECT * FROM blog Where blog_status = 'Active' ORDER BY blog_id DESC LIMIT 3";
$result = $database->execute_query($query);
?>
<div class="container my-5">
  <div class="row">
    <div class="col-12 text-center mb-4">
      <h2 class="fw-bold fs-3">Latest Blogs</h2>
    </div>
    <?php if($result->num_rows): while($row = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="Uploads/<?= $row['blog_background_image'] ?>" class="card-img-top" alt="Blog Image" style="height: 200px; object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title"><?= $row['blog_title'] ?></h5>
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
            <a href="post.php?id=<?= $row['blog_id'] ?>" class="btn btn-primary">See More</a>
          </div>
        </div>
      </div>
    <?php endwhile; endif; ?>
  </div>
</div>

<div class="container my-5">
  <div class="row">
    <div class="col-md-9">
      <h2 class="fw-bold fs-3 mb-4">Recent Posts</h2>
      <div class="row">
        <?php
          $query = "SELECT * FROM post WHERE post_status = 'Active' ORDER BY post_id DESC LIMIT 3";
          $result = $database->execute_query($query);
          while($data = mysqli_fetch_assoc($result)): 
        ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="Uploads/<?= $data['featured_image'] ?>" class="card-img-top" alt="Post Image" style="height: 200px; object-fit: cover;">
              <div class="card-body">
                <h5 class="card-title"><?= $data['post_title'] ?></h5>
                <p class="card-text"><?= substr($data['post_description'], 0 ,100) ?>...</p>
                <a href="post.php?post_id=<?= $data['post_id'] ?>" class="btn btn-primary">Read More</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
    <div class="col-md-3">
      <h4 class="fw-bold fs-5 mb-3">Latest Categories</h4>
      <ul class="list-group">
        <?php
          $query = "SELECT * FROM category ORDER BY category_id DESC";
          $result = $database->execute_query($query);
          while($row = mysqli_fetch_assoc($result)):
        ?>
          <li class="list-group-item">
            <strong><?= $row['category_title'] ?></strong>
            <p class="mb-0 small text-muted"><?= substr($row['category_description'], 0, 100) ?></p>
          </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>
</div>

<?php General::site_footer(); ?>
