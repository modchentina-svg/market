<?php
require '../db_connect.php';

$id = $_GET['id'];
$row = $conn->query("SELECT * FROM maket_zone WHERE zone_id = $id")->fetch_assoc();
$type_result = $conn->query("SELECT * FROM type_zone");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type_id = $_POST['type_id'];
    $size = $_POST['sizes'];
    $price = $_POST['rental_price'];
    $detail = $_POST['zone_detail'];
    $statuss = $_POST['statuss'];  // เปลี่ยนชื่อตัวแปรให้ตรงกัน

    $imgName = $row['images'];
    if (!empty($_FILES['images']['name'])) {
        $imgName = basename($_FILES["images"]["name"]);
        move_uploaded_file($_FILES["images"]["tmp_name"], "../img/$imgName");
    }

    $stmt = $conn->prepare("UPDATE maket_zone SET type_id=?, sizes=?, rental_price=?, zone_detail=?, statuss=?, images=? WHERE zone_id=?");
    $stmt->bind_param("isdsssi", $type_id, $size, $price, $detail, $statuss, $imgName, $id);

    if ($stmt->execute()) {
        header("Location: manage_zones.php");
        exit;
    }
}


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ແກ້ໄຂໂຊນ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">🛠️ ແກ້ໄຂຂໍ້ມູນໂຊນ</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">ประเภทโซน</label>
            <select name="type_id" class="form-select" required>
                <?php while ($type = $type_result->fetch_assoc()): ?>
                    <option value="<?= $type['type_id'] ?>" <?= ($type['type_id'] == $row['type_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($type['type_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">ขนาดพื้นที่</label>
            <input type="text" name="sizes" class="form-control" value="<?= htmlspecialchars($row['sizes']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ราคาเช่า</label>
            <input type="number" name="rental_price" class="form-control" value="<?= htmlspecialchars($row['rental_price']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">รายละเอียด</label>
            <textarea name="zone_detail" class="form-control" required><?= htmlspecialchars($row['zone_detail']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">สถานะ</label>
            <select name="statuss" class="form-select" required>
                <option value="ວ່າງ" <?= $row['statuss'] == 'ວ່າງ' ? 'selected' : '' ?>>ວ່າງ</option>
                <option value="ບໍ່ວ່າງ" <?= $row['statuss'] == 'ບໍ່ວ່າງ' ? 'selected' : '' ?>>ບໍ່ວ່າງ</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">อัปโหลดรูปภาพใหม่ (ถ้ามี)</label>
            <input type="file" name="images" class="form-control">
            <?php if ($row['images']): ?>
                <div class="mt-2">
                    <img src="../img/<?= htmlspecialchars($row['images']) ?>" width="120" class="img-thumbnail">
                </div>
            <?php endif; ?>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">💾 บันทึก</button>
            <a href="manage_zones.php" class="btn btn-secondary">↩️ ย้อนกลับ</a>
        </div>
    </form>
</div>

</body>
</html>
