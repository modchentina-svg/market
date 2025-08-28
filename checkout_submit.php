<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $zone_id = $_POST['zone_id'];
    $name = $_POST['first_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    // ดึงราคาเช่าจาก zone
    $zone = $conn->prepare("SELECT rental_price FROM maket_zone WHERE zone_id = ?");
    $zone->bind_param("i", $zone_id);
    $zone->execute();
    $result = $zone->get_result()->fetch_assoc();
    $price = $result['rental_price'];

    $slipName = '';
    if ($_FILES['transfer_slip']['error'] === 0) {
        $slipName = uniqid() . "_" . basename($_FILES['transfer_slip']['name']);
        move_uploaded_file($_FILES['transfer_slip']['tmp_name'], "uploads/" . $slipName);
    }

    $stmt = $conn->prepare("INSERT INTO rentals (zone_id, customer_name, user_address, costomer_phone, start_ate, end_date, rental_stadtus, rental_price, transfer_slip) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?)");
    $stmt->bind_param("isssssds", $zone_id, $name, $address, $phone, $start, $end, $price, $slipName);

    if ($stmt->execute()) {
        echo "<script>alert('ສຳເລັດ'); location.href='index.php';</script>";
    } else {
        echo "ບັນທຶກບໍ່ສຳເລັດ";
    }
}
