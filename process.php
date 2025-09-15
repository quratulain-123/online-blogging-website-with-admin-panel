<?php
    session_start();
    require_once("database.php");
    require('fpdf/fpdf.php');
    

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    require 'PHPMailer/src/Exception.php';

    //Create a new PHPMailer instance
    $mail = new PHPMailer();
    //Tell PHPMailer to use SMTP
    $mail->isSMTP();
    // Initialize global SMTP settings for reuse
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPAuth = true;
    $mail->Username = 'dn279348@gmail.com';
    $mail->Password = 'wkkxviihpujbbxxv';
    $mail->setFrom('dn279348@gmail.com');
    $mail->addReplyTo('dn279348@gmail.com');

    // Email Check
    if(isset($_REQUEST['action']) && $_REQUEST['action']=="check_email")
	{

		$email    = $_REQUEST['email'];
		$query1   = "SELECT email From user WHERE email = '$email'";
		 
       $result1   = $database->execute_query($query1);

		if(mysqli_fetch_assoc($result1)) {

			echo "<span style ='color:red'>This email is already registered. Please try another...!<span>";
			

		}	
	}
    // Email Check

    //   Rgister User
    if(isset($_REQUEST['register'])) {

        extract($_REQUEST);


    $folder = "Uploads";
    if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
    }

    $image = $_FILES['user_image'];
    $imageName = time() . "_" . $image['name'];
    $targetFile = $folder ."/". $imageName;

    move_uploaded_file($image['tmp_name'], $targetFile);

    $query = "INSERT INTO user (user_id, role_id, first_name, last_name, email, password, gender, date_of_birth, user_image, address, is_active) VALUES (NULL, 2, '".$first_name."', '".$last_name."', '".$email."', '".$password."', '".$gender."', '".$dob."', '".$imageName."', '".$address."', 'InActive')";

        $result = $database->execute_query($query);

        if($result){

        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('times','B',16);
        $pdf->Cell(0,10,"Account Created Successfully", 0, 1);
        $pdf->SetFont('times','',12);
        $pdf->MultiCell(0,10,"Email: $email\nPassword: $password");
        $filename = "account_details.pdf";
        $pdf->Output("F", $filename); // F = File save

         
        //Set who the message is to be sent to
        $mail->addAddress($email);
        //Set the subject line
        $mail->Subject = 'Account Created Successfully';
        //Read an HTML message body
        $mail->msgHTML("<b>Dear $first_name, your account has been created.\nEmail: $email\nPassword: [hidden]</b>");
        //Attach an image file (optional)
        // $mail->addAttachment();
        //send the message, check for errors
        $mail->send();

        // 2. Browser ko download trigger karo (force file download to user's Downloads)
        if (file_exists($filename)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="'.$filename.'"');
            header('Content-Length: ' . filesize($filename));
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('Pragma: no-cache');
            header('Expires: 0');
            readfile($filename);
            // Optionally keep the file on server; or unlink to clean up
            // unlink($filename);
            header("location: login.php?message=Account Created Successfully Kindly check your email for login credentials Or Downloads...!&color=green");
        }

    } else {
       echo "Error: " . mysqli_error($database->connection);
    }
    }
    // Rgister User

     // Update User 
    else if(isset($_REQUEST['edit_user'])) {
        extract($_REQUEST);

        $folder = "Uploads";
        if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
        }

        $image = $_FILES['user_image'];

        if($image['name']) {
        $imageName = time() . "_" . $_FILES['user_image']['name'];
        $imagePath = $folder . "/" . $imageName;
        $temp_name = $image['tmp_name'];
        move_uploaded_file($image['tmp_name'], $imagePath);

        }

        $query = "UPDATE user SET  first_name = '".$first_name."', last_name = '".$last_name."', email = '".$email."', password = '".$password."', date_of_birth = '".$dob."', user_image = '".$imageName."', address = '".$address."', updated_at = NOW() WHERE user_id = '".$user_id."'";
        $result = $database->execute_query($query);

        if($result) {
            header("location: logout.php?type=update");
        }
    }
    // Update User 

    // Add User By Admin
    else if(isset($_REQUEST['add_user'])) {
        extract($_REQUEST);

        $folder = "Uploads";
        if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
    }

        $image = $_FILES['user_image'];
        $imageName = time() . "_" . $image['name'];
        $targetFile = $folder ."/". $imageName;

        move_uploaded_file($image['tmp_name'], $targetFile);

        $query = "INSERT INTO user (user_id, role_id, first_name, last_name, email, password, gender, date_of_birth, user_image, address, is_active) VALUES (NULL, '".$role_id."', '".$first_name."', '".$last_name."', '".$email."', '".$password."', '".$gender."', '".$dob."', '".$imageName."', '".$address."', 'InActive')";

        $result = $database->execute_query($query);

        if($result) {
            header("location: dashboard.php?msg=User Inserted Successfully...!&color=green");
        }
        else {
            echo "Error: " . mysqli_error($database->connection);
        }
    }
    // Add User By Admin

    // Update User By Admin
    else if(isset($_REQUEST['update_user'])) {
        extract($_REQUEST);

        $folder = "Uploads";
        if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
        }

        $image = $_FILES['user_image'];

        if($image['name']) {
        $imageName = time() . "_" . $_FILES['user_image']['name'];
        $imagePath = $folder . "/" . $imageName;
        $temp_name = $image['tmp_name'];
        move_uploaded_file($image['tmp_name'], $imagePath);

        }

        $query = "UPDATE user SET role_id = '".$role_id."', first_name = '".$first_name."', last_name = '".$last_name."', email = '".$email."', password = '".$password."', date_of_birth = '".$dob."', user_image = '".$imageName."', address = '".$address."', updated_at = NOW() WHERE user_id = '".$user_id."'";
        $result = $database->execute_query($query);

        if($result) {
            header("location: dashboard.php?msg=User Updated Successfully...!&color=green");
        }
    }
    // Update User By Admin

    // Add Blog
    else if(isset($_REQUEST['submit_blog'])) {
        extract($_REQUEST);

    // $password = md5($password);

    $folder = "Uploads";
    if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
    }

    $image = $_FILES['blog_image'];
    $imageName = time() . "_" . $image['name'];
    $targetFile = $folder ."/". $imageName;


    move_uploaded_file($image['tmp_name'], $targetFile);

    $query = "INSERT INTO blog (user_id, blog_title, post_per_page, blog_background_image, blog_status) VALUES ('".$_SESSION['user']['user_id']."', '".$title."', '".$post_per_page."', '".$imageName."', 'InActive')";

    $result = $database->execute_query($query);

    if($result) {
        // echo "blog inserted successfully";
        header("location: dashboard.php?msg=Blog Inserted Successfully...&color=green");
    }
    else{
        echo "Error: " . mysqli_error($database->connection);
    }
    }
    // Add Blog

    //Update Blog
    else if(isset($_REQUEST['update_blog'])) {
        extract($_REQUEST);

        $folder = "Uploads";
        if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
        }

        $image = $_FILES['blog_image'];

        if($image['name']) {
        $imageName = time() . "_" . $_FILES['blog_image']['name'];
        $imagePath = $folder . "/" . $imageName;
        $temp_name = $image['tmp_name'];
        move_uploaded_file($image['tmp_name'], $imagePath);

        }

        $query = "UPDATE blog SET blog_title = '".$title."', post_per_page = '".$post_per_page."', blog_background_image = '".$imageName."', updated_at = NOW() WHERE blog_id = $blog_id";
        $result = $database->execute_query($query);

        if($result) {
            header("location: dashboard.php?msg=Blog Updated Successfully...!&color=green");
        }
    }
    //Update Blog

    // Add Post
    else if(isset($_REQUEST['post'])) {
        extract($_REQUEST);

        $folder = "Uploads";
        if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
    }

        $image = $_FILES['postImage'];
        $imageName = time() . "_" . $image['name'];
        $targetFile = $folder ."/". $imageName;

        move_uploaded_file($image['tmp_name'], $targetFile);

        $query = "INSERT INTO post (blog_id, post_title, post_summary, post_description, featured_image, post_status, is_comment_allowed) VALUES ('".$blog_id."', '".htmlspecialchars($post_title)."', '".htmlspecialchars($summary)."', '".htmlspecialchars($description)."', '".$imageName."', 'Active', '".$is_comment_allowed."')";
        
        $result = $database->execute_query($query);

        if($result) {
             $post_id = mysqli_insert_id($database->connection);

             foreach($category as $cat_id) {
                $query1 = "INSERT INTO post_category (post_id, category_id) VALUES ('".$post_id."', '".$cat_id."')";

                $result1 = $database->execute_query($query1);

                if($result1) {

                    foreach ($_FILES['attachment']['name'] as $key => $name) {
                    $attachName = time() . "_" . $_FILES['attachment']['name'][$key];
                    $tmpName = $_FILES['attachment']['tmp_name'][$key];
                    $attachPath = $folder . "/" . $attachName;
                
                        if (move_uploaded_file($tmpName, $attachPath)) {
                            $query2 = "INSERT INTO post_atachment (post_id, post_attachment_title, post_attachment_path, is_active)
                                       VALUES ('" . $post_id . "', '" . $title . "', '" . $attachPath . "', 'Active')";
                    
                            $result2 = $database->execute_query($query2);
                        }
                    }
                    
                    header("location: dashboard.php?msg=Post Inserted Successfully...!&color=green");
                   
                }
            }
        
        } else {
        echo "Post insert failed: " . mysqli_error($database->connection);
        }
    }
    // Add Post

    // Update Post
    else if(isset($_REQUEST['update_post'])) {
        extract($_REQUEST);
 
          $folder = "Uploads";
        if(!is_dir($folder)){
        if(!mkdir($folder)){
            die("Couldn't Create Directory $folder");
        }
        }

        $image = $_FILES['postImage'];

        if($image['name']) {
        $imageName = time() . "_" . $_FILES['postImage']['name'];
        $imagePath = $folder . "/" . $imageName;
        $temp_name = $image['tmp_name'];
        move_uploaded_file($image['tmp_name'], $imagePath);

        }

        $query = "UPDATE post SET  post_title = '".htmlspecialchars($post_title)."', blog_id = '".$blog_id."', post_summary = '$summary', post_description = '".$description."', featured_image = '".$imageName."', is_comment_allowed = '".$is_comment_allowed."', updated_at = NOW()  WHERE post_id = $post_id"; 
        $result = $database->execute_query($query);

        if($result) {
            
        $database->execute_query("DELETE FROM post_category WHERE post_id = '".$post_id."'");

        
        foreach($category as $cat_id) {
            $query1 = "INSERT INTO post_category (post_id, category_id, updated_at) VALUES ('".$post_id."', '".$cat_id."', Now())";
            $result1 = $database->execute_query($query1);
        }

        if($result1) {

            $database->execute_query("DELETE FROM post_atchment WHERE post_id = '".$post_id."'");
            
            foreach($_FILES['attachment']['name'] as $key => $name) {
            $attachName = time() . "_" . $_FILES['attachment']['name'][$key];
            $tmpName = $_FILES['attachment']['tmp_name'][$key];
            $attachPath = $folder . "/" . $attachName;

            if(move_uploaded_file($tmpName, $attachPath)){
                $query2 = "INSERT INTO post_atachment (post_id, post_attachment_title, post_attachment_path, is_active, updated_at)
                           VALUES ('" . $post_id . "', '".htmlspecialchars($attach_title)."', '".$attachPath."', 'Active', NOW())";
                
                $database->execute_query($query2);
            }
            }

            header("location: dashboard.php?msg=Post Updated Successfully...!&color=green");
        }
        }
    }        
    // Update Post

    // Add Category
    else if(isset($_REQUEST['submit_category'])) {
        extract($_REQUEST);

        $query = "INSERT INTO category (category_title, category_description, category_status) VALUES ('".$title."', '".htmlspecialchars($cate_des)."', 'Active')";

        $result = $database->execute_query($query);

        if($result) {
            header("location: dashboard.php?msg=Category Insert Successfully.&color=green");
        }
    }
    // Add Category

    // Update Category
    else if(isset($_REQUEST['update_category'])) {
        extract($_REQUEST);

        $query = "UPDATE category SET category_title = '".$title."', category_description = '".$cate_des."', updated_at = NOW() WHERE category_id = $cat_id";
        $result = $database->execute_query($query);

        if($result) {
            header("location: dashboard.php?msg=Category Updated Successfully...!&color=green");   
        }
    }
    // Update Category

    // Login
    else if(isset($_REQUEST['login'])) {
        extract($_REQUEST);

        $query = "SELECT * FROM user WHERE email = '".$email."' AND password = '".$password."'";

        $result = $database->execute_query($query);

        if($result->num_rows) {
        $data = mysqli_fetch_assoc($result);
        
        if($data['is_approved'] == "Pending") {
            header("location: login.php?fail=Your account is currently pending...Kindly wait for admin approval.&color=red");
        }
        else if($data['is_approved'] == "Rejected") {
            header("location: login.php?fail=Your account registration has been declined...Kindly contact admin for more information.&color=red");
        }        
        else if($data['is_active'] == "InActive") {
            header("location: login.php?fail=Your account is currently inactive at this time...!&color=red");
        } 
        else if ($data['is_active'] == "Active") {
            $_SESSION['user'] = $data;
            header("location: ".($data['role_id'] == 1 ? "dashboard.php" : "index.php"));
        } else {
            header("location: login.php?fail=Unknown account status&color=red");
        }
        } else {
        header("location: login.php?fail=Invalid Email or Password&color=red");
    
        }
    }
    // Login

    //Post Comment
    else if(isset($_REQUEST['comment'])) {
        extract($_REQUEST);

        $user_id = $_SESSION['user']['user_id'];

        if (!$user_id || empty($comment) || empty($post_id)) {
        die("Missing required data.");
    }

        $query = "INSERT INTO post_comment (post_id, user_id, comment, is_active) 
        VALUES ($post_id, $user_id, '".htmlspecialchars($comment)."', 'Active')";

        $result = $database->execute_query($query);

        if($result) {
            header("location: post.php?post_id=$post_id");
        }
    }
    //Post Comment

    //Feedback
    else if(isset($_REQUEST['feedback'])) {

        if(isset($_SESSION['user']['user_id'])) {
         
        $user_id = $_SESSION['user']['user_id'];
        $name = $_SESSION['user']['first_name'];  
        $email = $_SESSION['user']['email'];  
    } else {
        
        $user_id = 'NULL';
        $name = $_REQUEST['first_name'];
        $email = $_REQUEST['email'];
    }
       $message = $_REQUEST['message']; 

        $query1 = "INSERT INTO user_feedback (user_id, user_name, user_email, feedback) VALUES ($user_id, '".$name."', '".$email."', '".htmlentities($message)."')";         

        $result = $database->execute_query($query1);

        if ($result) {
             
            // Fetch all active admins
            $adminQuery = "SELECT email, first_name FROM user WHERE role_id = 1 AND is_active = 'Active'";
            $adminResult = $database->execute_query($adminQuery);

            if ($adminResult && $adminResult->num_rows > 0) {
                // Prepare email to admins
                $mail->clearAllRecipients();
                while ($admin = mysqli_fetch_assoc($adminResult)) {
                    if (!empty($admin['email'])) {
                        $mail->addAddress($admin['email']);
                    }
                }

                $mail->Subject = 'New Feedback Received';
                $safeName = htmlspecialchars($name);
                $safeEmail = htmlspecialchars($email);
                $safeMessage = nl2br(htmlspecialchars($message));
                $mail->msgHTML("<b>New feedback received</b><br><br>".
                                "<b>Name:</b> {$safeName}<br>".
                                "<b>Email:</b> {$safeEmail}<br>".
                                "<b>Message:</b><br>{$safeMessage}");
                $mail->AltBody = "New feedback received\n\n".
                                  "Name: {$safeName}\n".
                                  "Email: {$safeEmail}\n".
                                  "Message:\n".strip_tags($message);

                // Send email to all admins (single send with multiple recipients)
                $mail->send();
            }
            
            header("location: feedback.php?message=message sent successfully...!&color=green");
        }
    }
    //Feedback


    
?>