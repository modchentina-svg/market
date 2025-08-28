<?php
require '../db_connect.php';

$type_result = $conn->query("SELECT * FROM type_zone");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type_id = intval($_POST['type_id']);
    $sizes = $_POST['sizes'];
    $rental_price = $_POST['rental_price'];
    $zone_detail = $_POST['zone_detail'];

    $status_text = $_POST['statuss'];
    $statuss = ($status_text === "ວ່າງ") ? 1 : 0;

    $imgName = "";
    if (!empty($_FILES['images']['name'])) {
        $imgName = basename($_FILES["images"]["name"]);
        move_uploaded_file($_FILES["images"]["tmp_name"], "../img/$imgName");
    }

    $stmt = $conn->prepare("INSERT INTO maket_zone (type_id, sizes, rental_price, zone_detail, statuss, images) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdsss", $type_id, $sizes, $rental_price, $zone_detail, $statuss, $imgName);

    if ($stmt->execute()) {
        header("Location: manage_zones.php");
        exit;
    } else {
        echo "❌ ເກີດຂໍ້ຜິດພາດໃນການເພີ່ມຂໍ້ມູນ";
    }
}
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>➕ ເພີ່ມໂຊນໃໝ່</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Phetsarath&display=swap');
        body {
            font-family: 'Phetsarath', sans-serif;
            background-color: #f0f2f5;
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            max-width: 700px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">➕ ເພີ່ມໂຊນໃໝ່</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">📌 ປະເພດໂຊນ</label>
            <select name="type_id" class="form-select" required>
                <option value="">-- ເລືອກປະເພດ --</option>
                <?php while ($type = $type_result->fetch_assoc()): ?>
                    <option value="<?= $type['type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">📏 ຂະໜາດພື້ນທີ່</label>
            <input type="text" name="sizes" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">💰 ລາຄາເຊົ່າ</label>
            <input type="number" name="rental_price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">📝 ລາຍລະອຽດ</label>
            <textarea name="zone_detail" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">📍 ສະຖານະ</label>
            <select name="statuss" class="form-select" required>
                <option value="">-- ເລືອກສະຖານະ --</option>
                <option value="ວ່າງ">ວ່າງ</option>
                <option value="ບໍ່ວ່າງ">ບໍ່ວ່າງ</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">🖼️ ຮູບພາບໂຊນ</label>
            <input type="file" name="images" class="form-control">
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">💾 ບັນທຶກໂຊນ</button>
            <a href="manage_zones.php" class="btn btn-secondary">↩️ ກັບໄປ</a>
        </div>
    </form>
</div>

</body>
</html>
