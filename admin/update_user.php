<?php
require 'db_connect.php';

$id = $_POST['user_id'];
$name = $_POST['user_name'];
$phone = $_POST['user_phone'];
$email = $_POST['user_email'];
$password = $_POST['user_password'];
$address = $_POST['user_address'];

$sql = "UPDATE user SET 
        user_name='$name', 
        user_phone='$phone',
        user_email='$email', 
        user_password='$password', 
        user_address='$address'
        WHERE user_id=$id";

if ($conn->query($sql)) {
    header("Location: manage_users.php");
} else {
    echo "Error: " . $conn->error;
}
?>
