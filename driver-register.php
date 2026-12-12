<?php include "../control/driver_register_control.php" ?>

<!DOCTYPE html>
<html>
<head>
    <title>Driver Registration-Easy Car Rental</title>
    <link rel="stylesheet" href="../../driver-register-css/style-driver-reg.css">
</head>
<body>

<header class="nevbar">
    <h2>Easy Car Rental</h2>
    <nav>
        <a href="index.php">Home</a>
        <a>|</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<div id="centerbox">

<h1>Driver Registration</h1>
<p>Join our team and become a part of Easy Car Rental</p>
<hr>

<form id="driverForm" action="" method="post" enctype="multipart/form-data">

<div class="formgrid">

<div>

    <label for="name">Full Name :</label><br>
    <input type="text" id="name" name="name" placeholder="Enter Your Full Name" value="<?php echo htmlspecialchars($name); ?>">
     

    
    <p id="namemss"> <span><?php echo $nameErr; ?> </span></p>

    <br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" placeholder="Enter Your Email address" value="<?php echo htmlspecialchars($email);?>">
<p id="emailmss"> <span><?php echo $emailErr ?></span> </p>
    <br><br>

    <label for="phone">Phone:</label><br>
    <input type="text" id="phone" name="phone" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($phone);?>">
    <p><span><?php echo $phoneErr ?></span></p>
    <br><br>

    <label for="address">Address:</label><br>
    <textarea id="address" name="address" rows="4" cols="30" placeholder="Enter the address" ><?php echo htmlspecialchars($address); ?></textarea>
    <p><span><?php echo $addressErr; ?></span></p>
    <br><br>

</div>

<div>

    <label for="dvli">Driving License Number :</label><br>
    <input type="text" id="dvli" name="license" placeholder="Enter your driving license number" value="<?php echo htmlspecialchars("$LicenceNum"); ?>">
     <p><span><?php echo $LicenceNumErr; ?></span></p>
    <br><br>

    <label for="expirydate">License Expiry Date :</label><br>
    <input type="date" id="expirydate" name="expirydate" value="<?php echo htmlspecialchars($exprdate); ?>">
    <p><span><?php echo $dateErr ; ?></span></p>

    <br><br>

    <label for="expri">Driving Experience (Years):</label><br>

    <select id="expri" name="experience"  >
        <option value="" >Select experience</option>
        <option value="1-3y" <?php if($exprience=="1-3y") echo "selected"; ?>>1-3 Year</option>
        <option value="3-7y" <?php if($exprience=="3-7y") echo "selected"; ?> >3-7 Year</option>
        <option value="7-10y" <?php if($exprience=="7-10y") echo "selected"; ?>>7-10 Year</option>
        <option value="10y" <?php if($exprience=="10y") echo "selected"; ?>>More than 10 Years</option>
    </select>
    <p><span><?php echo $exprienceErr; ?></span></p>


    <br><br>

    <label for="pass">Password:</label><br>
    <input type="password" id="pass" name="password" placeholder="Create a strong Password" value="<?php echo htmlspecialchars($pass);?>">
     <p id="passmss"><span><?php echo $passErr ;?></span>  </p>
     
    <br><br>

</div>

</div>


<!--
<div id="mathVerification">
    <h3>Human Verification</h3>
    <p>Solve this question to submit your registration:</p>
    <h2 id="question"></h2>
    <input type="number" id="answer" name="answer" placeholder="Enter your answer">
    <p id="message"></p>
</div>
-->

<label for="photo">Upload your photo:</label>
<input type="file" id="photo" name="photo" >

<p><span><?php echo $photoErr ; ?></span></p>
<p><span><?php echo $successMsg ; ?></span></p>

<div class="button-group">

    <input type="submit" id="submit" value="Submit">

    <input type="reset" id="resetBtn" value="Reset">

</div>

<br><br>

<p>Already have an account?
<a href="login.php" id="link">Login</a>
</p>

<hr>

</form>

</div>

<p id="lasttext">Easy Car Rental - Your Journey, Our Responsibility</p>
<p id="lasttext">Contact us with Number : 01827911475</p>

<script src="../../driver-register-js/driver-register.js"></script>

</body>
</html>
