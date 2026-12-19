
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../model/admin-model.php";

$mydb = new mydb();
$conn = $mydb->openConn();

$emailError = "";
$passwordError = "";
$roleError = "";
$success = "";
$fileError = "";

$email = $_COOKIE["remember_email"] ?? "";
$password = "";
$role = "";

$uploadedImage = $_SESSION["uploadedImage"] ?? "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    
    if (
        isset($_FILES["myfile"]) &&
        $_FILES["myfile"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES["myfile"];

        $allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            $fileError = "Image upload error.";
        } elseif ($file["size"] > 2 * 1024 * 1024) {
            $fileError = "Image size must be less than 2 MB.";
        } else {
            $imageInfo = getimagesize($file["tmp_name"]);

            if (
                $imageInfo === false ||
                !in_array($imageInfo["mime"], $allowedTypes, true)
            ) {
                $fileError = "Please select a valid JPG, PNG or WEBP image.";
            } else {
                if ($imageInfo["mime"] === "image/jpeg") {
                    $extension = "jpg";
                } elseif ($imageInfo["mime"] === "image/png") {
                    $extension = "png";
                } else {
                    $extension = "webp";
                }

                $uploadDirectory = __DIR__ . "/../uploads/";

                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0777, true);
                }

                $newName = time() . "_" .
                           bin2hex(random_bytes(4)) . "." . $extension;

                $filename = $uploadDirectory . $newName;

                if (move_uploaded_file($file["tmp_name"], $filename)) {
                    $uploadedImage = "../uploads/" . $newName;
                    $_SESSION["uploadedImage"] = $uploadedImage;
                } else {
                    $fileError = "Image upload failed.";
                }
            }
        }
    }

    
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    
    if ($email === "") {
        $emailError = "Email cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
    }

    if ($password === "") {
        $passwordError = "Password cannot be empty.";
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
    }

    
    $roles = [
        "admin",
        "customer",
        "driver",
        "worker"
    ];

    if ($role === "") {
        $roleError = "Please select your user category.";
    } elseif (!in_array($role, $roles, true)) {
        $roleError = "Invalid user category.";
    }


    if (
        $emailError === "" &&
        $passwordError === "" &&
        $roleError === "" &&
        $fileError === ""
    ) {

        if ($role === "admin") {

            $result = $mydb->checkAdminLogin($conn, $email, $password);

            if ($result) {

                session_regenerate_id(true);

                $_SESSION["admin"] = $result;
                $_SESSION["admin_id"] = $result["id"];
                $_SESSION["admin_email"] = $result["email"];
                $_SESSION["role"] = "admin";

                
                if (isset($_POST["remember_email"])) {

                    setcookie("remember_email", $email, [
                        "expires" => time() + (86400 * 30),
                        "path" => "/",
                        "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                        "httponly" => true,
                        "samesite" => "Lax"
                    ]);

                } else {

                    setcookie("remember_email", "", [
                        "expires" => time() - 3600,
                        "path" => "/",
                        "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                        "httponly" => true,
                        "samesite" => "Lax"
                    ]);

                }

                $success = "Login successful!";

            } else {
                $emailError = "Invalid email or password.";
            }

        } else {
            $roleError = "Login verification for this role is not implemented yet.";
        }
    }
}

?>
