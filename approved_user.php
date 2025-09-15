<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT * FROM user Where role_id = 2 && is_approved = 'Approved'";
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
            </tr>
        </tbody>
       <?php
      }
    ?>

</div> 
    <?php
   } else {
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>No Approved User<p/>";
    
   }
?>
    