<?php
require '../db_connect.php';
require 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ໄອດີບໍ່ຖືກຕ້ອງ");
}

$payment_id = intval($_GET['id']);

// ດຶງຂໍ້ມູນການຈ່າຍເງີນທີ່ມີເລກ ID ນີ້
$sql = "SELECT * FROM payment WHERE payment_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("ບໍ່ພົບຂໍ້ມູນທີ່ຈະແກ້ໄຂ");
}

$payment = $result->fetch_assoc();

// ກົດບັນທຶກ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = $_POST['payment_status'];

    $update = $conn->prepare("UPDATE payment SET payment_status = ? WHERE payment_id = ?");
    $update->bind_param("si", $new_status, $payment_id);

    if ($update->execute()) {
        header("Location: manage_payments.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>ບໍ່ສາມາດອັບເດດຂໍ້ມູນໄດ້</div>";
    }
}
?>

<style>
    body, label, select, input, button {
        font-family: 'Phetsarath OT', sans-serif;
    }
</style>

<div class="container mt-5">
    <h2 class="mb-4">✏️ ແກ້ໄຂສະຖານະການຈ່າຍເງິນ</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ເລກທີການຈ່າຍເງິນ:</label>
            <input type="text" class="form-control" value="<?= $payment['payment_id'] ?>" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">ສະຖານະ:</label>
            <select name="payment_status" class="form-select" required>
                <option value="0" <?= $payment['payment_status'] == '0' ? "selected" : "" ?>>ຍັງບໍ່ທັນກວດສອບ</option>
                <option value="1" <?= $payment['payment_status'] == '1' ? "selected" : "" ?>>ຢືນຢັ້ນແລ້ວ</option>
                <option value="2" <?= $payment['payment_status'] == '2' ? "selected" : "" ?>>ປະຕິເສດ</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">💾 ບັນທຶກການແກ້ໄຂ</button>
        <a href="manage_payments.php" class="btn btn-secondary">ຍ້ອນກັບ</a>
    </form>
</div>
