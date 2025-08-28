<?php
require '../db_connect.php';
require 'header.php';


// JOIN type_zone เพื่อดึงชื่อประเภท พร้อมลำดับ zone_id ล่าสุดไว้บนสุด
$sql = "SELECT z.*, t.type_name 
        FROM maket_zone z 
        LEFT JOIN type_zone t ON z.type_id = t.type_id 
        ORDER BY z.zone_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title >ຈັດການໂຊນ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body,h2,a,h4  {
            background-color: #f8f9fa;
            font-family: 'Saysettha OT'
            

        }
        .table img {
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">📋 ລາຍການໂຊນທັ້ງໝົດ</h2>
    <div class="d-flex justify-content-between align-items-center mb-4">
    <a href="add_zone.php" class="btn btn-primary">+ ເພີ່ມໂຊນ</a>
    <h4 class="mb-0 text-muted">📋 ຈັດການໂຊນ</h4>
    
</div>


    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr class="text-center">
                <th>ID</th>
                <th>ປະເພດໂຊນ</th>
                <th>ຂະຫນາດພື້ນທີ່</th>
                <th>ລາຄາເຊົ່າ</th>
                <th>ລາຍລະອຽດ</th>
                <th>ສະຖານະ</th>
                <th>ຮູບ</th>
                <th>ການຈັດການ</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="text-center"><?= $row['zone_id'] ?></td>
                    <td><?= $row['type_name'] ?></td>
                    <td><?= $row['sizes'] ?></td>
                    <td class="text-end"><?= number_format($row['rental_price'], 2) ?> ກີບ</td>
                    <td><?= $row['zone_detail'] ?></td>
                    <td class="text-center">
                        <?php if ($row['statuss'] == 1): ?>
                             <a href="toggle_zone_status.php?id=<?= $row['zone_id'] ?>" class="btn btn-sm btn-success">ວ່າງ</a>
                        <?php else: ?>
                             <a href="toggle_zone_status.php?id=<?= $row['zone_id'] ?>" class="btn btn-sm btn-secondary">ບໍ່ວ່າງ</a>
                        <?php endif; ?>
                    </td>

                    <td class="text-center">
                        <?php if ($row['images']): ?>
                            <img src="../img/<?= htmlspecialchars($row['images']) ?>" width="60">
                        <?php else: ?> - <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="edit_zone.php?id=<?= $row['zone_id'] ?>" class="btn btn-sm btn-warning">✏️</a>
                        <a href="delete_zone.php?id=<?= $row['zone_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('ທ່ານແນ່ໃຈບໍ່ວ່າຈະລົບໂຊນນີ້')">🗑️</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" class="text-center text-muted">ບໍ່ເຫັນຂໍ້ມູນໂຊນ</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
