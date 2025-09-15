 <?php  
     require_once("general.php");   
     require_once("database.php");

     General::session_maintainance(2);

      $query  = "SELECT * FROM blog WHERE user_id = '".$_SESSION['user']['user_id']."'";
      $result = $database->execute_query($query);

      $query1  = "SELECT * FROM category";
      $result1 = $database->execute_query($query1);
 ?>
  
<div class="card mx-auto shadow-sm">
  <div class="card-header bg-primary text-white">
    <h4 class="mb-0 text-center">Add New Post</h4>
  </div>
  <div class="card-body">
    <form action="process.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" name="post_title" placeholder="Enter post title" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Blog</label>
        <select class="form-select" name="blog_id" required>
          <option selected disabled>Select Blog</option>
          <?php while($row = mysqli_fetch_assoc($result)) { ?>
          <option value="<?= $row['blog_id'] ?>"><?= $row['blog_title'] ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-3">
          <label for="category" class="form-label">Category</label>
          <select multiple name="category[]" id="category_id" class="filter-multi-select">
            <?php while($row = mysqli_fetch_assoc($result1)) { ?>
          <option value="<?= $row['category_id'] ?>"><?= $row['category_title'] ?></option>
          <?php } ?>
          </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Summary</label>
        <textarea class="form-control" rows="5" name="summary" placeholder="Write something..." required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" rows="5" name="description" placeholder="Write something..." required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Upload Image</label>
        <input type="file" name="postImage" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Post Attachment Title</label>
        <input type="text" class="form-control" name="title" placeholder="Enter post title">
      </div>
      <div class="mb-3">
        <label class="form-label">Post Attachment</label>
        <input type="file" name="attachment[]" class="form-control" multiple>
      </div>
      <div class="mb-3">
      <label class="form-label" for="allowComments">Allow Comments</label>
        <select class="form-select" id="comment_allow" name="is_comment_allowed">
         <option selected disabled>Select Comment Allow</option>
         <option value="0">No</option>
         <option value="1">Yes</option>
       </select>
      </div>
      <div class="d-flex justify-content-center">
      <button type="submit" name="post" class="btn btn-primary text-center">Submit Post</button>
      </div>
    </form>
  </div>
</div>
