<?php
  require_once("general.php");
  require_once("database.php");

  General::session_maintainance(2);

  $cat_id = $_GET['id'];

  $query = "SELECT * FROM category WHERE category_id = $cat_id";

  $result = $database->execute_query($query);

  $cate = mysqli_fetch_assoc($result);
?>

<div class="card mx-auto shadow-sm">
    <div class="card-header bg-primary text-white">
    <h4 class="mb-0 text-center">Update Category</h4>
    </div>
    <form class="p-3" action="process.php" method="POST">
        <input type="hidden" name="cat_id" value="<?= $cate['category_id']?>">
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="<?= $cate['category_title']?>" aria-describedby="titleHelp">
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Category Desciption</label>
        <textarea rows="4" columns="40" class="form-control" id="cate_des" name="cate_des"  aria-describedby="cate_desHelp"><?= $cate['category_description']?></textarea>
      </div>
      <button type="submit" name="update_category" class="btn btn-primary mb-2 w-100">Update Category</button>
    </form>
</div>