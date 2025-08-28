<?php
require '../db_connect.php';
require 'header2.php';

$status = isset($_GET['status']) ? trim($_GET['status']) : "";

// ถ้ามีการกรองสถานะ
if ($status !== "") {
    $sql = "SELECT 
                z.zone_id,
                z.sizes,
                z.rental_price,
                z.statuss,
                t.type_name
            FROM maket_zone z
            LEFT JOIN type_zone t ON z.type_id = t.type_id
            WHERE z.statuss = ?
            ORDER BY z.zone_id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $status); // ใช้ integer แทน string
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT 
                z.zone_id,
                z.sizes,
                z.rental_price,
                z.statuss,
                t.type_name
            FROM maket_zone z
            LEFT JOIN type_zone t ON z.type_id = t.type_id
            ORDER BY z.zone_id DESC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ລາຍງານໂຊນຕະຫຼາດ</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">📄 ລາຍງານຂໍ້ມູນໂຊນຕະຫຼາດ</h2>
     <p class="text-muted">ຈຳນວນທີ່ພົບ: <?= $result->num_rows ?> ໂຊນ </p> 
     
    <form method="GET" class="mb-3 row">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- ເລືອກສະຖານະ --</option>
                <option value="1" <?= $status === "1" ? "selected" : "" ?>>ວ່າງ</option>
                <option value="0" <?= $status === "0" ? "selected" : "" ?>>ບໍ່ວ່າງ</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">ຄົ້ນຫາ</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ປະເພດໂຊນ</th>
                <th>ຂະໜາດ</th>
                <th>ລາຄາເຊົ່າ (ກີບ)</th>
                <th>ສະຖານະ</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['zone_id'] ?></td>
                    <td><?= htmlspecialchars($row['type_name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['sizes']) ?></td>
                    <td><?= number_format($row['rental_price'], 2) ?></td>
                    <td>
                        <?php if ($row['statuss'] == 1): ?>
                            <span class="badge bg-success">ວ່າງ</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">ບໍ່ວ່າງ</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center text-muted">ບໍ່ພົບຂໍ້ມູນ</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>

</html>
