<?php
   if (isset($_POST['register'])) {
		
		extract($_POST);

		$flag = true;

        $alpha_pattern      = '/^[A-Z]{1}[a-z]{2,}$/';
	    $email_pattern      = '/^[a-z]+\d*[@]{1}[a-z]+[.]{1}(com|net|org){1}$/';
        $password_pattern   = '/^[A-Z|a-z]+\d*[a-z|A-Z\d]{8,}$/';


        $first_name_msg     = null;
	    $last_name_msg      = null;
	    $email_msg          = null;
	    $password_msg       = null;
        $gender_msg         = null;
        $dob_msg            = null;
        $image_msg          = null;
	    $address_msg        = null;

    if($first_name ==="") {
		$flag = false;
		$first_name_msg = "Field Required";
	    }else {
		$first_name_msg = "";
		if (!(preg_match($alpha_pattern, $first_name))) {
			$flag = false;
			$first_name_msg = "Pattern Should Be Like eg: Aina";
		}
	}

    if($last_name ==="") {
		$flag = false;
		$last_name_msg = "Field Required";
	}else {
		$last_name_msg = "";
		if (!(preg_match($alpha_pattern, $last_name))) {
			$flag = false;
			$last_name_msg = "Pattern Should Be Like eg: Khan";
		}
	}

    if($email ==="") {
		$flag = false;
		$email_msg = "Required Field";
	}else{
		$email_msg = "";
		if (!(preg_match($email_pattern, $email))) {
			$flag = false;
			$email_msg = "Pattern Should Be Like eg: ahmed123@gmail.com | ahmed@gmail.com";
		}
	}

    if($password === "") {
		$flag = false;
		$password_msg = "Required Field";
	}else{
		$password_msg = "";
		if (!(preg_match($password_pattern, $password))) {
			$flag = false;
			$password_msg = "The password should be at least 8 characters, containing at least a character and a number.";
		}
	}

    if(!isset($gender) || $gender === "") {
		$flag = false;
		$gender_msg = "Please Select Your Gender";
	}else{
		$gender_msg ="";
	}

    if($dob == "") {
		$flag = false;
		$dob_msg = "Field Required";
	}else{
		$dob_msg ="";
		// Age must be greater than 14 years
		try {
			$birthDate = new DateTime($dob);
			$today = new DateTime('today');
			$age = $birthDate->diff($today)->y;
			if ($age <= 14) {
				$flag = false;
				$dob_msg = "You must be older than 14 years";
			}
		} catch (Exception $e) {
			$flag = false;
			$dob_msg = "Invalid date of birth";
		}
	}

    if(empty($_FILES['user_image']['name'])) {
    $flag = false;
    $image_msg = "Please upload a profile picture.";
    } else {
    $image_msg = "";
    }


    if($address == "") {
		$flag = false;
		$address_msg = "Address is Required";
	}else{
		$address_msg ="";
	}

   }    
?>