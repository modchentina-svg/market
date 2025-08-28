<?php
session_start();

require 'db_connect.php';
require 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$type_id = isset($_GET['type_id']) ? intval($_GET['type_id']) : 0;

// ດຶງປະເພດໂຊນ
$type_sql = "SELECT * FROM type_zone ORDER BY type_name ASC";
$type_result = $conn->query($type_sql);

// ດຶງໂຊນຕາມປະເພດ
if ($type_id > 0) {
    $sql = "SELECT z.*, t.type_name 
            FROM maket_zone z 
            LEFT JOIN type_zone t ON z.type_id = t.type_id 
            WHERE z.type_id = ? 
            ORDER BY z.zone_id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $type_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT z.*, t.type_name 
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
    <title>ເລືອກເຊົ່າໂຊນ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        @font-face {
            font-family: 'Phetsarath OT';
            src: local('Phetsarath OT'), url('PhetsarathOT.ttf') format('truetype');
        }

        body {
            font-family: 'Phetsarath OT', sans-serif;
            background-color: #f8f9fa;
        }
        .zone-card {
            border-radius: 15px;
            transition: transform 0.2s ease;
        }
        .zone-card:hover {
            transform: scale(1.02);
        }
        .status-available {
            color: #198754;
            font-weight: bold;
        }
        .status-unavailable {
            color: red;
            font-weight: bold;
        }
        .btn.active {
            background-color: #198754 !important;
            color: #fff !important;
            border-color: #198754 !important;
        }
    </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        
    </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-4">
       
        <p class="text-muted">ກະລຸນາເລືອກປະເພດໂຊນທີ່ທ່ານຕ້ອງການເຊົ່າ</p>
    </div>

    <div class="text-center mb-4">
        <a href="index.php" class="btn btn-outline-success btn-sm me-2 <?= ($type_id == 0) ? 'active' : '' ?>">ທັງໝົດ</a>
        <?php while($type = $type_result->fetch_assoc()): ?>
            <a href="index.php?type_id=<?= $type['type_id']; ?>"
               class="btn btn-outline-success btn-sm me-2 <?= ($type_id == $type['type_id']) ? 'active' : '' ?>">
               <?= htmlspecialchars($type['type_name']); ?>
            </a>
        <?php endwhile; ?>
    </div>

    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <?php
                    $is_available = intval($row['statuss']) === 1;
                    $status_text = $is_available ? 'ວ່າງ' : 'ບໍ່ວ່າງ';
                    $status_class = $is_available ? 'status-available' : 'status-unavailable';
                ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card zone-card shadow-sm h-100 border-success">
                        <div class="card-body text-center">
                            <h5 class="card-title mb-2 text-success">ໂຊນ #<?= htmlspecialchars($row['zone_id']); ?></h5>
                            <p class="mb-1">📏 ຂະໜາດ: <?= htmlspecialchars($row['sizes']); ?></p>
                            <p class="mb-1">🏷️ ປະເພດ: <?= htmlspecialchars($row['type_name']); ?></p>
                            <p class="<?= $status_class ?>">⚡ ສະຖານະ: <?= $status_text; ?></p>

                            <?php if ($is_available): ?>
                                <a href="zone_detail.php?zone_id=<?= $row['zone_id']; ?>" class="btn btn-sm btn-success mt-2">ເບິ່ງລາຍລະອຽດ</a>
                            <?php else: ?>
                                <button class="btn btn-sm btn-secondary mt-2" disabled>ບໍ່ສາມາດເຊົ່າໄດ້</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">ບໍ່ພົບໂຊນໃນປະເພດນີ້</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
