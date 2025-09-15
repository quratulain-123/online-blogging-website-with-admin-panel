 <?php
    require_once("general.php");
    require_once("database.php");

    General::site_header();
?>
<style>
  .hero-wrap { position: relative; }
  .hero-image { max-height: 360px; object-fit: cover; width: 100%; }
  .hero-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,.35), rgba(0,0,0,.55)); }
  .hero-title { position: absolute; bottom: 16px; left: 16px; right: 16px; color: #fff; text-shadow: 0 2px 6px rgba(0,0,0,.5); }
  .card-post { transition: transform .2s ease, box-shadow .2s ease; }
  .card-post:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15); }
  .content-spacing > * + * { margin-top: 1rem; }
  .badge-category { margin-right: .4rem; margin-bottom: .4rem; }
</style>
<?php
if (isset($_GET['id'])) {
   $blog_id = $_GET['id'];

   $query = "SELECT * FROM blog WHERE blog_id = '$blog_id'";
   $result = $database->execute_query($query);

   // Pagination for posts under this blog
   $post_limit = 6;
   $post_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
   if ($post_page < 1) { $post_page = 1; }
   $post_offset = ($post_page - 1) * $post_limit;

   // Total posts count for this blog
   $total_posts_query = "SELECT COUNT(*) AS total FROM post WHERE blog_id = '$blog_id'";
   $total_posts_result = $database->execute_query($total_posts_query);
   $total_posts_row = $total_posts_result ? mysqli_fetch_assoc($total_posts_result) : ['total' => 0];
   $total_posts_pages = ($total_posts_row && isset($total_posts_row['total'])) ? (int)ceil($total_posts_row['total'] / $post_limit) : 0;

   // Fetch limited posts
   $query1 = "SELECT * FROM post WHERE blog_id = '$blog_id' ORDER BY post_id DESC LIMIT $post_offset, $post_limit";
   $result1 = $database->execute_query($query1);

   if ($result && $result->num_rows) {
      $blog = mysqli_fetch_assoc($result);
      $_SESSION['blog'] = $blog;
        ?>
      <div class="container-fluid px-0 hero-wrap mb-3">
        <img class="hero-image" src="Uploads/<?= htmlspecialchars($blog['blog_background_image']) ?>" alt="">
        <div class="hero-overlay"></div>
        <div class="hero-title">
          <h1 class="fw-bold mb-1"><?= htmlspecialchars($blog['blog_title']) ?></h1>
          <p class="mb-0">Latest posts and updates</p>
        </div>
      </div>
      <div class="container content-spacing">
        <div class="d-flex justify-content-between align-items-center">
          <h2 class="fw-bold fs-4 mb-0">Latest Posts</h2>
          <a href="index.php" class="btn btn-sm btn-outline-secondary">Back Home</a>
        </div>
        <div class="row g-3 mt-1">
      <?php
        if($result1 && $result1->num_rows) {
          while($post = mysqli_fetch_assoc($result1)) {        
          ?>
      <div class="col-md-4 py-2">
        <div class="card card-post h-100">
          <img src="Uploads/<?= htmlspecialchars($post['featured_image']) ?>" class="card-img-top img-fluid" alt="...">
          <div class="card-body">
            <b class="card-title d-block mb-1"><?= htmlspecialchars($post['post_title']) ?></b>
            <p class="card-text text-muted mb-2"><?= htmlspecialchars(substr($post['post_description'], 0, 100)) ?>...</p>
            <a href="post.php?post_id=<?= (int)$post['post_id'] ?>" class="btn btn-primary btn-sm">See more</a>
          </div>
        </div>
      </div>
          <?php
        }
          } else { ?>
            <p class="text-muted">No posts found.</p>
          <?php }
      ?>
     </div>
     <!-- Posts Pagination -->
     <?php if ($total_posts_pages > 1) { ?>
     <div class="row mt-2">
       <div class="col-12">
         <nav aria-label="Posts navigation">
           <ul class="pagination justify-content-center">
             <li class="page-item <?= $post_page <= 1 ? 'disabled' : '' ?>">
               <a class="page-link" href="?id=<?= urlencode($blog_id) ?>&page=<?= $post_page - 1 ?>">Previous</a>
             </li>
             <?php for ($i = 1; $i <= $total_posts_pages; $i++) { ?>
               <li class="page-item <?= $post_page == $i ? 'active' : '' ?>">
                 <a class="page-link" href="?id=<?= urlencode($blog_id) ?>&page=<?= $i ?>"><?= $i ?></a>
               </li>
             <?php } ?>
             <li class="page-item <?= $post_page >= $total_posts_pages ? 'disabled' : '' ?>">
               <a class="page-link" href="?id=<?= urlencode($blog_id) ?>&page=<?= $post_page + 1 ?>">Next</a>
             </li>
           </ul>
         </nav>
       </div>
     </div>
     <?php } ?>
      </div>
        <?php
    } else {
        echo "<p style='color:red;'>post not found.</p>";
        
    }
}

else if(isset($_GET['post_id'])) {
   $post_id = (int)$_GET['post_id'];

   $query = "SELECT
            post.*,
            blog.blog_title,
            GROUP_CONCAT(DISTINCT category.category_title SEPARATOR ' ') AS categories
          FROM post
          INNER JOIN blog ON post.blog_id = blog.blog_id
          LEFT JOIN post_category ON post.post_id = post_category.post_id
          LEFT JOIN category ON post_category.category_id = category.category_id
          WHERE post.post_id = $post_id
            AND post.post_status = 'Active'
          GROUP BY post.post_id, blog.blog_title";
   $result2 = $database->execute_query($query);          

   if ($result2 && $result2->num_rows) {
   while($post1 = mysqli_fetch_assoc($result2)) {
      $categories = array_filter(explode(' ', (string)$post1['categories']));
      ?>
         <div class="container my-4 content-spacing">
            <div class="d-flex justify-content-start align-items-center gap-3">
            <span><h6 class="text-muted mb-0"><?= date('d M Y', strtotime($post1['created_at'])) ?></h6></span>  
            <span><h4 class="mb-0"><?= htmlspecialchars($post1['blog_title']) ?></h4></span>
            </div>
         <div class="row g-4 mt-0">
         <div class="col-md-9 col-12">
            <h2 class="fw-bold mt-2 mb-2 text-center text-md-start"><?= htmlspecialchars($post1['post_title']) ?></h2>
            <p class="text-center text-md-start text-muted mb-2"><?= htmlspecialchars($post1['post_summary']) ?></p>
            <img src="Uploads/<?= htmlspecialchars($post1['featured_image']) ?>" alt="Featured Image" class="w-100 img-fluid rounded">
            <div class="mt-3">
              <?php if (!empty($categories)) { foreach($categories as $cat) { ?>
                <span class="badge rounded-pill text-bg-light border badge-category"><?= htmlspecialchars($cat) ?></span>
              <?php } } ?>
            </div>
            <div class="mt-3">
              <p class="mb-0"><?= $post1['post_description'] ?></p>
            </div>
         </div>
         <div class="col-md-3 col-12">
            <div class="card shadow-sm">
              <div class="card-header bg-white">
                <h6 class="mb-0">Categories</h6>
              </div>
              <div class="card-body">
                <p class="mb-0"><?= htmlspecialchars($post1['categories']) ?></p>
              </div>
            </div>
         </div>
         </div>
         <?php if($post1['is_comment_allowed'] == 1) { ?>
         <div class="container my-4 px-0">
  <div class="row">
    <div class="col-md-8 col-12">

      <!-- Heading -->
      <h5 class="mb-3 text-start">Leave a Comment</h5>

      <?php if(!isset($_SESSION['user'])) { ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center">
          <span>Please login to post a comment.</span>
          <a href="login.php" class="btn btn-sm btn-primary">Login</a>
        </div>
      <?php } else { 
        $currentAvatar = !empty($_SESSION['user']['user_image']) ? 'Uploads/'.htmlspecialchars($_SESSION['user']['user_image']) : 'images/img-icon.png';
        $currentName = htmlspecialchars($_SESSION['user']['first_name']);
      ?>

      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="<?= $currentAvatar ?>" width="40" height="40" class="rounded-circle object-fit-cover" alt="avatar">
            <strong><?= $currentName ?></strong>
          </div>

          <!-- Comment Form -->
          <form id="commentForm" action="process.php" method="POST">
            <input type="hidden" name="post_id" value="<?= (int)$post1['post_id'] ?>">

            <!-- Comment Textarea -->
            <div class="mb-2">
              <textarea class="form-control" id="comment" name="comment" rows="3" maxlength="500" placeholder="Share your thoughts..."></textarea>
              <div class="d-flex justify-content-between mt-1">
                <small class="text-muted">Be respectful and stay on topic.</small>
                <small id="charCount" class="text-muted">0/500</small>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="text-start">
              <button type="submit" class="btn btn-primary">Post Comment</button>
            </div>
          </form>
        </div>
      </div>

      <script>
        (function(){
          var ta = document.getElementById('comment');
          if(!ta) return;
          var cc = document.getElementById('charCount');
          var update = function(){
            cc.textContent = (ta.value.length || 0) + '/500';
          };
          ta.addEventListener('input', update);
          update();
        })();
      </script>
      <?php } ?>

    </div>
  </div>
</div>

</div>

<?php
  $query = "SELECT u.first_name , u.user_image, pc.* FROM post_comment pc
  INNER JOIN user u ON pc.user_id = u.user_id
  WHERE pc.post_id = $post_id AND pc.is_active = 'Active' ORDER BY pc.created_at DESC";

  $result = $database->execute_query($query);

  $post_comment = [];
  if ($result && mysqli_num_rows($result) > 0) {
    while($comment = mysqli_fetch_assoc($result)) {
      $post_comment[] = $comment;
    }
  }
?>
<div class="col-md-10 col-12 mx-auto mb-4">
  <div class="card shadow-sm">
    <div class="card-header bg-white">
      <h5 class="mb-0">Recent Comments (<?= count($post_comment) ?>)</h5>
    </div>
    <div class="card-body" style="max-height: 350px; overflow-y: auto;">
      <?php if (count($post_comment) === 0) { ?>
        <p class="text-muted mb-0">No comments yet. Be the first to comment!</p>
      <?php } else { ?>
        <ul class="list-unstyled mb-0">
          <?php foreach($post_comment as $comments) { 
            $avatar = !empty($comments['user_image']) ? 'Uploads/'.htmlspecialchars($comments['user_image']) : 'images/img-icon.png';
          ?>
            <li class="d-flex align-items-start gap-3 py-2 border-bottom">
              <img src="<?= $avatar ?>" width="48" height="48" class="rounded-circle object-fit-cover" alt="avatar">
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <strong><?= htmlspecialchars($comments['first_name']) ?></strong>
                  <small class="text-muted"><?= date('d M Y', strtotime($comments['created_at'])) ?></small>
                </div>
                <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($comments['comment'])) ?></p>
              </div>
            </li>
          <?php } ?>
        </ul>
      <?php } ?>
    </div>
  </div>
</div>
<?php } ?>
<!-- content wrapper ends -->
<?php
   }
}

}

    General::site_footer();
 ?>
