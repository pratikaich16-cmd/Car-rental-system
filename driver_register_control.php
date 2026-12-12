<?php

$name="";
$email="";
$phone="";
$address="";
$LicenceNum="";
$exprdate="";
$exprience="";
$pass="";
$photo="";


$nameErr="";
$emailErr="";
$phoneErr="";
$addressErr="";
$LicenceNumErr="";
$dateErr="";
$exprienceErr="";
$passErr="";
$photoErr="";
$successMsg="";


function test_input($data){
    $data=trim($data);
    return $data;
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=test_input($_POST["name"]?? "");
    $email=test_input($_POST["email"]?? "");
    $phone=test_input($_POST["phone"]?? "");
    $address=test_input($_POST["address"]?? "");
    $LicenceNum=test_input($_POST["license"]?? "");
    $exprdate=$_POST["expirydate"]??"";
    $exprience=$_POST["experience"]?? "";
    $pass=test_input($_POST["password"]?? "");


if(empty($name)){
    $nameErr="Enter the full name";
}
else if(!ctype_alpha(str_replace(" ", "", $name))){
    $nameErr="Only Letters are allowed";
}
else if(strlen($name) <= 6){
    $nameErr = "Name must be greater than 6 characters";
}

if(empty($email)){
    $emailErr="Enter the email address";
}
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $emailErr="Invalid Email format";
}

if(empty($phone)){
  $phoneErr="Enter the Phone number";
}
elseif(!preg_match("/^(?:\+8801|01)[3-9][0-9]{8}$/",$phone)){
    $phoneErr="Invalid phone number ";
}

if(empty($address)){
    $addressErr="Enter the full address";
}

elseif(!preg_match("/^[A-Za-z0-9\s,.\-\/#]+$/",$address)){
    $addressErr="Enter the proper address also add house No";
}

if(empty($LicenceNum)){
    $LicenceNumErr="Please Enter the Licence Number";
}
else if(!ctype_digit($LicenceNum)){
    $LicenceNumErr="Enter Integer number";
}
elseif(strlen($LicenceNum)>10){
    $LicenceNumErr="Invalid number length";
}


if(empty($exprdate)){
    $dateErr="Enter the date of expiry";
}
elseif($exprdate<=date("Y-m-d")){
    $dateErr="Invalid date";
}


if(empty($exprience)){
    $exprienceErr="Select the Experience";
}

elseif(in_array($exprience, ["1-3y"])){
    $exprienceErr = "You are not eligible for the company";
}

if(empty($pass)){
    $passErr="Enter the password";
}
elseif(!preg_match("/[A-Z]/",$pass)){
    $passErr="Enter at least one Capital latter";
}
elseif(!preg_match("/[a-z]/",$pass)){
    $passErr="Enter at least one small Latter";
}
elseif(!preg_match("/[0-9]/",$pass)){
    $passErr="Enter at least one number 0 to 9";
}
elseif(!preg_match("/[@%$]/",$pass)){
$passErr="At least Enter one  this special symbol (@,%,$)";
}

if(!isset($_FILES["photo"]) ||$_FILES["photo"]["error"]==UPLOAD_ERR_NO_FILE){
    $photoErr="Please Select a Photo";
}

else{
 
$photo=$_FILES["photo"];

if($photo["error"] !== UPLOAD_ERR_OK){
    $photoErr="file upload failed";
}
elseif($photo["size"]>10*1024*1024){
    $photoErr="photo size should be under 10 MB";
}
else{
    $extenstion=pathinfo($photo["name"],PATHINFO_EXTENSION);
    $newFilename="driver_".time()."_".uniqid().".".$extenstion;

    $upload=__DIR__."/../upload/";
    $target=$upload.$newFilename;



}


}


if(
    empty($nameErr) &&
    empty($emailErr)&&
    empty($phoneErr)&&
    empty($addressErr)&&
    empty($LicenceNumErr)&&
    empty($dateErr)&&
    empty($exprienceErr)&&
    empty($passErr)&&
    empty($photoErr)
    
)
{
    if (move_uploaded_file($photo["tmp_name"], $target)) {

    $successMsg = "Photo uploaded successfully";
    header("Location: submit.php?name=" . urlencode($name));

}
else {

    $photoErr = "Unable to save uploaded file";

}
   
}



}







?>