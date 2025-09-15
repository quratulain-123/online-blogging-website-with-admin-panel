<?php
    require_once("general.php");
	require_once("database.php");

	General::session_maintainance(2);

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;

	require 'PHPMailer/src/PHPMailer.php';
	require 'PHPMailer/src/SMTP.php';
	require 'PHPMailer/src/Exception.php';

    //User Status
	if(isset($_GET['id'], $_GET['is_active'],$_GET['email'])) {
		 extract($_GET);

		$query = "UPDATE user SET is_active = '".$is_active."' WHERE user_id = '".$id."' ";
		$result =  $database->execute_query($query);

		if($result)
		{

		$mail = new PHPMailer();
		$mail->isSMTP();
		$mail->Host = 'smtp.gmail.com';
		$mail->Port = 587;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->SMTPAuth = true;
		$mail->Username = 'dn279348@gmail.com';	
		$mail->Password = 'wkkxviihpujbbxxv';	
		$mail->setFrom('aina@gmail.com', 'Admin');	
		$mail->addAddress($email);
		$mail->Subject = "Status Updated..!";
		$mail->Body = "Your Account status has been changed to $is_active";

		if($mail->send()){

			header("Location: dashboard.php?msg=User $is_active Succesfully...!&color=green");
		}

		}

	}
    //User Status

    //Blog Status
    else if(isset($_GET['id'], $_GET['blog_status'])) {
        extract($_GET);

        $query = "UPDATE blog SET blog_status = '".$blog_status."' WHERE blog_id = '".$id."'";
        $result = $database->execute_query($query);

        if($result) {
            header("Location: dashboard.php?msg=Blog $blog_status successfull..!&color=green");
        }
    }
    //Blog Status

    //Category Status
    else if(isset($_GET['id'], $_GET['category_status'])) {
        extract($_GET);

        $query = "UPDATE category SET category_status = '".$category_status."' WHERE category_id = '".$id."'";
        $result = $database->execute_query($query);

        if($result) {
            header("Location: dashboard.php?msg=Category $category_status successfull..!&color=green");
        }
    }
    //Category Status

	//Post Status
	else if(isset($_GET['id'], $_GET['post_status'])) {
        extract($_GET);

        $query = "UPDATE post SET post_status = '".$post_status."' WHERE post_id = '".$id."'";
        $result = $database->execute_query($query);

        if($result) {
            header("Location: dashboard.php?msg=Post $post_status successfull..!&color=green");
        }
    }
	//Post Status

	//Post Comment Status
	else if(isset($_GET['id'], $_GET['is_active'])) {
        extract($_GET);

        $query = "UPDATE post_comment SET is_active = '$is_active' WHERE post_comment_id = '$id'";
        $result = $database->execute_query($query);

    if ($result) {
        header("Location: dashboard.php?msg=Comment status updated to $is_active...!&color=green");
    }
    }
	//Post Comment Status

	//Post Attachment Status
	else if(isset($_GET['attachment'], $_GET['is_active'])) {
        extract($_GET);

        $query = "UPDATE post_atachment SET is_active = '$is_active' WHERE post_atachment_id = '$attachment'";
        $result = $database->execute_query($query);

        if ($result) {
        header("Location: dashboard.php?msg=Attachment status updated to $is_active...!&color=green");
        }
    }
	//Post Attachment Status

	//User Approve
	else if(isset($_GET['id'], $_GET['is_approved'], $_GET['email'])) {
        extract($_GET);
    
        $query = "UPDATE user SET is_approved = '$is_approved' WHERE user_id = '$id'";
        $result = $database->execute_query($query);

        if ($result) {
            $mail = new PHPMailer();
		    $mail->isSMTP();
		    $mail->Host = 'smtp.gmail.com';
		    $mail->Port = 587;
		    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		    $mail->SMTPAuth = true;
		    $mail->Username = 'dn279348@gmail.com';	
		    $mail->Password = 'wkkxviihpujbbxxv';	
		    $mail->setFrom('aina@gmail.com', 'Admin');	
		    $mail->addAddress($email);
		    $mail->Subject = "Status Updated..!";
		    $mail->Body = "Your account has been $is_approved";

		    if($mail->send()){

			header("Location: dashboard.php?msg=User $is_approved successfull..!&color=green");
		    }
        }
    }
	//User Approve

?>