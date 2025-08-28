<?php
session_start();
require '../db_connect.php';
require 'header.php';
?>

<div class="container mt-5">
    <h3 class="mb-4 text-primary">📋 ລາຍງານຫນີ້ຄ້າງຈ່າຍປະຈຸບັນ (ອ້າງອີງຈາກການຈ່າຍລ່າສຸດ)</h3>

    <table class="table table-bordered table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>ຊື່ຜູ້ໃຊ້</th>
                <th>ໂຊນ</th>
                <th>ລາຄາໂຊນ</th>
                <th>ເດືອນທີ່ເຊົ່າລ່າສຸດ</th>
                <th>ເດືອນປັດຈຸບັນ</th>
                <th>ເດືອນທີ່ຄ້າງ</th>
                <th>ຍອດຄ້າງລວມ</th>
            </tr>
        </thead>
        <tbody>
<?php
$i = 1;
$currentMonth = date('Y-m');

// ดึงข้อมูลผู้เช่าที่ rental_status = 1 (กำลังเช่าอยู่)
$sql = "
    SELECT 
        r.rentals_id,
        u.user_name,
        z.zone_detail,
        z.rental_price,
        r.start_date,
        (
            SELECT MAX(DATE_FORMAT(p.payment_date, '%Y-%m'))
            FROM payment p
            WHERE p.rental_id = r.rentals_id AND p.payment_status = 1
        ) AS last_paid_month
    FROM rentals r
    JOIN user u ON r.user_id = u.user_id
    JOIN maket_zone z ON r.zone_id = z.zone_id
    WHERE r.rental_status = 1
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $lastPaidMonth = $row['last_paid_month'];
        $startMonth = date('Y-m', strtotime($row['start_date']));

        if (!$lastPaidMonth) {
            $lastPaidMonth = $startMonth;
        }

        $last = new DateTime($lastPaidMonth . '-01');
        $current = new DateTime($currentMonth . '-01');
        $interval = $last->diff($current);
        $months_due = ($interval->y * 12) + $interval->m;

        if ($months_due > 0) {
            $amount_due = $months_due * $row['rental_price'];

            echo "<tr class='text-center align-middle'>
                    <td>{$i}</td>
                    <td>" . htmlspecialchars($row['user_name']) . "</td>
                    <td>" . htmlspecialchars($row['zone_detail']) . "</td>
                    <td>" . number_format($row['rental_price']) . " ₭</td>
                    <td>{$lastPaidMonth}</td>
                    <td>{$currentMonth}</td>
                    <td>{$months_due} ເດືອນ</td>
                    <td class='text-danger fw-bold'>" . number_format($amount_due) . " ₭</td>
                </tr>";
            $i++;
        }
    }
} else {
    echo "<tr><td colspan='8' class='text-center text-muted'>ບໍ່ມີຂໍ້ມູນຫນີ້ຄ້າງ</td></tr>";
}
?>
        </tbody>
    </table>
</div>
