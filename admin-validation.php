
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../model/admin-model.php";

$mydb = new mydb();
$conn = $mydb->openConn();

 
$expectedSecurityCode = "ECR2026";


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
$fileError = "";
$agreementError = "";

$success = "";
$operationMessage = "";

$uploadedImage = $_SESSION["uploadedImage"] ?? "";


$admins = $mydb->getAllAdmins($conn);
$searchResults = [];


$fullname = "";
$email = "";
$phone = "";
$address = "";
$adminid = "";
$department = "";
$position = "";
$username = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    
    if ($action === "register" || ($action === "" && isset($_POST["fullname"]))) {

        $fullname = trim($_POST["fullname"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $adminid = trim($_POST["adminid"] ?? "");
        $department = trim($_POST["department"] ?? "");
        $position = trim($_POST["position"] ?? "");
        $username = trim($_POST["username"] ?? "");

        $password = $_POST["password"] ?? "";
        $confirmPassword = $_POST["confirm-password"] ?? "";
        $securityCode = trim($_POST["security-code"] ?? "");


        if ($fullname === "") {
            $fullnameError = "Full name is required.";
        }

        
        if ($email === "") {
            $emailError = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailError = "Enter a valid email address.";
        }

        
        if ($phone === "") {
            $phoneError = "Phone number is required.";
        }

        
        if ($address === "") {
            $addressError = "Address is required.";
        }


        if ($adminid === "") {
            $adminidError = "Admin ID is required.";
        }

    
        $departments = [
            "management",
            "operations",
            "finance",
            "customer-service"
        ];

        if ($department === "") {
            $departmentError = "Select a department.";
        } elseif (!in_array($department, $departments, true)) {
            $departmentError = "Invalid department.";
        }

    
        $positions = [
            "system-admin",
            "manager",
            "admin-officer"
        ];

        if ($position === "") {
            $positionError = "Select a position.";
        } elseif (!in_array($position, $positions, true)) {
            $positionError = "Invalid position.";
        }

        
        if ($username === "") {
            $usernameError = "Username is required.";
        }

        
        if ($password === "") {
            $passwordError = "Password is required.";
        } elseif (strlen($password) < 6) {
            $passwordError = "Password must contain at least 6 characters.";
        }

        
        if ($confirmPassword === "") {
            $confirmPasswordError = "Confirm your password.";
        } elseif ($password !== $confirmPassword) {
            $confirmPasswordError = "Passwords do not match.";
        }

        
        if ($securityCode === "") {
            $securityCodeError = "Security code is required.";
        } elseif ($securityCode !== $expectedSecurityCode) {
            $securityCodeError = "Incorrect security code.";
        }

        
        if (!isset($_POST["agreement"]) || $_POST["agreement"] !== "yes") {
            $agreementError = "You must accept the agreement.";
        }

        
        if (
            $emailError === "" &&
            $usernameError === "" &&
            $adminidError === ""
        ) {
            $duplicates = $mydb->checkDuplicateAdmin(
                $conn,
                $email,
                $username,
                $adminid
            );

            if ($duplicates["email"]) {
                $emailError = "This email is already registered.";
            }

            if ($duplicates["username"]) {
                $usernameError = "This username is already taken.";
            }

            if ($duplicates["adminid"]) {
                $adminidError = "This Admin ID is already registered.";
            }
        }

        
        if (
            isset($_FILES["myfile"]) &&
            $_FILES["myfile"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES["myfile"];

            if ($file["error"] !== UPLOAD_ERR_OK) {
                $fileError = "Image upload failed.";
            } elseif ($file["size"] > 2 * 1024 * 1024) {
                $fileError = "Image must be smaller than 2 MB.";
            } else {
                $imageInfo = getimagesize($file["tmp_name"]);

                $allowedTypes = [
                    "image/jpeg",
                    "image/png",
                    "image/webp"
                ];

                if (
                    $imageInfo === false ||
                    !in_array($imageInfo["mime"], $allowedTypes, true)
                ) {
                    $fileError = "Only valid JPG, PNG and WEBP images are allowed.";
                } else {
                    $uploadFolder = __DIR__ . "/../uploads/";

                    if (!is_dir($uploadFolder)) {
                        mkdir($uploadFolder, 0777, true);
                    }

                    if ($imageInfo["mime"] === "image/jpeg") {
                        $extension = "jpg";
                    } elseif ($imageInfo["mime"] === "image/png") {
                        $extension = "png";
                    } else {
                        $extension = "webp";
                    }

                    $fileName = "admin_" . time() . "_" .
                                bin2hex(random_bytes(4)) . "." . $extension;

                    $destination = $uploadFolder . $fileName;

                    if (move_uploaded_file($file["tmp_name"], $destination)) {
                        $uploadedImage = "../uploads/" . $fileName;
                        $_SESSION["uploadedImage"] = $uploadedImage;
                    } else {
                        $fileError = "Could not save the uploaded image.";
                    }
                }
            }
        }

        
        if (
            $fullnameError === "" &&
            $emailError === "" &&
            $phoneError === "" &&
            $addressError === "" &&
            $adminidError === "" &&
            $departmentError === "" &&
            $positionError === "" &&
            $usernameError === "" &&
            $passwordError === "" &&
            $confirmPasswordError === "" &&
            $securityCodeError === "" &&
            $fileError === "" &&
            $agreementError === ""
        ) {
            $data = [
                "fullname" => $fullname,
                "email" => $email,
                "phone" => $phone,
                "address" => $address,
                "adminid" => $adminid,
                "department" => $department,
                "position" => $position,
                "username" => $username,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            if ($mydb->insertAdmin($conn, $data)) {
                $success = "Admin registered successfully.";

                $fullname = "";
                $email = "";
                $phone = "";
                $address = "";
                $adminid = "";
                $department = "";
                $position = "";
                $username = "";

            } else {
                $operationMessage = "Admin registration failed.";
            }
        }
    }

    
    elseif ($action === "search") {

        $keyword = trim($_POST["keyword"] ?? "");

        if ($keyword !== "") {
            $searchResults = $mydb->searchAdmin($conn, $keyword);
        } else {
            $operationMessage = "Enter something to search.";
        }
    }

    
    elseif ($action === "update_details") {

        $id = (int)($_POST["id"] ?? 0);

        $data = [
            "fullname" => trim($_POST["fullname"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "address" => trim($_POST["address"] ?? ""),
            "adminid" => trim($_POST["adminid"] ?? ""),
            "department" => trim($_POST["department"] ?? ""),
            "position" => trim($_POST["position"] ?? ""),
            "username" => trim($_POST["username"] ?? "")
        ];

        if (
            $id <= 0 ||
            in_array("", $data, true) ||
            !filter_var($data["email"], FILTER_VALIDATE_EMAIL)
        ) {
            $operationMessage = "Enter valid details and an existing admin ID.";
        } else {
            $result = $mydb->updateAdminByID($conn, $id, $data);

            if ($result["duplicates"]["email"]) {
                $operationMessage = "That email is already used by another admin.";
            } elseif ($result["duplicates"]["username"]) {
                $operationMessage = "That username is already used by another admin.";
            } elseif ($result["duplicates"]["adminid"]) {
                $operationMessage = "That Admin ID is already used by another admin.";
            } elseif ($result["success"]) {
                $operationMessage = "Admin details updated successfully.";
            } else {
                $operationMessage = "Admin details could not be updated.";
            }
        }
    }

    
    elseif ($action === "update_password") {

        $id = (int)($_POST["id"] ?? 0);
        $newPassword = $_POST["new_password"] ?? "";
        $confirmNewPassword = $_POST["confirm_new_password"] ?? "";

        if ($id <= 0) {
            $operationMessage = "Enter a valid admin ID.";
        } elseif (strlen($newPassword) < 6) {
            $operationMessage = "Password must contain at least 6 characters.";
        } elseif ($newPassword !== $confirmNewPassword) {
            $operationMessage = "Passwords do not match.";
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            if ($mydb->updateAdminPassword($conn, $id, $hashedPassword)) {
                $operationMessage = "Admin password updated successfully.";
            } else {
                $operationMessage = "Password update failed. Check the admin ID.";
            }
        }
    }


    elseif ($action === "delete") {

        $id = (int)($_POST["id"] ?? 0);

        if ($id <= 0) {
            $operationMessage = "Enter a valid admin ID.";
        } elseif ($mydb->deleteAdminByID($conn, $id)) {
            $operationMessage = "Admin deleted successfully.";
        } else {
            $operationMessage = "Admin could not be deleted. Check the admin ID.";
        }
    }

    
    $admins = $mydb->getAllAdmins($conn);
}

?>
