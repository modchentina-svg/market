<?php
session_start();
require '../db_connect.php';
require 'header.php';
?>

<div class="container mt-5">
    <h3 class="mb-4">📋 ລາຍງານຫນີ້ຄ້າງຈ່າຍປະຈຸບັນ (ອ້າງອີງຈາກການຈ່າຍລ່າສຸດ)</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>ຊື່ຜູ້ໃຊ້</th>
                <th>ໂຊນ</th>
                <th>ລາຄາ/ເດືອນ</th>
                <th>ເດືອນສຸດທ້າຍທີ່ຈ່າຍ</th>
                <th>ເດືອນປັດຈຸບັນ</th>
                <th>ເດືອນທີ່ຄ້າງ</th>
                <th>ຍອດຄ້າງລວມ</th>
            </tr>
        </thead>
        <tbody>
<?php
$i = 1;
$currentMonth = date('Y-m'); // ปี-เดือน ปัจจุบัน

// ดึงรายการเช่าที่สถานะใช้งาน (rental_status = 1)
$sql = "
    SELECT 
        r.rentals_id,
        u.user_name,
        z.zone_detail,
        z.rental_price,
        r.start_date,
        -- ดึงเดือนล่าสุดที่จ่ายเงิน (payment_status = 1)
        (SELECT MAX(DATE_FORMAT(p.payment_date, '%Y-%m')) 
         FROM payment p 
         WHERE p.rental_id = r.rentals_id AND p.payment_status = 1
        ) AS last_paid_month
    FROM rentals r
    JOIN user u ON r.user_id = u.user_id
    JOIN maket_zone z ON r.zone_id = z.zone_id
    WHERE r.rental_stadtus = 1
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $lastPaidMonth = $row['last_paid_month'];
        $startMonth = date('Y-m', strtotime($row['start_date']));
        
        // ถ้าไม่มีจ่ายเลย ให้เริ่มนับจากเดือนเริ่มเช่า
        if (!$lastPaidMonth) {
            $lastPaidMonth = $startMonth;
        }

        // คำนวณจำนวนเดือนค้าง (ถ้าเดือนล่าสุดที่จ่ายคือเดือนนี้ ให้ถือว่าไม่ค้าง)
        $last = new DateTime($lastPaidMonth . '-01');
        $current = new DateTime($currentMonth . '-01');
        $interval = $last->diff($current);
        $months_due = ($interval->y * 12) + $interval->m;

        // แสดงเฉพาะถ้ามีหนี้ค้าง
        if ($months_due > 0) {
            $amount_due = $months_due * $row['rental_price'];

            echo "<tr class='text-center'>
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
