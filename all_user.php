<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT * FROM user WHERE user_id != '".$_SESSION['user']['user_id']."' ORDER BY user_id DESC";
   $result = $database->execute_query($query);

   if($result->num_rows) {
    ?>
    <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">All Users</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Role</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Is Approved</th>
                <th>Update</th>
                <th>Is Active</th>
                <th>Action</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
    ?>
            <tr>
                <td><?php echo $row['role_id'] == 1 ? 'Admin' : 'User';?></td>
                <td><?php echo $row['first_name'];?></td>
                <td><?php echo $row['last_name'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['is_approved'];?></td>
                <td>
                <a onclick="edit_user(<?php echo $row['user_id']; ?>);" class="btn btn-sm btn-primary">Update</a>
                </td>
                <td><button class="btn btn-success btn-sm <?= $row['is_active'] == 'Active' ? 'btn-success' : 'btn-danger' ?>"><?= $row['is_active'] ?></button></td>
                <td>
                  	<?php if($row['is_active'] == 'InActive'){ ?>
				    <a href="action.php?id=<?php echo $row['user_id']; ?>&is_active=Active&email=<?php echo $row['email'] ?>  ">
				    <button id="Abtn" class="bg-info border-0 rounded py-1 text-white">Active</button>
				    </a>
			        <?php } 
			        else {?>
				    <a href="action.php?id=<?php echo $row['user_id']; ?>&is_active=InActive&email=<?php echo $row['email'] ?>">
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
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>User Not Found<p/>";
    }
?>
    