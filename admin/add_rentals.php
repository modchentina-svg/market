<?php
require '../db_connect.php';
require 'header.php';
session_start();

// ดึงรายการโซนทั้งหมด
$zones = [];
$zoneQuery = "SELECT zone_id, zone_detail FROM maket_zone ORDER BY zone_detail ASC";
$zoneResult = $conn->query($zoneQuery);
if (!$zoneResult) {
    die("Query Error (zone): " . $conn->error);
}
while ($row = $zoneResult->fetch_assoc()) {
    $zones[] = $row;
}

// ดึงรายชื่อผู้ใช้ทั้งหมด
$users = [];
$userQuery = "SELECT user_id, user_name FROM user ORDER BY user_name ASC";
$userResult = $conn->query($userQuery);
if (!$userResult) {
    die("Query Error (user): " . $conn->error);
}
while ($row = $userResult->fetch_assoc()) {
    $users[] = $row;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_POST['user_id'] ?? 0);
    $zone_id = intval($_POST['zone_id'] ?? 0);
    $start_date = $_POST['start_date'] ?? '';
    $rental_status = intval($_POST['rental_stadtus'] ?? 0);

    if ($user_id === 0) {
        $error = "กรุณาเลือกผู้ใช้";
    } elseif ($zone_id === 0) {
        $error = "กรุณาเลือกโซน";
    } elseif (empty($start_date)) {
        $error = "กรุณาระบุวันที่เริ่มต้น";
    }

    if ($error === "") {
        $insertSql = "INSERT INTO rentals (user_id, zone_id, start_date, rental_stadtus) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("iisi", $user_id, $zone_id, $start_date, $rental_status);

        if ($stmt->execute()) {
            header("Location: manage_rentals.php");
            exit;
        } else {
            $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ເພີ່ມການເຊົ່າໃໝ່</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Saysettha OT', sans-serif;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>➕ ເພີ່ມການເຊົ່າໃໝ່</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">👤 ຜູ້ໃຊ້</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- ເລືອກຜູ້ໃຊ້ --</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['user_id'] ?>" <?= (isset($_POST['user_id']) && $_POST['user_id'] == $u['user_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['user_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">📍 ໂຊນ</label>
            <select name="zone_id" class="form-select" required>
                <option value="">-- ເລືອກໂຊນ --</option>
                <?php foreach ($zones as $z): ?>
                    <option value="<?= $z['zone_id'] ?>" <?= (isset($_POST['zone_id']) && $_POST['zone_id'] == $z['zone_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($z['zone_detail']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">📅 ວັນທີ່ເລີ່ມຕົ້ນ</label>
            <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">📌 ສະຖານະ</label>
            <select name="rental_stadtus" class="form-select" required>
                <option value="0" <?= (isset($_POST['rental_stadtus']) && $_POST['rental_stadtus'] == '0') ? 'selected' : '' ?>>ລໍຖ້າດໍາເນີນ</option>
                <option value="1" <?= (isset($_POST['rental_stadtus']) && $_POST['rental_stadtus'] == '1') ? 'selected' : '' ?>>ຢືນຢັນແລ້ວ</option>
                <option value="2" <?= (isset($_POST['rental_stadtus']) && $_POST['rental_stadtus'] == '2') ? 'selected' : '' ?>>ຍົກເລີກ</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">💾 ບັນທຶກ</button>
        <a href="manage_rentals.php" class="btn btn-secondary">↩️ ກັບ</a>
    </form>
</div>
</body>
</html>
