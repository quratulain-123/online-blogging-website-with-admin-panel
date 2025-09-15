<?php

  require_once("general.php");
  require_once("database.php");

    use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;

	require 'PHPMailer/src/PHPMailer.php';
	require 'PHPMailer/src/SMTP.php';
	require 'PHPMailer/src/Exception.php';

  General::site_header();

  if(isset($_REQUEST['send'])) {
    $email = $_REQUEST['email'];

    $query = "SELECT * FROM user WHERE email = '".$email."'";
    $result = $database->execute_query($query);

    if($result) {
        $data = mysqli_fetch_assoc($result);
      	$mail = new PHPMailer();
		$mail->isSMTP();
		$mail->Host = 'smtp.gmail.com';
		$mail->Port = 587;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->SMTPAuth = true;
		$mail->Username = 'dn279348@gmail.com';	
		$mail->Password = 'wkkxviihpujbbxxv';	
		$mail->setFrom('aina@gmail.com');	
		$mail->addAddress($email);
		$mail->Subject = "New Password..!";
		$mail->Body = "Your Account Password Is: ".$data['password']."";

		$mail->send();
    $flashMessage = "Recovery password is sent to your email, kindly check.";
		$flashColor = "green";
    }
  }
  if(isset($_GET['message']) && isset($_GET['color'])) {
    $alertMessage = $_GET['message'];
    $alertColor = $_GET['color'];
  } elseif(isset($flashMessage) && isset($flashColor)) {
    $alertMessage = $flashMessage;
    $alertColor = $flashColor;
  }
?>
  <div class="container py-5" style="height: 100vh;">
    <div class="row justify-content-center">
    <?php if(isset($alertMessage) && isset($alertColor)) {?>
      <div class="alert alert-success text-center w-75 mx-auto" style="color: <?php echo $alertColor?>" role="alert"><?php echo $alertMessage?></div>
      <?php }?> 
        <div class="col-md-6 col-lg-5 shadow rounded p-4">
          <h2 class="mb-4 text-center">Forgot Password</h2>
      <form action="forgot_password.php" method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
        </div>
            <button type="submit" name="send" class="btn btn-primary w-100">Send</button>
      </form>
      </div>
    </div>
  </div>
<?php General::site_footer();?>