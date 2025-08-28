<?php
require 'db_connect.php';

$type_id = $_POST['type_id'];
$sizes = $_POST['sizes'];
$rental_price = $_POST['rental_price'];
$zone_detail = $_POST['zone_detail'];
$statuss = $_POST['statuss'];

$image = $_FILES['images']['name'];
$tmp = $_FILES['images']['tmp_name'];
move_uploaded_file($tmp, "uploads/" . $image);

$sql = "INSERT INTO maket_zone (type_id, images, sizes, rental_price, zone_detail, statuss)
        VALUES ('$type_id', '$image', '$sizes', '$rental_price', '$zone_detail', '$statuss')";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
