<?php   
   require_once("general.php"); 
   General::site_header();

   ?>
     <div class="container">
        <div class="row my-4">
            <div class="col-12 border rounded shadow w-75 mx-auto py-3">
            <form action="process.php" method="POST" enctype="multipart/form-data" onsubmit="return client_side_validation()">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="first_name" id="first_name" value="<?= $first_name??""; ?>" aria-describedby="firstnameHelp">
                <span class="text-danger" id="first_name_msg"><?= $first_name_msg??""; ?></span>
              </div>
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="last_name" id="last_name" value="<?= $last_name??""; ?>" aria-describedby="lastnameHelp">
                <span class="text-danger" id="last_name_msg"><?= $last_name_msg??""; ?></span>
              </div>
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address <span class="text-danger">*</span></label>
                <input type="email" class="form-control" onblur="email_check()" name="email" id="email" value="<?= $email??""; ?>" aria-describedby="emailHelp">
                <span class="text-danger" id="email_msg"><?= $email_msg??""; ?></span>
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" id="password" value="<?= $password??""; ?>">
                <span class="text-danger" id="password_msg"><?= $password_msg??""; ?></span>
              </div>
              <div class="mb-3">
               <label for="genderSelect" class="form-label">Gender <span class="text-danger">*</span></label>
               <select class="form-select" id="gender" name="gender" value="<?= $gender??""; ?>">
                 <option selected disabled>Select your gender</option>
                 <option value="male">Male</option>
                 <option value="female">Female</option>    
               </select>
               <span class="text-danger" id="gender_msg"><?= $gender_msg??""; ?></span>
             </div>
             <div class="mb-3">
               <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
               <input type="date" class="form-control" id="dob" name="dob" value="<?= $dob??""; ?>">
               <span class="text-danger" id="dob_msg"><?= $dob_msg??""; ?></span>
               <script>
                 (function(){
                   var dob = document.getElementById('dob');
                   if(!dob) return;
                   var d = new Date();
                   d.setFullYear(d.getFullYear() - 14);
                   var yyyy = d.getFullYear();
                   var mm = String(d.getMonth() + 1).padStart(2, '0');
                   var dd = String(d.getDate()).padStart(2, '0');
                   dob.setAttribute('max', yyyy + '-' + mm + '-' + dd);
                 })();
               </script>
             </div>
             <div class="mb-3">
               <label for="userImage" class="form-label">Upload Profile Picture <span class="text-danger">*</span></label>
               <input class="form-control" type="file" id="userImage" name="user_image" value="<?= $user_image??""; ?>">
               <span class="text-danger" id="profile_msg"><?= $image_msg??""; ?></span>
             </div>
             <div class="mb-3">
               <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
               <textarea rows="1" columns="30" class="form-control" name="address" id="address" value="<?= $address??""; ?>" placeholder="Enter your address"></textarea>
               <span class="text-danger" id="address_msg"><?= $address_msg??""; ?></span>
             </div>
              <button type="submit" name="register" class="btn btn-primary mb-2 w-100">Register</button>
            </form>
            <div class="col-12 text-center mt-4">
          <p>Already have an account click <a href="login.php" class="text-decoration-none">Here</a> to login</p>
            </div>
            </div>
        </div>
     </div>
   <?php
   General::site_footer();
?>