<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT * FROM user Where role_id = 2 && is_approved = 'Pending'";
   $result = $database->execute_query($query);

   if($result->num_rows) {
    ?>
      <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">Pending Users</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Is Approved</th>
                <th>Action</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
       ?>
        <tbody>
            <tr>
                <td><?php echo $row['first_name'];?></td>
                <td><?php echo $row['last_name'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['is_approved'];?></td>
                  <td>
                <?php if($row['is_approved'] != 'Approved') { ?>
                <a href="action.php?id=<?php echo $row['user_id']; ?>&is_approved=Approved&email=<?php echo $row['email'] ?>" class="btn btn-sm btn-success mt-1">Approve</a>
                <?php } ?>
                <?php if($row['is_approved'] != 'Rejected') { ?>
                    <a href="action.php?id=<?php echo $row['user_id']; ?>&is_approved=Rejected&email=<?php echo $row['email'] ?>" class="btn btn-sm btn-danger mt-1">Reject</a>
                <?php } ?>
                </td>
            </tr>
        </tbody>
       <?php
      }
    ?>

</div> 
    <?php
   } else {
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>No Pending User<p/>";
    
   }
?>
    