<?php include "../control/wroker_register_control.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Worker Registration - Easy Car Rental</title>
    <link rel="stylesheet" href="./css/worker-register.css">
</head>

<body>

    <h1 align="center">EASY CAR RENTAL</h1>
    <h2 align="center">Worker Registration Form</h2>

    <form action="" method="post" enctype="multipart/form-data" novalidate>

        <fieldset>
            <legend><b>Personal Information</b></legend>

            <br>

            <label for="name"><b>Full Name:</b></label>
            <br>
            <input type="text" id="name" name="name"
                   placeholder="Enter your full name"
                   value="<?php echo htmlspecialchars($name); ?>">
            <span id="nameError"><?php echo $nameError; ?></span>
            <br><br>

            <label for="email"><b>Email:</b></label>
            <br>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email"
                   value="<?php echo htmlspecialchars($email); ?>">
            <span id="emailError"><?php echo $emailError; ?></span>
            <br><br>

            <label for="phone"><b>Phone Number:</b></label>
            <br>
            <input type="tel" id="phone" name="phone"
                   placeholder="01XXXXXXXXX"
                   value="<?php echo htmlspecialchars($phone); ?>">
            <span id="phoneError"><?php echo $phoneError; ?></span>

            <br><br>

            <label for="address"><b>Address:</b></label>
            <br>
            <textarea id="address" name="address" rows="3" cols="30"
                      placeholder="Enter your address"><?php echo htmlspecialchars($address); ?></textarea>
            <span id="addressError"><?php echo $addressError; ?></span>
            <br><br>

            <b>Gender:</b>
            <br>

            <input type="radio" id="male" name="gender" value="male"
                   <?php if ($gender == "male") echo "checked"; ?>>
            <label for="male">Male</label>

            <input type="radio" id="female" name="gender" value="female"
                   <?php if ($gender == "female") echo "checked"; ?>>
            <label for="female">Female</label>

            <input type="radio" id="other" name="gender" value="other"
                   <?php if ($gender == "other") echo "checked"; ?>>
            <label for="other">Other</label>

            <span id="genderError"><?php echo $genderError; ?></span>
            <br><br>
        </fieldset>

        <br>

        <fieldset>
            <legend><b>Account Information</b></legend>

            <br>

            <label for="username"><b>Username:</b></label>
            <br>
            <input type="text" id="username" name="username"
                   placeholder="Choose a username"
                   value="<?php echo htmlspecialchars($username); ?>">
            <span id="usernameError"><?php echo $usernameError; ?></span>
            <br><br>

            <label for="password"><b>Password:</b></label>
            <br>
            <input type="password" id="password" name="password"
                   placeholder="Enter your password">
            <span id="passwordError"><?php echo $passwordError; ?></span>
            <br><br>

            <label for="confirm_password"><b>Confirm Password:</b></label>
            <br>
            <input type="password" id="confirm_password"
                   name="confirm_password"
                   placeholder="Re-enter your password">
            <span id="confirmPasswordError"><?php echo $confirmPasswordError; ?></span>

            <br><br>
        </fieldset>

        <br>

        <fieldset>
            <legend><b>Rental Preferences</b></legend>

            <br>

            <label for="car_type"><b>Preferred Car Type:</b></label>
            <br>

            <select id="car_type" name="car_type">
                <option value="">-- Select Car Type --</option>
                <option value="sedan" <?php if ($car_type == "sedan") echo "selected"; ?>>Sedan</option>
                <option value="suv" <?php if ($car_type == "suv") echo "selected"; ?>>SUV</option>
                <option value="hatchback" <?php if ($car_type == "hatchback") echo "selected"; ?>>Hatchback</option>
                <option value="luxury" <?php if ($car_type == "luxury") echo "selected"; ?>>Luxury Car</option>
            </select>
            <span id="carTypeError"><?php echo $carTypeError; ?></span>
            <br><br>

            <label for="license"><b>Driving License Number:</b></label>
            <br>
            <input type="text" id="license" name="license"
                   placeholder="Enter license number"
                   value="<?php echo htmlspecialchars($license); ?>">
            <span id="licenseError"><?php echo $licenseError; ?></span>
            <br><br>

            

            <label for="file"><b>Upload File:</b></label>
            <br>
            <input type="file" id="file" name="file">
            <span id="fileError"><?php echo $fileError; ?></span>
            <br><br>
        </fieldset>

        <br>

        <input type="submit" name="submit" value="Register" class="btn">
        <input type="reset" value="Reset" class="btn">

        <p>
            Already have an account?
            <a href="login.php">Login Here</a>
        </p>

        <a href="index.php" class="home-link">Back to Home</a>

    </form>

</body>

</html>