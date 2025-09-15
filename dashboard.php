<?php
   require_once("general.php");
   require_once("database.php");
   
    General::session_maintainance(2);

   $query = "SELECT COUNT(*) as total_user FROM user";
   $result = $database->execute_query($query);

   $query1 = "SELECT COUNT(*) as pending_user FROM user WHERE is_approved = 'pending'";
   $result1 = $database->execute_query($query1);

   $query2 = "SELECT COUNT(*) as approved_user FROM user WHERE is_approved = 'approved' AND role_id = 2";
   $result2 = $database->execute_query($query2);

   $query3 = "SELECT COUNT(*) as total_posts FROM post";
   $result3 = $database->execute_query($query3);
   General::site_header();
?>
   <div class="container-fluid">
    <div class="row h-100">
     <div class="flex-shrink-0 p-3 col-md-2 col-sm-12 dashboard border-end border-1 shadow">
     <a href="/" class="d-flex align-items-center pb-3 my-3 link-body-emphasis text-decoration-none border-bottom"><span class="fs-3 text-center mx-auto fw-semibold">Dashboard</span></a>
<ul class="list-unstyled ps-0"> 
        <li class="mb-1"> 
            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapsed" data-bs-target="#user-collapse" aria-expanded="false">Users
            </button>
 <div class="collapsed" id="user-collapse">
    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
      <li><a onclick="all_user();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">All users</a></li>
      <li><a onclick="add_user();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Add user</a></li>
      <li><a onclick="pending_user();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Pending users</a></li>
      <li><a onclick="approved_user();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Approved users</a></li>
      <li><a onclick="user_feedback();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">User's Feedback</a></li>
    </ul> 
  </div>
    </li> 
    <li class="mb-1"> 
    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#blog-collapse" aria-expanded="false">Blogs</button>
  <div class="collapse" id="blog-collapse">
    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
      <li><a onclick="add_blog()" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Add Blog</a><li>
      <li><a onclick="all_blog()" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">All Blogs</a></li>
      <!-- <li><a onclick="inactive_catgory();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Inactive categories</a></li> -->
    </ul>
  </div>
    </li>
    <li class="mb-1"> 
        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#category-collapse" aria-expanded="false">Categories
       </button>
 <div class="collapse" id="category-collapse">
     <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
         <li><a onclick="add_category()" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Add category</a><li>
          <li><a onclick="all_category()" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">All Categories</a></li>
         </ul>
         </div>
          </li>
  <li class="mb-1">
    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#post-collapse" aria-expanded="false">Posts</button>
   <div class="collapse" id="post-collapse">
      <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
        <li><a onclick="all_post();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">All posts</a></li>
        <li><a onclick="add_post();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Add Post</a></li>
        <li><a onclick="post_attachment();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">Post Attachments</a></li>
        <li><a onclick="all_comment();" class="link-body-emphasis btn d-inline-flex text-decoration-none rounded">All comments</a></li>
      </ul> 
    </div>
  </li> 
</ul> 
     </div>
     <div class="col-md-10 col-sm-12 my-3">
        <div class="row mb-4">
         <div class="col-md-3">
         <div class="card text-white bg-primary mb-3 shadow">
           <div class="card-body">
        <?php
          if($result->num_rows){
            ?>
            <h5 class="card-title">Total Users</h5>
            <?php
            while($data = mysqli_fetch_assoc($result)){
              ?>
               <p class="card-text fs-4 fw-bold"><?php echo $data['total_user']?></p>
              <?php
            }
          }
        ?>
           </div>
         </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success mb-3 shadow">
        <div class="card-body">
        <?php
          if($result2->num_rows){
            ?>
            <h5 class="card-title">Approved Users</h5>
            <?php
            while($data = mysqli_fetch_assoc($result2)){
              ?>
               <p class="card-text fs-4 fw-bold"><?php echo $data['approved_user']?></p>
              <?php
            }
          }
        ?>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning mb-3 shadow">
        <div class="card-body">
        <?php
          if($result1->num_rows){
            ?>
            <h5 class="card-title">Pending Users</h5>
            <?php
            while($data = mysqli_fetch_assoc($result1)){
              ?>
               <p class="card-text fs-4 fw-bold"><?php echo $data['pending_user']?></p>
              <?php
            }
          }
        ?>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger mb-3 shadow">
        <div class="card-body">
        <?php
          if($result1->num_rows){
            ?>
            <h5 class="card-title">Total Posts</h5>
            <?php
            while($data = mysqli_fetch_assoc($result3)){
              ?>
               <p class="card-text fs-4 fw-bold"><?php echo $data['total_posts']?></p>
              <?php
            }
          }
        ?>
        </div>
      </div>
    </div>
   </div>
      <div id="All">
        <?php if(isset($_GET['msg']) && $_GET['color']) {?>
        <div class="alert alert-success text-center w-75 mx-auto" role="alert" style="color: <?php echo $_GET['color']?>"><?php echo $_GET['msg']?></div>
        <?php }?>
        <?php
    $query = "SELECT * FROM user WHERE user_id != '".$_SESSION['user']['user_id']."' ";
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
                <td><?php echo $row['role_id']?></td>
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
   } ?>
      </div>
   </div>
   </div>
   </div>
<?php
   General::site_footer();
?>