<?php
   require_once("general.php");
   require_once("database.php");

   General::session_maintainance(2);

   $query = "SELECT * FROM user_feedback ORDER BY feedback_id DESC";
   $result = $database->execute_query($query);

   if($result->num_rows) {
    ?>
    <div class="container shadow rounded">
    <div>
        <h2 class="text-center pt-3">User Feedback</h2>
    </div>
        <table id="example" class="table table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Feedback</th>
            </tr>
        </thead>
    <?php
      while($row = mysqli_fetch_assoc($result)){
         
       ?>
            <tr>
                <td><?= $row['user_id']? $row['user_id'] : 'unknown' ?></td> 
                <td><?= $row['user_name']?></td> 
                <td><?= $row['user_email']?></td> 
                <td><?= $row['feedback']?></td> 
            </tr>
       <?php
      }
    ?>
        </table>
</div> 
    <?php
   } else {
        echo "<p style='border: 1px solid red; color: red; margin-left: 13%; text-align: center; border-radius: 10px; font-size: 15px; padding: 10px; width: 70%; background-color: #F8D7DA; '>No Feedback<p/>";
    }
?>
    