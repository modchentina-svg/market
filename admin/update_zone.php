<?php
require 'db_connect.php';

$id = $_POST['zone_id'];
$type_id = $_POST['type_id'];
$sizes = $_POST['sizes'];
$rental_price = $_POST['rental_price'];
$zone_detail = $_POST['zone_detail'];
$statuss = $_POST['statuss'];

if (!empty($_FILES['images']['name'])) {
    $image = $_FILES['images']['name'];
    move_uploaded_file($_FILES['images']['tmp_name'], "uploads/" . $image);
    $sql = "UPDATE maket_zone SET 
            type_id='$type_id', images='$image', sizes='$sizes',
            rental_price='$rental_price', zone_detail='$zone_detail', statuss='$statuss'
            WHERE zone_id=$id";
} else {
    $sql = "UPDATE maket_zone SET 
            type_id='$type_id', sizes='$sizes',
            rental_price='$rental_price', zone_detail='$zone_detail', statuss='$statuss'
            WHERE zone_id=$id";
}

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
