
<?php

include __DIR__ . "/../control/login-validation.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Easy Car Rental</title>

    <link rel="stylesheet" href="style-login.css">
    <script src="../js/login.js" defer></script>

</head>

<body id="top">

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

        <p><b>Your Journey, Our Responsibility</b></p>

    </header>


    <nav>

        <a href="index.php">Home</a>
        <a href="cars.php">Available Cars</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
        <a href="login.php" class="active">Login</a>

    </nav>


    <main>


        <!-- LOGIN SECTION -->

        <section class="login-card">

            <h2>🔐 Login to Your Account</h2>

            <p class="intro-text">
                Welcome back to <b>Easy Car Rental</b>.
                Please enter your account information to continue.
            </p>


            <form id="loginForm" action="" method="POST"
                  enctype="multipart/form-data" novalidate>

                <fieldset>

                    <legend>Account Login</legend>


                    <!-- EMAIL -->

                    <p>

                        <label for="email">Email Address:</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($email); ?>"
                            autocomplete="off"
                            required
                        >

                    </p>

                    <p style="color:red;">

                        <?php echo htmlspecialchars($emailError); ?>

                    </p>


                    <!-- REMEMBER ME -->
                   <label for="remember_email"
       style="display: flex; flex-direction: row; align-items: center; gap: 8px; width: fit-content; margin: 10px 0;">

    <input
        type="checkbox"
        id="remember_email"
        name="remember_email"
        value="yes"
        style="width: 16px; height: 16px; margin: 0; padding: 0;"
        <?php if (isset($_COOKIE["remember_email"])) echo "checked"; ?>
    >

    <span>Remember Me</span>

</label>

                    <!-- PASSWORD -->

                    <p>

                        <label for="password">Password:</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </p>

                    <p style="color:red;">

                        <?php echo htmlspecialchars($passwordError); ?>

                    </p>


                    <!-- ROLE -->

                    <p>

                        <label for="role">Select Your Role:</label>

                        <select id="role" name="role" required>

                            <option value="">-- Select Role --</option>

                            <option value="admin"
                                <?php if ($role == "admin") echo "selected"; ?>>
                                Admin
                            </option>

                            <option value="customer"
                                <?php if ($role == "customer") echo "selected"; ?>>
                                Customer
                            </option>

                            <option value="driver"
                                <?php if ($role == "driver") echo "selected"; ?>>
                                Driver
                            </option>

                            <option value="worker"
                                <?php if ($role == "worker") echo "selected"; ?>>
                                Worker
                            </option>

                        </select>

                    </p>

                    <p style="color:red;">

                        <?php echo htmlspecialchars($roleError); ?>

                    </p>


                    <!-- BACKGROUND IMAGE UPLOAD -->

                    <p>

                        <label for="myfile">
                            Upload Background Image:
                        </label>

                        <input
                            type="file"
                            id="myfile"
                            name="myfile"
                            accept="image/jpeg, image/png, image/webp"
                        >

                    </p>

                    <p style="color:red;">

                        <?php echo htmlspecialchars($fileError); ?>

                    </p>


                    <!-- SUCCESS MESSAGE -->

                    <div id="loginMessage" aria-live="polite">

                        <?php if (!empty($success)) { ?>

                            <p style="color:green;">

                                <?php echo htmlspecialchars($success); ?>

                            </p>

                        <?php } ?>

                    </div>


                    <!-- BUTTONS -->

                    <div class="button-group center">

                        <button type="submit" name="login">

                            🔓 Login

                        </button>

                        <button type="reset" class="reset-button">

                            Clear

                        </button>

                    </div>


                    <!-- FORGOT PASSWORD -->

                    <p class="forgot-link center">

                        <a href="#">Forgot Password?</a>

                    </p>


                </fieldset>

            </form>

        </section>



        <!-- REGISTRATION SECTION -->

        <section class="registration-card">

            <h2>New to Easy Car Rental?</h2>

            <p class="intro-text">
                Create an account according to your role.
            </p>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>User Type</th>
                            <th>Purpose</th>
                            <th>Registration</th>

                        </tr>

                    </thead>


                    <tbody>

                        <tr>

                            <td>👤 Customer</td>

                            <td>Rent and book vehicles</td>

                            <td>

                                <a href="customer-register.php">
                                    Register as Customer
                                </a>

                            </td>

                        </tr>


                        <tr>

                            <td>👨‍✈️ Driver</td>

                            <td>Manage assigned trips</td>

                            <td>

                                <a href="driver-register.php">
                                    Register as Driver
                                </a>

                            </td>

                        </tr>


                        <tr>

                            <td>🔧 Worker</td>

                            <td>Inspect and maintain vehicles</td>

                            <td>

                                <a href="worker-register.php">
                                    Register as Worker
                                </a>

                            </td>

                        </tr>


                        <tr>

                            <td>👨‍💼 Admin</td>

                            <td>Manage the complete system</td>

                            <td>

                                <a href="admin-register.php">
                                    Admin Registration
                                </a>

                            </td>

                        </tr>


                    </tbody>

                </table>

            </div>

        </section>



        <!-- SECURITY SECTION -->

        <section class="security-card">

            <h2>🔒 Secure Access</h2>

            <p>
                Your account information is protected.
                Please do not share your password with anyone.
            </p>

            <p>
                Each user will have access to features
                according to their assigned role.
            </p>

            <p class="back-link center">

                <a href="index.php">← Back to Home</a>

            </p>

        </section>


    </main>


    <a href="#top" class="login-help">↑ Top</a>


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


        <p class="footer-links">

            <a href="index.php">Home</a> |

            <a href="about.php">About</a> |

            <a href="contact.php">Contact</a>

        </p>


        <p>

            <b>© 2026 Easy Car Rental. All Rights Reserved.</b>

        </p>

    </footer>


</body>

</html>
