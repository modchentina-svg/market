<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "market";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
  die("ການເຊື່ອມຕໍ່ລົ້ມເລວ: " . $conn->connect_error);
}


?>
