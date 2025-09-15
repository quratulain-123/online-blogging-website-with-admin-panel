<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT * FROM blog WHERE user_id = '".$_SESSION['user']['user_id']."' ORDER BY blog_id DESC";
   $result = $database->execute_query($query);

   if($result->num_rows) {
    ?>
    <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">All Blogs</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Blog Title</th>
                <th>PostPerPage</th>
                <th>Edit Blog</th>
                <th>Blog Status</th>
                <th>Action</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
        $_SESSION['blog'] = $row;
       ?>
            <tr>
                <td><?php echo $row['blog_title'];?></td>
                <td><?php echo $row['post_per_page'];?></td>
                <td>
                <a onclick="edit_blog(<?php echo $row['blog_id'];?>);" class="btn btn-sm btn-primary">Update</a>
                </td>
                <td><button class="btn btn-success btn-sm <?= $row['blog_status'] == 'Active' ? 'btn-success' : 'btn-danger' ?>"><?= $row['blog_status'] ?></button></td>
                <td>
                  	<?php if($row['blog_status'] == 'InActive'){ ?>
				    <a href="action.php?id=<?php echo $row['blog_id']; ?>&blog_status=Active">
				    	<button id="Abtn" class="bg-info border-0 rounded py-1 text-white">Active</button>
				    </a>
			        <?php } 
			        else {?>
				    <a href="action.php?id=<?php echo $row['blog_id']; ?>&blog_status=InActive">
					<button id="Dbtn" class="bg-info border-0 rounded py-1 text-white">InActive</button>
				    </a>
				    <?php } ?>
                </td>  
            </tr>
       <?php
      }
    ?>
        </table>
</div> 
    <?php
   } else {
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>Blogs Not Added<p/>";
    }
?>
    