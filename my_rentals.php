<?php
session_start();
require 'db_connect.php';
require 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ปรับ query ให้เชื่อมตาราง type_zone เพื่อเอา type_name
$sql = "SELECT 
            r.rentals_id,
            t.type_name,
            z.rental_price,
            r.start_date,
            p.payment_status
        FROM rentals r
        JOIN maket_zone z ON r.zone_id = z.zone_id
        JOIN type_zone t ON z.type_id = t.type_id
        LEFT JOIN payment p ON r.rentals_id = p.rental_id
        WHERE r.user_id = ?
        ORDER BY r.start_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>ລາຍການເຊົ່າຂອງຂ້ອຍ</h3>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ລໍາດັບ</th>
                <th>ປະເພດໂຊນ</th>
                <th>ຄ່າເຊົ່າ</th>
                <th>ວັນເລີ່ມເຊົ່າ</th>
                <th>ສະຖານະການຈ່າຍເງິນ</th>
                <th>ສະຖານະການເຊົ່າ</th>
            </tr>
        </thead>
        <tbody>
            <?php $count = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= htmlspecialchars($row['type_name']) ?></td>
                    <td><?= number_format($row['rental_price'], 0) ?> ₭</td>
                    <td><?= htmlspecialchars($row['start_date']) ?></td>
                    <td>
                        <?php
                        switch ($row['payment_status']) {
                            case 1:
                                echo "<span class='badge bg-success'>ຈ່າຍແລ້ວ</span>";
                                break;
                            case 0:
                                echo "<span class='badge bg-warning text-dark'>ລໍຖ້າກວດສອບ</span>";
                                break;
                            case 2:
                                echo "<span class='badge bg-danger'>ຖືກປະຕິເສດ</span>";
                                break;
                            default:
                                echo "<span class='badge bg-secondary'>ບໍ່ມີຂໍ້ມູນ</span>";
                        }
                        ?>
                    </td>
                    <td>
                        <?php if ($row['payment_status'] == 1): ?>
                            <span class="text-success">ເຊົ່າຢູ່</span>
                        <?php elseif ($row['payment_status'] === null): ?>
                            <span class="text-muted">ບໍ່ມີການຈ່າຍ</span>
                        <?php else: ?>
                            <span class="text-danger">ຍັງບໍ່ອະນຸມັດ</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-primary">ໄປຫນ້າຫຼັກ</a>
</div>

<?php require 'footer.php'; ?>
