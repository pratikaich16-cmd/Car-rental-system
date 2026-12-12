<?php
$name = $_GET["name"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
</head>
<body>
    <h1>Customer Registration  is Successful</h1>
    <p>Full Name: <?php echo htmlspecialchars($name); ?></p>
    <a href="index.php">Back to Home</a>
</body>
</html>