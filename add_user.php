 <?php  
     require_once("general.php");
     require_once("database.php");
 
     General::session_maintainance(2);
      
      $query = "SELECT * FROM role";
      $result = $database->execute_query($query);
 ?>
<div class="card mx-auto shadow-sm">
    <div class="card-header bg-primary text-white">
    <h4 class="mb-0 text-center">Add New User</h4>
    </div>
    <form class="p-3" action="process.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Role Type</label>
      <select class="form-select" name="role_id" required>
        <option selected disabled>Select Role_Type</option>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <option value="<?= $row['role_id'] ?>"><?= $row['role_type'] ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">First Name</label>
        <input type="text" class="form-control" id="first_name" name="first_name" aria-describedby="firstnameHelp">
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Last Name</label>
        <input type="text" class="form-control" id="last_name" name="last_name" aria-describedby="lastnameHelp">
      </div>
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
      </div>
      <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" aria-describedby="passwordHelp">
      </div>
      <div class="mb-3">
       <label for="genderSelect" class="form-label">Gender</label>
       <select class="form-select" id="genderSelect" name="gender">
        <option selected disabled>Select your gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
       </select>
     </div>
     <div class="mb-3">
       <label for="dob" class="form-label">Date of Birth</label>
       <input type="date" class="form-control" id="dob" name="dob">
     </div>
     <div class="mb-3">
       <label for="userImage" class="form-label">Upload Profile Picture</label>
       <input class="form-control" type="file" id="userImage" name="user_image">
     </div>
     <div class="mb-3">
       <label for="address" class="form-label">Address</label>
       <textarea rows="1" columns="30" class="form-control" id="address" name="address" placeholder="Enter your address"></textarea>
     </div>
      <button type="submit" name="add_user" class="btn btn-primary mb-2 w-100">Register</button>
    </form>
</div>