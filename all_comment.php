<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT   post.post_title, post_comment.*, user.email FROM post_comment
          INNER JOIN post ON post.post_id = post_comment.post_id
          INNER JOIN user ON user.user_id = post_comment.user_id
          ORDER BY post.post_id DESC";

   $result = $database->execute_query($query);

   if($result->num_rows) {
    ?>
    <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">All Comments</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Post Title</th>
                <th>Email</th>
                <th>Comments</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
       ?>
            <tr>
                <td><?php echo $row['post_title'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['comment'];?></td>
                <td><button class="btn btn-success btn-sm <?= $row['is_active'] == 'Active' ? 'btn-success' : 'btn-danger' ?>"><?= $row['is_active'] ?></button></td>
                <td>
                  	<?php if($row['is_active'] == 'InActive'){ ?>
				    <a href="action.php?id=<?php echo $row['post_comment_id']; ?>&is_active=Active">
				    	<button id="Active" class="bg-info border-0 rounded py-1 text-white">Active</button>
				    </a>
			        <?php } 
			        else {?>
				    <a href="action.php?id=<?php echo $row['post_comment_id']; ?>&is_active=InActive">
					    <button id="InActive" class="bg-info border-0 rounded py-1 text-white">InActive</button>
				    </a>
				    <?php } ?>
                </td> 
            </tr>
       <?php
      }
    ?>
</div> 
    <?php
   } else {
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>Not Comments Added<p/>";
    }
?>