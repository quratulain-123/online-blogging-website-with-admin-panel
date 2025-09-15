<?php
   require_once("general.php");
   General::session_maintainance(2);
?>
<div class="card mx-auto shadow-sm">
    <div class="card-header bg-primary text-white">
    <h4 class="mb-0 text-center">Add New Blog</h4>
    </div>
    <form class="p-3" action="process.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title"  aria-describedby="titleHelp">
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Post per page</label>
        <input type="text" class="form-control" id="post_per_page" name="post_per_page"  aria-describedby="postperpageHelp">
      </div>
     <div class="mb-3">
       <label for="userImage" class="form-label">Upload Profile Picture</label>
       <input class="form-control" type="file" id="blogImage" name="blog_image">
     </div>
      <button type="submit" name="submit_blog"  class="btn btn-primary mb-2 w-100">Submit Blog</button>
    </form>
</div>