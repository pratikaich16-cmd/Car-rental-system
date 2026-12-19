
<?php

include __DIR__ . "/../control/admin-validation.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Registration - Easy Car Rental</title>

    <link rel="stylesheet" href="style-admin-register.css">

    <script src="../js/admin-register.js" defer></script>

</head>

<body id="top">


    <!-- BACKGROUND IMAGE -->

    <?php if ($uploadedImage != "") { ?>

        <style>
            body {
                background-image: url('<?php echo htmlspecialchars($uploadedImage); ?>');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-attachment: fixed;
            }
        </style>

    <?php } ?>
    

    <header>

        <h1>🚗 EASY CAR RENTAL</h1>

        <p><b>Admin Registration</b></p>

    </header>


    

    <nav>

        <a href="index.php">Home</a>

        <a href="login.php">Login</a>

        <a href="about.php">About Us</a>

        <a href="contact.php">Contact</a>

        <a href="admin-register.php" class="active">
            Admin Registration
        </a>

        <a href="display-admins.php">View All Admins</a>
            <a href="update-admin-password.php">Update Admin Password</a>

    </nav>


    <main>


        <!-- ADMIN REGISTRATION -->

        <section class="registration-card">

            <h2>👨‍💼 Create Admin Account</h2>

            <p>
                Register as an administrator to manage the
                Easy Car Rental Management System.
            </p>

            <p>
                <b>Note:</b> Admin accounts are intended for authorized
                system administrators only.
            </p>


            <form id="adminRegisterForm" action="" method="POST"
                  enctype="multipart/form-data" novalidate>


                

                <fieldset>

                    <legend>Personal Information</legend>


                    <label for="fullname">Full Name:</label>

                    <input
                        type="text"
                        id="fullname"
                        name="fullname"
                        placeholder="Enter full name"
                        value="<?php echo htmlspecialchars($fullname ?? ''); ?>"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($fullnameError ?? ''); ?>
                    </p>


                    <label for="email">Email Address:</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter email address"
                        value="<?php echo htmlspecialchars($email ?? ''); ?>"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($emailError ?? ''); ?>
                    </p>


                    <label for="phone">Phone Number:</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter phone number"
                        value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($phoneError ?? ''); ?>
                    </p>


                    <label for="address">Address:</label>

                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Enter address"
                    ><?php echo htmlspecialchars($address ?? ''); ?></textarea>

                    <p style="color:red;">
                        <?php echo htmlspecialchars($addressError ?? ''); ?>
                    </p>

                </fieldset>



               
                <fieldset>

                    <legend>Administrator Information</legend>


                    <label for="adminid">Admin ID / Employee ID:</label>

                    <input
                        type="text"
                        id="adminid"
                        name="adminid"
                        placeholder="Enter admin ID"
                        value="<?php echo htmlspecialchars($adminid ?? ''); ?>"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($adminidError ?? ''); ?>
                    </p>


                    <label for="department">Department:</label>

                    <select id="department" name="department">

                        <option value="">-- Select Department --</option>

                        <option value="management"
                            <?php if (($department ?? '') == "management") echo "selected"; ?>>
                            Management
                        </option>

                        <option value="operations"
                            <?php if (($department ?? '') == "operations") echo "selected"; ?>>
                            Operations
                        </option>

                        <option value="finance"
                            <?php if (($department ?? '') == "finance") echo "selected"; ?>>
                            Finance
                        </option>

                        <option value="customer-service"
                            <?php if (($department ?? '') == "customer-service") echo "selected"; ?>>
                            Customer Service
                        </option>

                    </select>

                    <p style="color:red;">
                        <?php echo htmlspecialchars($departmentError ?? ''); ?>
                    </p>


                    <label for="position">Position:</label>

                    <select id="position" name="position">

                        <option value="">-- Select Position --</option>

                        <option value="system-admin"
                            <?php if (($position ?? '') == "system-admin") echo "selected"; ?>>
                            System Administrator
                        </option>

                        <option value="manager"
                            <?php if (($position ?? '') == "manager") echo "selected"; ?>>
                            Rental Manager
                        </option>

                        <option value="admin-officer"
                            <?php if (($position ?? '') == "admin-officer") echo "selected"; ?>>
                            Admin Officer
                        </option>

                    </select>

                    <p style="color:red;">
                        <?php echo htmlspecialchars($positionError ?? ''); ?>
                    </p>

                </fieldset>




                <fieldset>

                    <legend>Account Information</legend>


                    <label for="username">Username:</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Create username"
                        value="<?php echo htmlspecialchars($username ?? ''); ?>"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($usernameError ?? ''); ?>
                    </p>


                    <label for="password">Password:</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create password"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($passwordError ?? ''); ?>
                    </p>


                    <label for="confirm-password">Confirm Password:</label>

                    <input
                        type="password"
                        id="confirm-password"
                        name="confirm-password"
                        placeholder="Confirm password"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($confirmPasswordError ?? ''); ?>
                    </p>


                    <label for="security-code">Admin Security Code:</label>

                    <input
                        type="password"
                        id="security-code"
                        name="security-code"
                        placeholder="Enter security code"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($securityCodeError ?? ''); ?>
                    </p>


                    <p>
                        <small>
                            The security code must be verified by the
                            system administrator in the backend.
                        </small>
                    </p>

                </fieldset>



                

                <fieldset>

                    <legend>Background Image</legend>

                    <label for="myfile">
                        Upload Background Image:
                    </label>

                    <input
                        type="file"
                        id="myfile"
                        name="myfile"
                        accept="image/jpeg, image/png, image/webp"
                    >

                    <p style="color:red;">
                        <?php echo htmlspecialchars($fileError ?? ''); ?>
                    </p>

                </fieldset>



                <!-- CONFIRMATION -->

                <fieldset>

                    <legend>Confirmation</legend>

                    <input
                        type="checkbox"
                        id="agreement"
                        name="agreement"
                        value="yes"
                        <?php if (isset($_POST["agreement"])) echo "checked"; ?>
                    >

                    <label for="agreement">

                        I confirm that I am an authorized administrator
                        and the information provided is correct.

                    </label>

                    <p style="color:red;">
                        <?php echo htmlspecialchars($agreementError ?? ''); ?>
                    </p>

                </fieldset>



                <!-- SUCCESS MESSAGE -->

                <div id="adminRegisterMessage" aria-live="polite">

                    <?php if (!empty($success)) { ?>

                        <p style="color:green;">
                            <?php echo htmlspecialchars($success); ?>
                        </p>

                    <?php } ?>

                </div>



                <!-- BUTTONS -->

                <p class="center">

                    <button type="submit" name="register">
                        ✅ Create Admin Account
                    </button>

                    <button type="reset">
                        Clear Form
                    </button>

                </p>


            </form>

        </section>



        <!-- LOGIN LINK -->

        <section class="registration-card">

            <h3>Already Have an Account?</h3>

            <p>
                <a href="login.php">🔐 Login to Admin Account</a>
            </p>

        </section>



        <!-- OTHER REGISTRATION LINKS -->

        <section class="registration-card">

            <h3>Register as Another User</h3>

            <p>
                <a href="customer-register.php">
                    👤 Customer Registration
                </a>
            </p>

            <p>
                <a href="driver-register.php">
                    👨‍✈️ Driver Registration
                </a>
            </p>

            <p>
                <a href="worker-register.php">
                    🔧 Worker Registration
                </a>
            </p>

        </section>



        <!-- BACK TO HOME -->

        <section class="center">

            <p>
                <a href="index.php">← Back to Home</a>
            </p>

        </section>


    </main>



    <!-- TOP BUTTON -->

    <a href="#top" class="admin-help">↑ Top</a>



    <!-- FOOTER -->

    <footer>

        <h3>Easy Car Rental</h3>

        <p>Your Journey, Our Responsibility</p>

        <p>

            📞 Phone: +880 1XXXXXXXXX

            <br>

            📧 Email: info@easycarrental.com

            <br>

            📍 Dhaka, Bangladesh

        </p>


        <p>

            <a href="index.php">Home</a> |

            <a href="login.php">Login</a> |

            <a href="contact.php">Contact</a>

        </p>


        <p>
            <b>© 2026 Easy Car Rental. All Rights Reserved.</b>
        </p>

    </footer>


</body>

</html>
