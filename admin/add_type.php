<?php
require '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type_name = trim($_POST['type_name']);
    $stmt = $conn->prepare("INSERT INTO type_zone (type_name) VALUES (?)");
    $stmt->bind_param("s", $type_name);
    if ($stmt->execute()) {
        header("Location: manage_types.php");
        exit;
    } else {
        $error = "ไม่สามารถเพิ่มข้อมูลได้: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>เพิ่มประเภทโซน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body,h2{
     font-family: 'Saysettha OT', sans-serif;
    }
  </style>
</head>
<body>
<div class="container mt-5">
    <h2>ເພີ່ມປະເພດໂຊນ</h2>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ຊື່ປະເພດໂຊນ</label>
            <input type="text" name="type_name" class="form-control" required placeholder="ເຊັ່ນ ໂຊນຂາຍອາຫານ, ເສື້ອຜ້າ">
        </div>
        <button type="submit" class="btn btn-success">ບັນທືກ</button>
        <a href="manage_types.php" class="btn btn-secondary">ກັບຄືນ</a>
    </form>
</div>
</body>
</html>
