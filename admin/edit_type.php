<?php
require '../db_connect.php';
require 'header.php';

if (!isset($_GET['id'])) {
    echo "ບໍ່ພົບຂໍ້ມູນ ID";
    exit;
}

$type_id = intval($_GET['id']);
$success_message = '';
$error_message = '';

// ดึงข้อมูลปัจจุบัน
$stmt = $conn->prepare("SELECT * FROM type_zone WHERE type_id = ?");
$stmt->bind_param("i", $type_id);
$stmt->execute();
$result = $stmt->get_result();
$type = $result->fetch_assoc();

if (!$type) {
    echo "ບໍ່ພົບຂໍ້ມູນທີ່ຈະແກ້ໄຂ";
    exit;
}

// เมื่อ submit ฟอร์ม
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type_name = trim($_POST['type_name']);

    if (!empty($type_name)) {
        $update_stmt = $conn->prepare("UPDATE type_zone SET type_name = ? WHERE type_id = ?");
        $update_stmt->bind_param("si", $type_name, $type_id);

        if ($update_stmt->execute()) {
            $success_message = "✅ ແກ້ໄຂຂໍ້ມູນສຳເລັດ!";
            // รีเฟรชข้อมูล
            $type['type_name'] = $type_name;
        } else {
            $error_message = "❌ ແກ້ໄຂຂໍ້ມູນຜິດພາດ!";
        }
    } else {
        $error_message = "❗ ກະລຸນາປ້ອນຊື່ປະເພດ!";
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ແກ້ໄຂປະເພດ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">ແກ້ໄຂປະເພດໂຊນ</h2>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">ຊື່ປະເພດ</label>
            <input type="text" name="type_name" class="form-control" value="<?= htmlspecialchars($type['type_name']) ?>" required>
        </div>
        <button type="submit" class="btn btn-success">💾 ບັນທຶກ</button>
        <a href="manage_types.php" class="btn btn-secondary">↩ ກັບຄືນ</a>
    </form>
</div>
</body>
</html>
