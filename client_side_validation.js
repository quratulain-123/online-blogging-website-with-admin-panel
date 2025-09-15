function client_side_validation() {
    var flag = true;

    var alpha_pattern    = /^[A-Z]{1}[a-z]{2,}$/;
	var email_pattern    = /^[a-z]+\d*[@]{1}[a-z]+[.]{1}(com|net|org){1}$/; 
    var password_pattern = /^[A-Za-z]+\d*[a-zA-Z\d]{8,}$/;
	var image_pattern    = /\.(jpg|jpeg|png)$/i;

    var first_name   = document.querySelector("#first_name").value;
	var last_name    = document.querySelector("#last_name").value;
	var email        = document.querySelector("#email").value;
    var password     = document.querySelector("#password").value;
	var gender       = document.querySelector("#gender").value;
    var dob          = document.querySelector("#dob").value;
	var userImage    = document.querySelector("#userImage").value;
	var address      = document.querySelector("#address").value;

    var first_name_msg     = document.querySelector("#first_name_msg");
	var last_name_msg      = document.querySelector("#last_name_msg");
	var email_msg          = document.querySelector("#email_msg");
	var password_msg       = document.querySelector("#password_msg");
	var gender_msg         = document.querySelector("#gender_msg");
	var dob_msg         = document.querySelector("#dob_msg");
	var profile_msg        = document.querySelector("#profile_msg");
	var address_msg        = document.querySelector("#address_msg");

    if (first_name ==="") {
		 flag = false;
		first_name_msg.innerHTML ="Field Required";
	}else {

		first_name_msg.innerHTML="";

		if (alpha_pattern.test(first_name)=== false) {
			 flag = false;
			first_name_msg.innerHTML ="Pattern Should Be Like eg: Aina";
		}
	}

    if (last_name ==="") {
		 flag = false;
		last_name_msg.innerHTML ="Field Required";
	}else {
		
		last_name_msg.innerHTML="";

		if (alpha_pattern.test(last_name)=== false) {
			 flag = false;
			last_name_msg.innerHTML ="Pattern Should Be Like eg: Khan";
		}
	}

    if (email ==="") {
		 flag = false;
		 email_msg.innerHTML ="Field Required";
	}else {
		email_msg.innerHTML ="";
		if (email_pattern.test(email)=== false) {
			flag = false;
			email_msg.innerHTML ="Pattern Should Be Like eg: example@gmail.com | example123@gmail.com";
		}
	}

    if (password ==="") {
		 flag = false;
		 password_msg.innerHTML ="Field Required";
	}else {
		
		 password_msg.innerHTML="";

		if (!(password_pattern.test(password)=== false)) {
			 flag = false;
			 password_msg.innerHTML ="The password should be at least 8 characters, containing at least a character (A-Z ) and a number.";
		}
	}

    if (gender === "Select your gender" || gender === "") {
    flag = false;
    gender_msg.innerHTML = "Please Select Your Gender";
    } else {
    gender_msg.innerHTML = "";
    }

    if (dob === "") {
        flag = false;
        dob_msg.innerHTML = "Field Required";
    } else {
        // Age must be greater than 14 years
        var birthDate = new Date(dob);
        var today = new Date();
        var age = today.getFullYear() - birthDate.getFullYear();
        var m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        if (age <= 14) {
            flag = false;
            dob_msg.innerHTML = "You must be older than 14 years";
        } else {
            dob_msg.innerHTML = "";
        }
    }

    if (userImage === "") {
        flag = false;
        profile_msg.innerHTML = "Please Upload A Profile Picture";
    } else {
        profile_msg.innerHTML = "";

		if (image_pattern.test(userImage)=== false) {
			 flag = false;
			profile_msg.innerHTML ="Image extension should be .jpg, .jpeg, .png";
		}
    }

    if (address === "") {
        flag = false;
        address_msg.innerHTML = "Field Required";
    } else {
        address_msg.innerHTML = "";
    }


	if (flag === true) {
	return true;
   }else {
	return false;
    } 
}