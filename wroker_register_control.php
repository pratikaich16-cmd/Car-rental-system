<?php
$name = $email = $phone = $address = $gender = "";
$username = $password = $confirm_password = $car_type = $license = "";

$nameError = $emailError = $phoneError = $addressError = "";
$genderError = $usernameError = $passwordError = "";
$confirmPasswordError = $carTypeError = $licenseError  = $fileError = "";

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $car_type = $_POST["car_type"] ?? "";
    $license = trim($_POST["license"] ?? "");

    
    if (empty($name)) {
        $nameError = "Full name is required.";
    } elseif (!ctype_alpha(str_replace(" ", "", $name))) {
        $nameError = "Name must contain only letters and spaces.";
    } elseif (!ctype_upper($name[0])) {
        $nameError = "Name must start with an uppercase letter.";
    }


    if (empty($email)) {
        $emailError = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
    } elseif (!str_ends_with($email, ".com")) {
        $emailError = "Email must end with .com";
    }

    
    if (empty($phone)) {
        $phoneError = "Phone number is required.";
    } elseif (!ctype_digit($phone)) {
        $phoneError = "Phone number must contain only digits.";
    } elseif (!str_starts_with($phone, "01")) {
        $phoneError = "Phone number must start with 01.";
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Enter a valid 11-digit phone number.";
    }

    
    if (empty($address)) {
        $addressError = "Address is required.";
    }

   
    if (empty($gender)) {
        $genderError = "Please select your gender.";
    } elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $genderError = "Invalid gender selection.";
    }

    if (empty($username)) {
        $usernameError = "Username is required.";
    } elseif (!ctype_alnum(str_replace("_", "", $username))) {
        $usernameError = "Username must contain only letters, numbers and underscores.";
    } elseif (!ctype_lower($username[0])) {
        $usernameError = "Username must start with a lowercase letter.";
    }

   
    if (empty($password)) {
        $passwordError = "Password is required.";
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must contain at least 8 characters.";
    }

   
    if (empty($confirm_password)) {
        $confirmPasswordError = "Please confirm your password.";
    } elseif ($password != $confirm_password) {
        $confirmPasswordError = "Passwords do not match.";
    }

   
    if (empty($car_type)) {
        $carTypeError = "Please select your car type.";
    } elseif (!in_array($car_type, ["sedan", "suv", "hatchback", "luxury"], true)) {
        $carTypeError = "Invalid car type selection.";
    }

   
    if (empty($license)) {
        $licenseError = "Driving license number is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9-]+$/", $license)) {
        $licenseError = "License can contain only letters, numbers and hyphens.";
    }

    

    if (empty($_FILES["file"]["name"])) {
        $fileError = "Please select a file.";
    }

   
    if (
        empty($nameError) &&
        empty($emailError) &&
        empty($phoneError) &&
        empty($addressError) &&
        empty($genderError) &&
        empty($usernameError) &&
        empty($passwordError) &&
        empty($confirmPasswordError) &&
        empty($carTypeError) &&
        empty($licenseError) &&
        empty($fileError)
    ) {
        
        $fileName = "../upload/" . time() . "_file_" . $_FILES["file"]["name"];

        if (
            move_uploaded_file($_FILES["file"]["tmp_name"], $fileName)
        ) {
            header("Location: ../view/submit.php?name=" . urlencode($name));
            exit();
        } else {
            $fileError = "Unable to upload  file.";
        }
    }
}
?>