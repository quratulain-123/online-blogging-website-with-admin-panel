<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT * FROM category ORDER BY category_id DESC";
   $result = $database->execute_query($query);

   if($result->num_rows) {
    ?>
    <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">All Categories</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Category Title</th>
                <th>Category Description</th>
                <th>Update</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
       ?>
            <tr>
                <td><?php echo $row['category_title'];?></td>
                <td><?php echo $row['category_description'];?></td>
                <td>
                <a onclick="edit_category(<?php echo $row['category_id'];?>);" class="btn btn-sm btn-primary">Update</a>
                </td>
                <td><button class="btn btn-success btn-sm <?= $row['category_status'] == 'Active' ? 'btn-success' : 'btn-danger' ?>"><?= $row['category_status'] ?></button></td>
                <td>
                  	<?php if($row['category_status'] == 'InActive'){ ?>
				    <a href="action.php?id=<?php echo $row['category_id']; ?>&category_status=Active">
				    	<button id="Active" class="bg-info border-0 rounded py-1 text-white">Active</button>
				    </a>
			        <?php } 
			        else {?>
				    <a href="action.php?id=<?php echo $row['category_id']; ?>&category_status=InActive">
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
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>Categories Not Added<p/>";
    }
?>