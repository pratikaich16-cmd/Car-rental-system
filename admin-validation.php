
<?php

session_start();

$fullnameError = "";
$emailError = "";
$phoneError = "";
$addressError = "";
$adminidError = "";
$departmentError = "";
$positionError = "";
$usernameError = "";
$passwordError = "";
$confirmPasswordError = "";
$securityCodeError = "";
$agreementError = "";
$fileError = "";
$success = "";

$fullname = "";
$email = "";
$phone = "";
$address = "";
$adminid = "";
$department = "";
$position = "";
$username = "";
$password = "";
$confirmPassword = "";
$securityCode = "";



$uploadedImage = $_SESSION["adminUploadedImage"] ?? "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    

    if (!empty($_FILES["myfile"]["name"])) {

        $file = $_FILES["myfile"];

        $allowedTypes = array(
            "image/jpeg",
            "image/png",
            "image/webp"
        );

        if ($file["error"] !== UPLOAD_ERR_OK) {

            $fileError = "Image upload error.";

        }

        else {

            $imageInfo = getimagesize($file["tmp_name"]);

            if ($imageInfo === false ||
                !in_array($imageInfo["mime"], $allowedTypes)) {

                $fileError = "Please select a valid JPG, PNG or WEBP image.";

            }

            elseif ($file["size"] > 2 * 1024 * 1024) {

                $fileError = "Image size must be less than 2 MB.";

            }

            else {

             

                $extension = "";

                if ($imageInfo["mime"] == "image/jpeg") {
                    $extension = "jpg";
                }

                elseif ($imageInfo["mime"] == "image/png") {
                    $extension = "png";
                }

                elseif ($imageInfo["mime"] == "image/webp") {
                    $extension = "webp";
                }


                

                $newName = time() . "_" . uniqid() . "." . $extension;


                

                $uploadDirectory = "../uploads/";


               

                if (!is_dir($uploadDirectory)) {

                    mkdir($uploadDirectory, 0777, true);

                }


                

                $filename = $uploadDirectory . $newName;


                

                if (move_uploaded_file($file["tmp_name"], $filename)) {

                    $uploadedImage = "../uploads/" . $newName;

                   

                    $_SESSION["adminUploadedImage"] = $uploadedImage;

                }

                else {

                    $fileError = "Image upload failed.";

                }

            }

        }

    }


    

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $adminid = trim($_POST["adminid"] ?? "");
    $department = $_POST["department"] ?? "";
    $position = $_POST["position"] ?? "";
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm-password"] ?? "";
    $securityCode = trim($_POST["security-code"] ?? "");


    

    if (empty($fullname)) {

        $fullnameError = "Full name is required.";

    }

    elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {

        $fullnameError = "Name can contain only letters and spaces.";

    }


    

    if (empty($email)) {

        $emailError = "Email is required.";

    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $emailError = "Enter a valid email address.";

    }


   

    if (empty($phone)) {

        $phoneError = "Phone number is required.";

    }

    elseif (!ctype_digit($phone) ||
            strlen($phone) < 10 ||
            strlen($phone) > 15) {

        $phoneError = "Enter a valid phone number (10-15 digits).";

    }


    

    if (empty($address)) {

        $addressError = "Address is required.";

    }


    

    if (empty($adminid)) {

        $adminidError = "Admin ID is required.";

    }

    elseif (!ctype_alnum($adminid)) {

        $adminidError = "Admin ID must contain only letters and numbers.";

    }


    

    $departments = array(
        "management",
        "operations",
        "finance",
        "customer-service"
    );

    if (empty($department)) {

        $departmentError = "Please select a department.";

    }

    elseif (!in_array($department, $departments)) {

        $departmentError = "Invalid department selected.";

    }


    

    $positions = array(
        "system-admin",
        "manager",
        "admin-officer"
    );

    if (empty($position)) {

        $positionError = "Please select a position.";

    }

    elseif (!in_array($position, $positions)) {

        $positionError = "Invalid position selected.";

    }


    

    if (empty($username)) {

        $usernameError = "Username is required.";

    }

    elseif (strlen($username) < 5) {

        $usernameError = "Username must contain at least 5 characters.";

    }


   

    if (empty($password)) {

        $passwordError = "Password is required.";

    }

    elseif (strlen($password) < 8) {

        $passwordError = "Password must contain at least 8 characters.";

    }


    

    if (empty($confirmPassword)) {

        $confirmPasswordError = "Please confirm your password.";

    }

    elseif (strcmp($password, $confirmPassword) != 0) {

        $confirmPasswordError = "Passwords do not match.";

    }


    

    if (empty($securityCode)) {

        $securityCodeError = "Security code is required.";

    }


   

    if (!isset($_POST["agreement"])) {

        $agreementError = "You must accept the agreement.";

    }


   

    if (
        $fullnameError == "" &&
        $emailError == "" &&
        $phoneError == "" &&
        $addressError == "" &&
        $adminidError == "" &&
        $departmentError == "" &&
        $positionError == "" &&
        $usernameError == "" &&
        $passwordError == "" &&
        $confirmPasswordError == "" &&
        $securityCodeError == "" &&
        $agreementError == ""
    ) {

        $success = "Admin registration form validated successfully!";

    }

}

?>
