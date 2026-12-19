
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["admin_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../model/admin-model.php";

$mydb = new mydb();
$conn = $mydb->openConn();

if (!$conn || $conn->connect_error) {
    die("Database connection failed.");
}

$success = "";
$error = "";

$id = "";
$newPassword = "";
$confirmPassword = "";

$idError = "";
$newPasswordError = "";
$confirmPasswordError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = trim($_POST["id"] ?? "");
    $newPassword = $_POST["newPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    
    if ($id === "" || !ctype_digit($id) || (int)$id <= 0) {

        $idError = "Please enter a valid admin ID.";

    } else {

        $admin = $mydb->getAdminByID($conn, (int)$id);

        if (!$admin) {
            $idError = "Admin ID does not exist.";
        }
    }

    
    if ($newPassword === "") {

        $newPasswordError = "New password is required.";

    } elseif (strlen($newPassword) < 6) {

        $newPasswordError = "Password must contain at least 6 characters.";
    }

    
    if ($confirmPassword === "") {

        $confirmPasswordError = "Please confirm your password.";

    } elseif ($newPassword !== $confirmPassword) {

        $confirmPasswordError = "Passwords do not match.";
    }

    
    if (
        $idError === "" &&
        $newPasswordError === "" &&
        $confirmPasswordError === ""
    ) {

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $result = $mydb->updateAdminPassword(
            $conn,
            (int)$id,
            $hashedPassword
        );

        if ($result) {

            $success = "Admin password updated successfully.";

            $id = "";
            $newPassword = "";
            $confirmPassword = "";

        } else {

            $error = "Could not update the password. Please try again.";
        }
    }
}

?>
