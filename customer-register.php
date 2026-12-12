<?php
require_once __DIR__ . "/../control/customer-register-control.php";
?>

<!DOCTYPE html>
<html>

<head>

    <title>Easy Car Rental - Customer Registration</title>

    <link rel="stylesheet" href="./css/customer-register.css">

</head>

<body>

    <h1>EASY CAR RENTAL</h1>

    <p class="tagline">Your Journey, Our Responsibility</p>

    <hr>

    <h2>Customer Registration Form</h2>


    <form class="form-box"
          id="registerForm"
          action=""
          method="post"
          enctype="multipart/form-data"
          novalidate>


        <!-- Full Name -->

        <div class="form-group">

            <label for="fullname">Full Name:</label>

            <input type="text"
                   id="fullname"
                   name="fullname"
                   value="<?php echo htmlspecialchars($fullname); ?>">

            <p id="fullnameerror" style="color:red;">
                <?php echo $fullnameErr; ?>
            </p>

        </div>


        <!-- Email -->

        <div class="form-group">

            <label for="email">Email:</label>

            <input type="email"
                   id="email"
                   name="email"
                   value="<?php echo htmlspecialchars($email); ?>">

            <p id="emailerror" style="color:red;">
                <?php echo $emailErr; ?>
            </p>

        </div>


        <!-- Phone -->

        <div class="form-group">

            <label for="phone">Phone Number:</label>

            <input type="tel"
                   id="phone"
                   name="phone"
                   value="<?php echo htmlspecialchars($phone); ?>">

            <p id="phoneerror" style="color:red;">
                <?php echo $phoneErr; ?>
            </p>

        </div>


        <!-- Date of Birth -->

        <div class="form-group">

            <label for="dob">Date of Birth:</label>

            <input type="date"
                   id="dob"
                   name="dob"
                   value="<?php echo htmlspecialchars($dob); ?>">

            <p id="doberror" style="color:red;">
                <?php echo $dobErr; ?>
            </p>

        </div>


        <!-- Gender -->

        <div class="form-group">

            <label>Gender:</label>

            <input type="radio"
                   id="male"
                   name="gender"
                   value="Male"
                   <?php if ($gender == "Male") echo "checked"; ?>>

            <label for="male">Male</label>


            <input type="radio"
                   id="female"
                   name="gender"
                   value="Female"
                   <?php if ($gender == "Female") echo "checked"; ?>>

            <label for="female">Female</label>


            <input type="radio"
                   id="other"
                   name="gender"
                   value="Other"
                   <?php if ($gender == "Other") echo "checked"; ?>>

            <label for="other">Other</label>


            <p id="gendererror" style="color:red;">
                <?php echo $genderErr; ?>
            </p>

        </div>


        <!-- Address -->

        <div class="form-group">

            <label for="address">Address:</label>

            <textarea id="address"
                      name="address"
                      rows="3"><?php echo htmlspecialchars($address); ?></textarea>

            <p id="addresserror" style="color:red;">
                <?php echo $addressErr; ?>
            </p>

        </div>


        <!-- Driving License -->

        <div class="form-group">

            <label for="license">Driving License:</label>

            <input type="text"
                   id="license"
                   name="license"
                   value="<?php echo htmlspecialchars($license); ?>">

            <p id="licenseerror" style="color:red;">
                <?php echo $licenseErr; ?>
            </p>

        </div>


        <!-- NID -->

        <div class="form-group">

            <label for="nid">NID Number:</label>

            <input type="text"
                   id="nid"
                   name="nid"
                   value="<?php echo htmlspecialchars($nid); ?>">

            <p id="niderror" style="color:red;">
                <?php echo $nidErr; ?>
            </p>

        </div>


        <!-- Username -->

        <div class="form-group">

            <label for="username">Username:</label>

            <input type="text"
                   id="username"
                   name="username"
                   value="<?php echo htmlspecialchars($username); ?>">

            <p id="usernameerror" style="color:red;">
                <?php echo $usernameErr; ?>
            </p>

        </div>


        <!-- Password -->

        <div class="form-group">

            <label for="password">Password:</label>

            <input type="password"
                   id="password"
                   name="password">

            <p id="passworderror" style="color:red;">
                <?php echo $passwordErr; ?>
            </p>

        </div>


        <!-- Confirm Password -->

        <div class="form-group">

            <label for="confirm_password">Confirm Password:</label>

            <input type="password"
                   id="confirm_password"
                   name="confirm_password">

            <p id="confirmerror" style="color:red;">
                <?php echo $confirm_passwordErr; ?>
            </p>

        </div>


        <!-- Photo Upload -->

        <div class="form-group">

            <label for="photo">Upload Your Photo:</label>

            <input type="file"
                   id="photo"
                   name="photo">

            <p id="photoerror" style="color:red;">
                <?php echo $photoErr; ?>
            </p>

        </div>


        <!-- Terms and Conditions -->

        <div class="terms">

            <input type="checkbox"
                   id="terms"
                   name="terms"
                   value="accepted"
                   <?php if (isset($_POST["terms"])) echo "checked"; ?>>

            <label for="terms">
                I agree to the terms and conditions.
            </label>

            <p id="termserror" style="color:red;">
                <?php echo $termsErr; ?>
            </p>

        </div>


        <!-- Buttons -->

        <div class="button-group">

            <input type="submit"
                   id="submit"
                   name="submit"
                   value="Register">

            <input type="reset"
                   id="reset"
                   value="Reset">

        </div>


        <p class="links">

            Already have an account?
            <a href="../../login.php">Login Here</a>

            <br>

            <a href="../../index.php">Back to Home</a>

        </p>


    </form>


    <script src="./js/customer-register.js"></script>

</body>

</html>