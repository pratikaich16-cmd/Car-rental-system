`<?php
$name = $_GET["name"] ?? "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Registration Successfull</title>
</head>
<body>
    <h1>Driver Registration Successfull</h1>
    <p>Full Name:<?php echo htmlspecialchars($name); ?></p>

</body>
