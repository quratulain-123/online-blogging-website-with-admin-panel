<?php
   require_once("database.php");
   require_once("general.php");
   General::site_header();
   
  $limit = 3;
  $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $offset = ($page - 1) * $limit;

// Fetch limited blogs
$query = "SELECT * FROM blog ORDER BY blog_id DESC LIMIT $offset, $limit";
$result = $database->execute_query($query);

// Total blog count
$total_query = "SELECT COUNT(*) AS total FROM blog";
$total_result = $database->execute_query($total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_pages = ceil($total_row['total'] / $limit);

?>
   <div class="container">       
     <div class="row">
      <div class="col-12 my-3">
        <h2 class="text-center fw-bold fs-3 py-3">Latest Blogs</h2>
      </div>
      <?php
        if($result->num_rows) {
          while($row = mysqli_fetch_assoc($result)){
          ?>
      <div class="col-md-4 py-3 d-flex justify-content-center">
      <div class="card" style="width: 20rem;">
        <img src="Uploads/<?= $row['blog_background_image']?>" class="card-img-top img-fluid h-100" alt="...">
        <div class="card-body">
          <h5 class="card-title"><?= $row['blog_title']?></h5>
          <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
          <a href="post.php?id=<?php echo $row['blog_id']?>" class="btn btn-primary">see more</a>
        </div>
      </div>
      </div>
          <?php
        }
          }
      ?>
     </div>
     </div>
        <!-- Pagination -->
  <div class="col-12">
    <nav aria-label="Page navigation example">
      <ul class="pagination justify-content-center">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
        </li>
        <?php for($i = 1; $i <= $total_pages; $i++) { ?>
          <li class="page-item <?= $page == $i ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php } ?>
        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
        </li>
      </ul>
    </nav>
  </div>
<?php
General::site_footer();
?>