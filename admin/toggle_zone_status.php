<?php
require '../db_connect.php';

if (isset($_GET['id'])) {
    $zone_id = intval($_GET['id']);

    // ดึงสถานะปัจจุบัน
    $sql = "SELECT statuss FROM maket_zone WHERE zone_id = $zone_id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if ($row) {
        $new_status = $row['statuss'] == 1 ? 0 : 1;
        $update = "UPDATE maket_zone SET statuss = $new_status WHERE zone_id = $zone_id";
        $conn->query($update);
    }
}

header("Location: manage_zones.php");
exit;
?>
