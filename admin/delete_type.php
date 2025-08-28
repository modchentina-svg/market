<?php
require '../db_connect.php';
$id = $_GET['id'];
$conn->query("DELETE FROM type_zone WHERE type_id = $id");
header("Location: manage_types.php");
exit;
?>
