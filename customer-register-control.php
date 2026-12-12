
<?php

$fullname = $email = $phone = $dob = $gender = $address = "";
$license = $nid = $username = $password = $confirm_password = "";


$fullnameErr = $emailErr = $phoneErr = $dobErr = $genderErr =
$addressErr = $licenseErr = $nidErr = $usernameErr =
$passwordErr = $confirm_passwordErr = $termsErr = $photoErr = $hasError = "";


if (isset($_POST["submit"])) {


    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $license = trim($_POST["license"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";



    if (empty($fullname)) {
        $fullnameErr = "Enter your full name";
        $hasError = 1;
    }
    elseif (!ctype_alpha(str_replace(" ", "", $fullname))) {
        $fullnameErr = "Only letters and spaces are allowed";
        $hasError = 1;
    }


    if (empty($email)) {
        $emailErr = "Enter your email address";
        $hasError = 1;
    }
    elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
        $emailErr = "Invalid email format";
        $hasError = 1;
    }



    if (empty($phone)) {
        $phoneErr = "Enter your phone number";
        $hasError = 1;
    }
    elseif (!ctype_digit($phone)) {
        $phoneErr = "Phone number must contain digits only";
        $hasError = 1;
    }
    elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneErr = "Phone Number must contain 11 digits only";
        $hasError = 1;
    }



    if (empty($dob)) {
        $dobErr = "Enter your date of birth";
        $hasError = 1;
    }



    if (empty($gender)) {
        $genderErr = "Please select your gender";
        $hasError = 1;
    }



    if (empty($address)) {
        $addressErr = "Enter your full address";
        $hasError = 1;
    }


    if (empty($license)) {
        $licenseErr = "Enter your driving license number";
        $hasError = 1;
    }
    elseif (!ctype_digit($license)) {
        $licenseErr = "Only numbers are allowed";
        $hasError = 1;
    }



    if (empty($nid)) {
        $nidErr = "Enter your NID number";
        $hasError = 1;
    }
    elseif (!ctype_digit($nid)) {
        $nidErr = "NID must contain only digits";
        $hasError = 1;
    }


    if (empty($username)) {
        $usernameErr = "Enter your username";
        $hasError = 1;
    }



    if (empty($password)) {
        $passwordErr = "Enter your password";
        $hasError = 1;
    }



    if (empty($confirm_password)) {
        $confirm_passwordErr = "Confirm your password";
        $hasError = 1;
    }
    elseif (strcmp($password, $confirm_password) != 0) {
        $confirm_passwordErr = "Passwords do not match";
        $hasError = 1;
    }



    if (empty($_POST["terms"] ?? "")) {
        $termsErr = "Please accept the terms and conditions";
        $hasError = 1;
    }



    if (empty($_FILES["photo"]["name"])) {
        $photoErr = "Please select a photo";
        $hasError = 1;
    }


    if (empty($hasError)) {

        $filename = "../upload/" . time() . $_FILES["photo"]["name"];

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $filename)) {

            header("Location: ../view/success.php?name=" . urlencode($fullname));
            exit();

        }
        else {
            $photoErr = "Unable to upload photo";
        }

    }

}

?>
