<?php
  require_once("general.php");
  require_once("database.php");

  General::session_maintainance(2);

  $id = $_GET['id'];
  
  $query = "SELECT * FROM user WHERE user_id = '".$id."'";
  $data = mysqli_fetch_assoc($database->execute_query($query));

   
  $query = "SELECT * FROM role";
  $result = $database->execute_query($query);
?>
<div class="container">
    <div class="row my-4">
      <div>
        <h2 class="text-center pt-3">Update Users</h2>
      </div>
      <div class="col-12 border rounded shadow w-75 mx-auto py-3">
        <form action="process.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="user_id" value="<?= $id ?>">
          <div class="mb-3">
            <label class="form-label">Role Type</label>
            <select class="form-select" name="role_id" required>
              <option selected disabled>Select Role_Type</option>
              <?php while($role = mysqli_fetch_assoc($result)) { ?>
              <option value="<?= $role['role_id'] ?>"><?= $role['role_type'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">First Name</label>
            <input type="text" class="form-control" name="first_name" id="first_name" value="<?= $data['first_name'] ?>" aria-describedby="firstnameHelp">
          </div>
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Last Name</label>
            <input type="text" class="form-control" name="last_name" id="last_name" value="<?= $data['last_name'] ?>" aria-describedby="lastnameHelp">              
          </div>
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" class="form-control" name="email" id="email" value="<?= $data['email'] ?>" aria-describedby="emailHelp">                 
          </div>
          <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password">                 
          </div>
          <div class="mb-3">
            <label for="genderSelect" class="form-label">Gender</label>
            <select class="form-select" id="gender" name="gender" value="<?= $data['gender']?>">
              <option selected disabled>Select your gender</option>
              <option value="male">Male</option>
              <option value="female">Female</option>    
            </select>      
          </div>
          <div class="mb-3">
            <label for="dob" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob" value="<?= $data['date_of_birth']?>">           
          </div>
          <div class="mb-3">
            <label for="userImage" class="form-label">Upload Profile Picture</label>
            <input class="form-control" type="file" id="userImage" name="user_image">            
          </div>
          <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea rows="1" columns="30" class="form-control" name="address" id="address"><?= $data['address'] ?></textarea>   
          </div>
            <button type="submit" name="update_user" class="btn btn-primary mb-2 w-100">Update</button>
        </form>
      </div>
    </div>
</div>