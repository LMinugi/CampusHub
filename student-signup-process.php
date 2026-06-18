<?php
require "connection.php";

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$institute = $_POST["institute"];
$email = $_POST["email"];
$password = $_POST["password"];

$pattern = "/^[A-Z][a-z]{2,29}$/"; // Regex for First Name and Last Name

if(empty($fname)){
    echo("Please enter your first name.");
}elseif (!preg_match($pattern, $fname)) {
    echo ("Invalid first name");
}elseif (empty($lname)) {
    echo("Please enter your last name");
}elseif (!preg_match($pattern, $lname)) {
    echo("Invalid last name");
}elseif($institute == "0"){    
echo("Please select your institute");
}elseif(empty($email)){
    echo("Please enter your email");
}elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo("Invalid Email Address");
}elseif (empty($password)) {
    echo("Please enter your password");
}else{

$rs = Database::search("SELECT * FROM `student` WHERE `email`='$email'");
$num = $rs->num_rows;

if ($num > 0){
    echo("This email address is already registered. please use different email address.");

}else {
    $date = new DateTime();
    $timezone = new DateTimeZone("Asia/Colombo");
    $date->setTimezone($timezone);
    $joined_date = $date->format("y-m-d");

    Database::iud("INSET INTO `student`(`fname`,`lname`,`institute_id`,`email`,`password`,`joined_date`,`status_id`)
    VALUES ('$fname','$lname','$institute','$email','$password','$joined_date','1')");
    echo("success");
}

}
?>