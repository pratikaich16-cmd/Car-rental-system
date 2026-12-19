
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

$message = "";
$error = "";

$editID = 0;

$fullname = "";
$email = "";
$phone = "";
$address = "";
$adminid = "";
$department = "";
$position = "";
$username = "";

$fullnameError = "";
$emailError = "";
$phoneError = "";
$addressError = "";
$adminidError = "";
$departmentError = "";
$positionError = "";
$usernameError = "";

$keyword = trim($_GET["keyword"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_admin"])) {

    $deleteID = (int)($_POST["id"] ?? 0);

    if ($deleteID <= 0) {

        $error = "Invalid admin ID.";

    } elseif ($deleteID === (int)$_SESSION["admin_id"]) {

        $error = "You cannot delete your own account.";

    } else {

        $admin = $mydb->getAdminByID($conn, $deleteID);

        if (!$admin) {

            $error = "Admin record not found.";

        } else {

            $result = $mydb->deleteAdminByID($conn, $deleteID);

            if ($result) {
                $message = "Admin deleted successfully.";
            } else {
                $error = "Could not delete admin.";
            }
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_admin"])) {

    $editID = (int)($_POST["id"] ?? 0);

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $adminid = trim($_POST["adminid"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $position = trim($_POST["position"] ?? "");
    $username = trim($_POST["username"] ?? "");

    if ($editID <= 0 || !$mydb->getAdminByID($conn, $editID)) {
        $error = "Admin record not found.";
    }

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

    if (!in_array($department, $departments, true)) {
        $departmentError = "Select a valid department.";
    }

    $positions = [
        "system-admin",
        "manager",
        "admin-officer"
    ];

    if (!in_array($position, $positions, true)) {
        $positionError = "Select a valid position.";
    }

    if ($username === "") {
        $usernameError = "Username is required.";
    }

    if (
        $error === "" &&
        $fullnameError === "" &&
        $emailError === "" &&
        $phoneError === "" &&
        $addressError === "" &&
        $adminidError === "" &&
        $departmentError === "" &&
        $positionError === "" &&
        $usernameError === ""
    ) {

        $data = [
            "fullname" => $fullname,
            "email" => $email,
            "phone" => $phone,
            "address" => $address,
            "adminid" => $adminid,
            "department" => $department,
            "position" => $position,
            "username" => $username
        ];

        $result = $mydb->updateAdminByID($conn, $editID, $data);

        if ($result["success"]) {

            $message = "Admin information updated successfully.";
            $editID = 0;

        } else {

            $duplicates = $result["duplicates"];

            if (!empty($duplicates["email"])) {
                $emailError = "This email is already used.";
            }

            if (!empty($duplicates["username"])) {
                $usernameError = "This username is already used.";
            }

            if (!empty($duplicates["adminid"])) {
                $adminidError = "This Admin ID is already used.";
            }

            if (
                $emailError === "" &&
                $usernameError === "" &&
                $adminidError === ""
            ) {
                $error = "Could not update admin information.";
            }
        }
    }
}


if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["edit"])) {

    $editID = (int)$_GET["edit"];

    if ($editID > 0) {

        $editAdmin = $mydb->getAdminByID($conn, $editID);

        if ($editAdmin) {

            $fullname = $editAdmin["fullname"];
            $email = $editAdmin["email"];
            $phone = $editAdmin["phone"];
            $address = $editAdmin["address"];
            $adminid = $editAdmin["adminid"];
            $department = $editAdmin["department"];
            $position = $editAdmin["position"];
            $username = $editAdmin["username"];

        } else {

            $error = "Admin record not found.";
            $editID = 0;
        }
    }
}


if ($keyword !== "") {
    $admins = $mydb->searchAdmin($conn, $keyword);
} else {
    $admins = $mydb->getAllAdmins($conn);
}

// AJAX + JSON response
if (isset($_GET["ajax"]) && $_GET["ajax"] === "1") {

    header("Content-Type: application/json; charset=UTF-8");

    $adminList = [];

    if ($admins) {

        while ($row = $admins->fetch_assoc()) {

            $adminList[] = [
                "id" => $row["id"],
                "fullname" => $row["fullname"],
                "email" => $row["email"],
                "phone" => $row["phone"],
                "address" => $row["address"],
                "adminid" => $row["adminid"],
                "department" => $row["department"],
                "position" => $row["position"],
                "username" => $row["username"]
            ];
        }
    }

    echo json_encode([
        "success" => true,
        "admins" => $adminList
    ]);

    $mydb->closeConn($conn);
    exit;
}

?>
