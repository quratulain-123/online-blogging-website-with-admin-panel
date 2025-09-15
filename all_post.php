<?php
    require_once("general.php");
    require_once("database.php");

    General::session_maintainance(2);

   $query = "SELECT 
            post.*, 
            blog.blog_title, 
            GROUP_CONCAT(c.category_title SEPARATOR ', ') AS categories
          FROM post 
          INNER JOIN blog ON blog.blog_id = post.blog_id 
          INNER JOIN post_category ON post.post_id = post_category.post_id
          INNER JOIN category c ON post_category.category_id = c.category_id
          INNER JOIN user u ON u.user_id = blog.user_id
          GROUP BY post.post_id
          ORDER BY post.post_id DESC";

     
   $result = $database->execute_query($query);

    if($result->num_rows) {
    ?>
    <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">All Posts</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Summary</th>
                <th>Description</th>
                <th>Categories</th>
                <th>Status</th>
                <th>Action</th>
                <th>Comment Allowed</th>
                <th>Update</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
        $_SESSION['post'] = $row;
       ?>
            <tr>
                <td><?php echo htmlspecialchars($row['post_title']);?></td>
                <td><?php echo substr($row['post_summary'], 0, 50)?>...</td>
                <td><?php echo substr($row['post_description'], 0, 50)?>...</td>
                <td><?php echo htmlspecialchars($row['categories']); ?></td>
                <td><button class="btn btn-success btn-sm <?= $row['post_status'] == 'Active' ? 'btn-success' : 'btn-danger' ?>"><?= $row['post_status'] ?></button></td>
                <td>
                  	<?php if($row['post_status'] == 'InActive'){ ?>
				    <a href="action.php?id=<?php echo $row['post_id']; ?>&post_status=Active  ">
				    <button id="Abtn" class="bg-info border-0 rounded py-1 text-white">Active</button>
				    </a>
			        <?php } 
			        else {?>
				    <a href="action.php?id=<?php echo $row['post_id']; ?>&post_status=InActive ">
					<button id="Dbtn" class="bg-info border-0 rounded py-1 text-white">InActive</button>
				    </a>
				    <?php } ?>
                </td>
                <td><?php echo $row['is_comment_allowed'] == 1 ? 'Yes' : 'No';?></td>
                <td>
                <a onclick="edit_post(<?php echo $row['post_id']; ?>);" class="btn btn-sm btn-primary">Update</a>
                </td>
            </tr>
       <?php
      }
    ?>

</div> 
    <?php
    } else {
         ?>
         <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">All Posts</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Summary</th>
                <th>Description</th>
                <th>Categories</th>
                <th>Status</th>
                <th>Action</th>
                <th>Comment Allowed</th>
                <th>Update</th>
            </tr>
        </thead>
         <?php
    }
?>
    