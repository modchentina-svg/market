<?php
require '../db_connect.php';

if (isset($_GET['id'])) {
    $payment_id = intval($_GET['id']);

    // ดึง rental_id ที่เชื่อมโยงกับ payment นี้
    $payment_sql = "SELECT rental_id FROM payment WHERE payment_id = $payment_id";
    $payment_result = $conn->query($payment_sql);

    if ($payment_result && $payment_result->num_rows > 0) {
        $row = $payment_result->fetch_assoc();
        $rental_id = $row['rental_id'];

        // เริ่มต้น transaction เพื่อความปลอดภัย
        $conn->begin_transaction();

        try {
            // อัปเดต payment_status
            $conn->query("UPDATE payment SET payment_status = 'paid' WHERE payment_id = $payment_id");

            // อัปเดต rental_stadtus ของ rental ที่เกี่ยวข้อง
            $conn->query("UPDATE rentals SET rental_stadtus = 'paid' WHERE rentals_id = $rental_id");

            // ยืนยันการเปลี่ยนแปลง
            $conn->commit();

            echo "<script>
                alert('ຢືນຢັນສໍາເລັດ: ຊຳລະແລ້ວ & ສະຖານະການເຊົ່າອັບເດດແລ້ວ');
                window.location.href='manage_payments.php';
            </script>";
        } catch (Exception $e) {
            $conn->rollback();
            echo "<script>
                alert('ຜິດພາດໃນການຢືນຢັນ');
                window.location.href='manage_payments.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('ບໍ່ພົບ rental ທີ່ເກັບໄວ້');
            window.location.href='manage_payments.php';
        </script>";
    }
} else {
    header("Location: manage_payments.php");
}
?>
