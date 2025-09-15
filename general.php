<?php
    session_start();
    require_once("database.php");

    class General{

    public static function site_header() {
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>WriteSphere</title>
      <link rel="icon" type="image/png" href="images/img-icon.png">
         <!-- Bootstrap CSS (optional) -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Modern Font -->
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  
      <!-- Filter Multi Select CSS -->
      <link rel="stylesheet" href="dist/filter_multi_select.css" />
     
      <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
      <link rel="stylesheet" href="sidebars/sidebars.css">
      <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css"> -->
      <link rel="stylesheet" href="https://cdn.datatables.net/2.3.0/css/dataTables.bootstrap5.css">
      <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
      <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script> -->
      <script src="https://cdn.datatables.net/2.3.0/js/dataTables.js"></script>
      <script src="https://cdn.datatables.net/2.3.0/js/dataTables.bootstrap5.js"></script>
      <script src="client_side_validation.js"></script>

      <style>
        :root{
          --ws-primary: #0d6efd;
          --ws-primary-600: #0b5ed7;
          --ws-accent: #d16ba5;
          --ws-accent-2: #86a8e7;
          --ws-bg: #f7f8fa;
          --ws-card: #ffffff;
          --ws-text: #1f2937;
          --ws-border: rgba(0,0,0,.06);
        }
        :root[data-theme="dark"]{
          --ws-primary: #60a5fa;
          --ws-primary-600: #3b82f6;
          --ws-accent: #f472b6;
          --ws-accent-2: #93c5fd;
          --ws-bg: #0b1220;
          --ws-card: #0f172a;
          --ws-text: #e5e7eb;
          --ws-border: rgba(255,255,255,.08);
        }
        html, body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Liberation Sans', sans-serif; color: var(--ws-text); background: var(--ws-bg); }

        /* Global responsive media */
        img, video, iframe { max-width: 100%; height: auto; }
        .img { height: 40rem; object-fit: cover; }
        .dashboard{ height: 70rem; }
        /* Make wide tables scroll on small screens */
        @media (max-width: 767.98px) {
          .table-responsive, .dataTable, table { display: block; width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        }
        /* Improve default spacing for mobile */
        .container, .container-fluid { padding-left: 12px; padding-right: 12px; }
        @media (min-width: 992px) { .container, .container-fluid { padding-left: 16px; padding-right: 16px; } }

        /* Attractive UI theme */
        .btn, .form-control { border-radius: .6rem; }
        .btn-primary { background: linear-gradient(135deg, var(--ws-primary), var(--ws-primary-600)); border: none; }
        .btn-primary:hover { filter: brightness(0.95); }
        .btn-outline-secondary { border-radius: .6rem; }

        .card { background: var(--ws-card); border: 1px solid var(--ws-border); box-shadow: 0 6px 18px rgba(0,0,0,.06); }
        .card-header { background: var(--ws-card); border-bottom: 1px solid var(--ws-border); }

        .navbar { backdrop-filter: saturate(120%) blur(4px); }
        .navbar .container-fluid { background: linear-gradient(135deg, rgba(209,107,165,.08), rgba(134,168,231,.08)); border-radius: 12px; }
        .navbar a.nav-link:hover { color: var(--ws-primary) !important; }
        .navbar .btn.bg-dark { border-radius: .6rem; }
        .navbar-brand, .navbar a.text-decoration-none { font-weight: 700; }

        /* Footer */
        .bg-dark { background: linear-gradient(180deg, #1e293b, #0f172a) !important; }
        .bg-dark p { opacity: .9; }
      </style>
      <script>

               // Add Post
            function add_post() {
              let ajax_request = null;
          
              if (window.XMLHttpRequest) {
                ajax_request = new XMLHttpRequest();
              } else {
                ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
              }
          
              ajax_request.onreadystatechange = function () {
                if (ajax_request.readyState == 4 && ajax_request.status == 200) {
                   document.getElementById("All").innerHTML = ajax_request.responseText;
                   $(document).ready(function() {
                   $('#category_id').filterMultiSelect();
                 });
                }
              }
          
              ajax_request.open("GET", "add_post.php");
              ajax_request.send();
            }
              // Add Post
 
             //  Add User
            function add_user() {
              let ajax_request = null;
          
              if (window.XMLHttpRequest) {
                ajax_request = new XMLHttpRequest();
              } else {
                ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
              }
          
              ajax_request.onreadystatechange = function () {
                if (ajax_request.readyState == 4 && ajax_request.status == 200) {
                  document.getElementById("All").innerHTML = ajax_request.responseText;
                }
              }
          
              ajax_request.open("GET", "add_user.php");
              ajax_request.send();
            }
            //  Add User

           //  All User
            function all_user() {
              let ajax_request = null;
          
              if (window.XMLHttpRequest) {
                ajax_request = new XMLHttpRequest();
              } else {
                ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
              }
          
              ajax_request.onreadystatechange = function () {
                if (ajax_request.readyState == 4 && ajax_request.status == 200) {
                  document.getElementById("All").innerHTML = ajax_request.responseText;
                  new DataTable("#example");
                }
              }
          
              ajax_request.open("GET", "all_user.php");
              ajax_request.send();
            }
           //  All User
           
           // Add Blog
       function add_blog() {
         let ajax_request = null;
     
         if (window.XMLHttpRequest) {
           ajax_request = new XMLHttpRequest();
         } else {
           ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
         }
     
         ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
           document.getElementById("All").innerHTML = ajax_request.responseText;
            
         }
         }
     
         ajax_request.open("Get", "add_blog.php");
         ajax_request.send();
       }
     //  Add Blog

     // All Blogs
           function all_blog() {
             let ajax_request = null;
          
             if (window.XMLHttpRequest) {
                ajax_request = new XMLHttpRequest();
             } else {
                ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
             }
          
             ajax_request.onreadystatechange = function () {
               if (ajax_request.readyState == 4 && ajax_request.status == 200) {
                  document.getElementById("All").innerHTML = ajax_request.responseText;
                  new DataTable("#example");
               }
             } 
          
             ajax_request.open("GET", "all_blog.php");
             ajax_request.send();
           }
     // All Blogs

     //Update Blog
     function edit_blog(id) {
       let ajax_request = null;
     
       if(window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
         }
       }  
       
           ajax_request.open("POST", "update_blog.php?id=" + id);
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     }
     //Update Blog

     // Add Category
       function add_category() {
        let ajax_request = null;
     
        if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
        } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
        }
     
        ajax_request.onreadystatechange = function () {
          if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
          }
        }
     
        ajax_request.open("POST", "add_category.php");
        ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
        ajax_request.send();
      }
        
     // Add Category

     // All Category
            function all_category() {
              let ajax_request = null;
          
              if (window.XMLHttpRequest) {
                ajax_request = new XMLHttpRequest();
              } else {
                ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
              }
          
              ajax_request.onreadystatechange = function () {
                if (ajax_request.readyState == 4 && ajax_request.status == 200) {
                  document.getElementById("All").innerHTML = ajax_request.responseText;
                }
              }
          
              ajax_request.open("GET", "all_category.php");
              ajax_request.send();
            }
     // All Category

     // Update Category
     function edit_category(id) {
       let ajax_request = null;
     
       if(window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
         }
       }  
       
           ajax_request.open("POST", "update_category.php?id=" + id);
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     }
     // Update Category

     //  Pending User
     function pending_user() {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
            new DataTable("#example");
         }
       }  
       
           ajax_request.open("POST", "pending_user.php");
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     }  
     //  Pending User
   
     //  Approved User
     function approved_user() {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
            new DataTable("#example");
         }
       }  
       
           ajax_request.open("POST", "approved_user.php");
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     }  
     //  Approved User

     // All Post
     function all_post() {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
            new DataTable("#example");
         }
       }  
       
           ajax_request.open("POST", "all_post.php");
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     } 
     //All Post

     // Edit Post
     function edit_post(id) {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
             $(document).ready(function() {
                   $('#category_id').filterMultiSelect();
                 });
         }
       }  
       
           ajax_request.open("POST", "update_post.php?id=" + id);
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     } 
     //Edit Post

     //Edit user
     function edit_user(id) {
       var ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
         }
       }  
       
           ajax_request.open("GET", "update_user.php?id=" + id);
           ajax_request.send();
         
     } 
     //Edit user

     //User Feedback
     function user_feedback() {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
            new DataTable("#example");
         }
       }  
       
           ajax_request.open("POST", "user_feedback.php");
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     } 
     //User Feedback

     function follow_blog(id) {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
         }
       }  
       
           ajax_request.open("GET", "follow_blog.php?id=" + id);
           ajax_request.send();
         
     } 
     //Follow Blog
    function follow_blog(id) {
      const button = document.getElementById("follow-btn-" + id);
      
      const action = button.innerText.trim().toLowerCase() === "follow" ? "follow" : "unfollow";
    
      let ajax = new XMLHttpRequest();
      ajax.onreadystatechange = function () {
        if (ajax.readyState == 4 && ajax.status == 200) {
          const response = ajax.responseText.trim();
          if (response === "followed") {
            button.innerText = "Unfollow";
            button.classList.remove("btn-primary");
            button.classList.add("btn-danger");
          } else if (response === "unfollowed") {
            button.innerText = "Follow";
            button.classList.remove("btn-danger");
            button.classList.add("btn-primary");
          }
        }
      };
 
       ajax.open("GET", "follow_blog.php?id=" + id + "&action=" + action);
       ajax.send();
     }
     //Follow Blog

     //All Comments
     function all_comment() {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
              $(document).ready(function() {
                   $('#category_id').filterMultiSelect();
                 });
         }
       }  
       
           ajax_request.open("POST", "all_comment.php");
           ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
           ajax_request.send();
         
     } 
     //All Comments

     //Post Attachment
     function post_attachment() {
       let ajax_request = null;
     
       if (window.XMLHttpRequest) {
          ajax_request = new XMLHttpRequest();
       } else {
          ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
       }
     
        ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
            document.getElementById("All").innerHTML = ajax_request.responseText;
             $(document).ready(function() {
             $('#category_id').filterMultiSelect();
             });
         }
       }  
       
             ajax_request.open("POST", "all_attachment.php");
             ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
             ajax_request.send();
         
     } 
     //Post Attachment

     //  Email Check
       function email_check() {
         var email        = document.getElementById("email").value;
         let ajax_request = null;
            
         if (window.XMLHttpRequest) {
           ajax_request = new XMLHttpRequest();
         } else {
           ajax_request = new ActiveXObject("Microsoft.XMLHTTP");
         }
            
         ajax_request.onreadystatechange = function () {
         if (ajax_request.readyState == 4 && ajax_request.status == 200) {
           document.getElementById("email_msg").innerHTML = ajax_request.responseText;
         }
         }
 
         ajax_request.open("POST" , "process.php");
         ajax_request.setRequestHeader("Content-type","application/x-www-form-urlencoded");
         ajax_request.send("action=check_email&email="+email);
       }
     //  Email Check


          </script>
         </head>
         <body>
   <!-- header -->
    <div class="container-fluid px-0">
           <div class="row sticky-top">
               <div class="col-12 px-0">
               <nav class="navbar navbar-expand-lg bg-body-tertiary shadow d-flex align-items-center py-0">
                 <div class="container-fluid bg-body-secondary-subtle p-4">
                    <a href="index.php" class="text-dark text-decoration-none fs-3 mx-3">Write<span style="color: darksalmon;">Sphere</span></a>
                   <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                     <span class="navbar-toggler-icon"></span>
                   </button>
                   <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav mx-auto mb-2 mb-lg-0 d-flex align-items-center">
                       <li class="nav-item">
                         <a class="nav-link text-dark active" aria-current="page" href="index.php">Home</a>
                       </li>
                       <li class="nav-item">
                         <a class="nav-link text-dark" href="about.php">About</a>
                       </li> 
                       <li class="nav-item">
                         <a class="nav-link text-dark" href="blog.php" role="button">
                           Blog
                         </a>
                       </li>
                       <li class="nav-item">
                         <a class="nav-link text-dark" href="feedback.php">Feedback</a>
                       </li>                       
                     </ul>
                                           <?php if(isset($_SESSION['user'])) {
                        ?>
                      <div class="dropdown me-5">
                        <button class="btn btn-secondary dropdown-toggle bg-dark" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                          <?php echo $_SESSION['user']['first_name']."&nbsp;".$_SESSION['user']['last_name'] ?>
                        </button>
                        <ul class="dropdown-menu">
                          <?php if($_SESSION['user']['role_id'] == 1) {?>
                          <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                          <?php }?>
                          <li><a class="dropdown-item" href="edit_user.php?id=<?php echo $_SESSION['user']['user_id']?>">Edit Profile</a></li>
                          <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                      </div>
                      </div>
                        <?php
                      } else {?>
                                              <div class="row align-items-center">
                         <div class="col-lg-6 col-12 my-2">
                          <a href="login.php" button class="btn btn-dark text-light border-0 w-100">Login</a>
                        </div>
                        <div class="col-lg-6 col-12 my-2 px-2">
                          <a href="register.php" button class="btn btn-dark text-light border-0 w-100">Register</a>
                        </div>
                      </div>
                    <?php }?>
                    </div>
               </nav>
               </div>
               </div>
           </div>
   <!-- header -->
       <?php
      }
 
      public static function slider() {
       ?>
       <div class="row">
         <div class="col-12 px-0">
         <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="images/slider-1.jpg" class="img d-block img-fluid w-100" alt="...">
              </div>
              <div class="carousel-item">  
                <img src="images/slider-2.jpg" class="img d-block img-fluid  w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="images/slider-3.jpg" class="img d-block img-fluid w-100" alt="...">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
         </div>
       </div>
      <?php
      } 

       public static function site_footer() {
           ?>
            <!-- Footer -->
              <div class="row">
               <div class="col-12 bg-dark py-5 mt-4">
                <div class="container">
                  <div class="row gy-4 text-light">
                    <div class="col-md-4">
                      <h5 class="fw-bold mb-2">WriteSphere</h5>
                      <p class="mb-3" style="opacity:.85;">Your space to write, share, and discover ideas across technology, design, travel, and more.</p>
                      <div class="d-flex gap-2">
                        <a class="btn btn-outline-light btn-sm rounded-circle" href="#" aria-label="Facebook">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625H4.72V8.05h2.03V6.275c0-2.007 1.195-3.118 3.022-3.118.876 0 1.791.157 1.791.157v1.98h-1.01c-.996 0-1.307.62-1.307 1.258V8.05h2.223l-.355 2.326H9.246V16c3.824-.604 6.75-3.934 6.75-7.951"/></svg>
                        </a>
                        <a class="btn btn-outline-light btn-sm rounded-circle" href="#" aria-label="Twitter">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.008-.422A6.67 6.67 0 0 0 16 3.542a6.533 6.533 0 0 1-1.889.518 3.301 3.301 0 0 0 1.444-1.816 6.533 6.533 0 0 1-2.085.793 3.286 3.286 0 0 0-5.595 2.994A9.325 9.325 0 0 1 1.114 2.1a3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.13v.041a3.284 3.284 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115c-.212 0-.417-.02-.616-.058a3.285 3.285 0 0 0 3.067 2.277A6.588 6.588 0 0 1 0 13.026a9.29 9.29 0 0 0 5.026 1.475"/></svg>
                        </a>
                        <a class="btn btn-outline-light btn-sm rounded-circle" href="#" aria-label="Instagram">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.27.222 2.76.42a3.9 3.9 0 0 0-1.41.92 3.9 3.9 0 0 0-.92 1.41C.222 3.27.088 3.85.048 4.703.01 5.556 0 5.829 0 8s.01 2.444.048 3.297c.04.853.174 1.433.372 1.943.198.51.46.94.92 1.41.47.46.9.722 1.41.92.51.198 1.09.332 1.943.372C5.556 15.99 5.829 16 8 16s2.444-.01 3.297-.048c.853-.04 1.433-.174 1.943-.372a3.9 3.9 0 0 0 1.41-.92 3.9 3.9 0 0 0 .92-1.41c.198-.51.332-1.09.372-1.943C15.99 10.444 16 10.171 16 8s-.01-2.444-.048-3.297c-.04-.853-.174-1.433-.372-1.943a3.9 3.9 0 0 0-.92-1.41 3.9 3.9 0 0 0-1.41-.92c-.51-.198-1.09-.332-1.943-.372C10.444.01 10.171 0 8 0m0 1.44c2.136 0 2.39.009 3.233.047.78.036 1.204.166 1.485.276.374.145.64.318.92.598.28.28.453.546.598.92.11.281.24.705.276 1.485.038.843.047 1.097.047 3.233s-.009 2.39-.047 3.233c-.036.78-.166 1.204-.276 1.485a2.46 2.46 0 0 1-.598.92 2.46 2.46 0 0 1-.92.598c-.281.11-.705.24-1.485.276-.843.038-1.097.047-3.233.047s-2.39-.009-3.233-.047c-.78-.036-1.204-.166-1.485-.276a2.46 2.46 0 0 1-.92-.598 2.46 2.46 0 0 1-.598-.92c-.11-.281-.24-.705-.276-1.485C1.45 10.39 1.44 10.136 1.44 8s.009-2.39.047-3.233c.036-.78.166-1.204.276-1.485.145-.374.318-.64.598-.92.28-.28.546-.453.92-.598.281-.11.705-.24 1.485-.276C5.61 1.45 5.864 1.44 8 1.44m0 2.458a4.102 4.102 0 1 0 0 8.205 4.102 4.102 0 0 0 0-8.205m0 6.768a2.666 2.666 0 1 1 0-5.333 2.666 2.666 0 0 1 0 5.333M12.271 3.73a.96.96 0 1 0 0-1.92.96.96 0 0 0 0 1.92"/></svg>
                        </a>
                        <a class="btn btn-outline-light btn-sm rounded-circle" href="#" aria-label="LinkedIn">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.213c-.837 0-1.377-.554-1.377-1.248 0-.707.555-1.248 1.406-1.248.851 0 1.377.541 1.392 1.248 0 .694-.54 1.248-1.421 1.248m4.908 8.213V9.359c0-.213.016-.426.08-.577.176-.426.577-.868 1.25-.868.882 0 1.235.655 1.235 1.616v3.864h2.4V9.25c0-2.22-1.184-3.251-2.764-3.251-1.274 0-1.845.7-2.165 1.194v.026h-.016l.016-.026V6.169h-2.4c.031.7 0 7.225 0 7.225z"/></svg>
                        </a>
                      </div>
                    </div>
                    <div class="col-6 col-md-2">
                      <h6 class="text-uppercase small mb-2">Quick Links</h6>
                      <ul class="list-unstyled mb-0">
                        <li><a class="link-light link-underline-opacity-0" href="index.php">Home</a></li>
                        <li><a class="link-light link-underline-opacity-0" href="about.php">About</a></li>
                        <li><a class="link-light link-underline-opacity-0" href="blog.php">Blog</a></li>
                        <li><a class="link-light link-underline-opacity-0" href="feedback.php">Feedback</a></li>
                      </ul>
                    </div>
                    <div class="col-6 col-md-2">
                      <h6 class="text-uppercase small mb-2">Resources</h6>
                      <ul class="list-unstyled mb-0">
                        <li><a class="link-light link-underline-opacity-0" href="#">Help Center</a></li>
                        <li><a class="link-light link-underline-opacity-0" href="#">Guides</a></li>
                        <li><a class="link-light link-underline-opacity-0" href="#">Contact</a></li>
                        <li><a class="link-light link-underline-opacity-0" href="#">Community</a></li>
                      </ul>
                    </div>
                    <div class="col-md-4">
                      <h6 class="text-uppercase small mb-2">Subscribe</h6>
                      <p class="mb-2" style="opacity:.85;">Get the latest posts and updates delivered to your inbox.</p>
                      <form class="d-flex gap-2" onsubmit="return false">
                        <input type="email" class="form-control form-control-sm" placeholder="Your email address" disabled>
                        <button class="btn btn-primary btn-sm" disabled>Coming soon</button>
                      </form>
                    </div>
                  </div>
                  <hr class="border-secondary my-4">
                  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-light small" style="opacity:.85;">
                    <span class="mb-2 mb-md-0">&copy; 2025 WriteSphere. All rights reserved.</span>
                    <div class="d-flex gap-3">
                      <a href="#" class="link-light link-underline-opacity-0">Privacy</a>
                      <a href="#" class="link-light link-underline-opacity-0">Terms</a>
                      <a href="#" class="link-light link-underline-opacity-0">Sitemap</a>
                    </div>
                  </div>
                </div>
               </div>
            <!-- Footer -->
            </div>
             </div>         
            <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
            <script src="sidebars/sidebars.js"></script>
             <!-- jQuery -->
             <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>              
             <!-- Filter Multi Select JS -->
             <script src="dist/filter-multi-select-bundle.min.js"></script>
            </body>
            </html>
           <?php
       }

       static function session_maintainance($required_role_id) {
         if(!isset($_SESSION['user'])) {
         header("location: login.php?message=Login First...!&color=red");
         exit;
         }
         if($_SESSION['user']['role_id'] == $required_role_id) {
         header("location: index.php");
         exit;
         }
       }
    }
?>