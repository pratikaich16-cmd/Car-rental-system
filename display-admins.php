
<?php
include __DIR__ . "/../control/display-admin-validation.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Admins - Easy Car Rental</title>

    <link rel="stylesheet" href="style-display-admins.css">

    <script src="../js/display-admin.js" defer></script>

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
        <a href="login.php">Login</a>
    </nav>

    <div class="container">

        <?php if ($message !== ""): ?>
            <p class="success">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p class="message-error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <?php if ($editID > 0): ?>

            <div class="edit-container">

                <h2>Update Admin Information</h2>

                <form method="POST" action="display-admins.php?edit=<?php echo $editID; ?>">

                    <input type="hidden" name="id" value="<?php echo $editID; ?>">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname"
                            value="<?php echo htmlspecialchars($fullname); ?>">
                        <p class="error"><?php echo htmlspecialchars($fullnameError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                            value="<?php echo htmlspecialchars($email); ?>">
                        <p class="error"><?php echo htmlspecialchars($emailError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone"
                            value="<?php echo htmlspecialchars($phone); ?>">
                        <p class="error"><?php echo htmlspecialchars($phoneError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address"
                            value="<?php echo htmlspecialchars($address); ?>">
                        <p class="error"><?php echo htmlspecialchars($addressError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Admin ID</label>
                        <input type="text" name="adminid"
                            value="<?php echo htmlspecialchars($adminid); ?>">
                        <p class="error"><?php echo htmlspecialchars($adminidError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <select name="department">
                            <option value="">Select Department</option>
                            <option value="management" <?php echo $department === "management" ? "selected" : ""; ?>>Management</option>
                            <option value="operations" <?php echo $department === "operations" ? "selected" : ""; ?>>Operations</option>
                            <option value="finance" <?php echo $department === "finance" ? "selected" : ""; ?>>Finance</option>
                            <option value="customer-service" <?php echo $department === "customer-service" ? "selected" : ""; ?>>Customer Service</option>
                        </select>
                        <p class="error"><?php echo htmlspecialchars($departmentError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Position</label>
                        <select name="position">
                            <option value="">Select Position</option>
                            <option value="system-admin" <?php echo $position === "system-admin" ? "selected" : ""; ?>>System Admin</option>
                            <option value="manager" <?php echo $position === "manager" ? "selected" : ""; ?>>Manager</option>
                            <option value="admin-officer" <?php echo $position === "admin-officer" ? "selected" : ""; ?>>Admin Officer</option>
                        </select>
                        <p class="error"><?php echo htmlspecialchars($positionError); ?></p>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                            value="<?php echo htmlspecialchars($username); ?>">
                        <p class="error"><?php echo htmlspecialchars($usernameError); ?></p>
                    </div>

                    <button type="submit" name="update_admin">
                        Update Admin
                    </button>

                    <a href="display-admins.php" class="cancel-button">
                        Cancel
                    </a>

                </form>

            </div>

        <?php endif; ?>

        <h2>All Registered Admins</h2>

        <form method="GET" action="display-admins.php"
            class="search-form" id="adminSearchForm">

            <input
                type="text"
                name="keyword"
                id="adminSearchInput"
                placeholder="Search by Admin ID, email, name or username..."
                value="<?php echo htmlspecialchars($keyword); ?>"
            >

            <button type="submit">Search</button>

            <a href="display-admins.php">Show All</a>

        </form>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Admin ID</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Username</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="adminTableBody">

                    <?php if ($admins && $admins->num_rows > 0): ?>

                        <?php while ($row = $admins->fetch_assoc()): ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                                <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($row["address"]); ?></td>
                                <td><?php echo htmlspecialchars($row["adminid"]); ?></td>
                                <td><?php echo htmlspecialchars($row["department"]); ?></td>
                                <td><?php echo htmlspecialchars($row["position"]); ?></td>
                                <td><?php echo htmlspecialchars($row["username"]); ?></td>

                                <td>
                                    <div class="action-buttons">

                                        <a class="edit-button"
                                            href="display-admins.php?edit=<?php echo (int)$row["id"]; ?>">
                                            Edit
                                        </a>

                                        <form method="POST" action="display-admins.php"
                                            onsubmit="return confirm('Are you sure you want to delete this admin?');">

                                            <input type="hidden" name="id"
                                                value="<?php echo (int)$row["id"]; ?>">

                                            <button type="submit" name="delete_admin"
                                                class="delete-button">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="no-result">
                                No admin records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <footer>
        <p>&copy; 2026 Easy Car Rental. All Rights Reserved.</p>
    </footer>

</body>
</html>

<?php
$mydb->closeConn($conn);
?>
