<?php
   require_once("general.php");
   General::session_maintainance(2);
?>
<div class="card mx-auto shadow-sm">
    <div class="card-header bg-primary text-white">
    <h4 class="mb-0 text-center">Add New Category</h4>
    </div>
    <form class="p-3" action="process.php" method="POST">
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" aria-describedby="titleHelp">
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Category Desciption</label>
        <textarea rows="4" columns="40" class="form-control" id="cate_des" name="cate_des" aria-describedby="cate_desHelp"></textarea>
      </div>
      <button type="submit" name="submit_category" class="btn btn-primary mb-2 w-100">Submit Category</button>
    </form>
</div>