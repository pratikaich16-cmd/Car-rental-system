
<?php

session_start();

$emailError = "";
$passwordError = "";
$roleError = "";
$success = "";
$fileError = "";

$email = "";
$password = "";
$role = "";



$uploadedImage = $_SESSION["uploadedImage"] ?? "";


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

                    

                    $_SESSION["uploadedImage"] = $uploadedImage;

                }
                else {

                    $fileError = "Image upload failed.";

                }

            }

        }

    }


 

    $email = trim($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";

    $role = $_POST["role"] ?? "";


    if (empty($email)) {

        $emailError = "Email cannot be empty.";

    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $emailError = "Enter a valid email address.";

    }


    

    if (empty($password)) {

        $passwordError = "Password cannot be empty.";

    }

    elseif (strlen($password) < 6) {

        $passwordError = "Password must contain at least 6 characters.";

    }


  

    $roles = array("admin", "customer", "driver", "worker");


    if (empty($role)) {

        $roleError = "Please select your user category.";

    }

    elseif (!in_array($role, $roles)) {

        $roleError = "Invalid user category.";

    }


   

    if ($emailError == "" &&
        $passwordError == "" &&
        $roleError == "") {

        $success = "Login form validated successfully!";

    }

}

?>
