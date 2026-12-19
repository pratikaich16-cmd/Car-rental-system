
<?php
include __DIR__ . "/../control/update-admin-password-validation.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Admin Password - Easy Car Rental</title>

    <link rel="stylesheet" href="style-update-admin-password.css">

</head>

<body>

    <header>
        <h1>🚗 EASY CAR RENTAL</h1>
        <p>Your Journey, Our Responsibility</p>
    </header>

    <nav>
        <a href="../index.html">Home</a>
        <a href="admin-register.php">Register Admin</a>
        <a href="display-admins.php">View All Admins</a>
        <a href="update-admin-password.php">Update Password</a>
    </nav>

    <div class="container">

        <h2>Update Admin Password</h2>

        <?php if ($success !== ""): ?>
            <p class="success">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p class="message-error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="update-admin-password.php">

            <div class="form-group">

                <label>Admin Database ID</label>

                <input
                    type="number"
                    name="id"
                    min="1"
                    value="<?php echo htmlspecialchars($id); ?>"
                    placeholder="Enter admin database ID"
                >

                <p class="error">
                    <?php echo htmlspecialchars($idError); ?>
                </p>

            </div>

            <div class="form-group">

                <label>New Password</label>

                <input
                    type="password"
                    name="newPassword"
                    placeholder="Enter new password"
                >

                <p class="error">
                    <?php echo htmlspecialchars($newPasswordError); ?>
                </p>

            </div>

            <div class="form-group">

                <label>Confirm New Password</label>

                <input
                    type="password"
                    name="confirmPassword"
                    placeholder="Confirm new password"
                >

                <p class="error">
                    <?php echo htmlspecialchars($confirmPasswordError); ?>
                </p>

            </div>

            <button type="submit" name="update_password">
                Update Password
            </button>

        </form>

    </div>

    <footer>
        <p>&copy; 2026 Easy Car Rental. All Rights Reserved.</p>
    </footer>

</body>
</html>

<?php
$mydb->closeConn($conn);
?>
