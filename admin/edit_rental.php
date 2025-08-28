<?php
require '../db_connect.php';

if (!isset($_GET['rentals_id'])) {
    echo "ບໍ່ພົບຂໍ້ມູນທີ່ຈະແກ້ໄຂ";
    exit;
}

$rentals_id = intval($_GET['rentals_id']);

// ຖ້າມີການສົ່ງຟອມແກ້ໄຂ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rental_status = isset($_POST['rental_stadtus']) ? intval($_POST['rental_stadtus']) : 0;

    $sql_update = "UPDATE rentals SET rental_stadtus = ? WHERE rentals_id = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ii", $rental_status, $rentals_id);

    if ($stmt->execute()) {
        header("Location: manage_rentals.php?msg=update_success");
        exit;
    } else {
        $error = "ບໍ່ສາມາດອັບເດດຂໍ້ມູນໄດ້";
    }
}

// ດຶງຂໍ້ມູນເກົ່າມາໃສ່ຟອມ
$sql = "SELECT rentals_id, rental_stadtus FROM rentals WHERE rentals_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $rentals_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "ບໍ່ພົບຂໍ້ມູນທີ່ຈະແກ້ໄຂ";
    exit;
}
$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <title>ແກ້ໄຂສະຖານະການເຊົ່າ</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, label, select, button {
            font-family: 'Phetsarath OT', sans-serif;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h3>ແກ້ໄຂສະຖານະການເຊົ່າ (ID: <?= $row['rentals_id'] ?>)</h3>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="rental_stadtus" class="form-label">ສະຖານະການເຊົ່າ</label>
            <select name="rental_stadtus" id="rental_stadtus" class="form-select" required>
                <option value="0" <?= $row['rental_stadtus'] == 0 ? 'selected' : '' ?>>ຍັງບໍ່ເຊົ່າ</option>
                <option value="1" <?= $row['rental_stadtus'] == 1 ? 'selected' : '' ?>>ເຊົ່າແລ້ວ</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">ບັນທຶກການແກ້ໄຂ</button>
        <a href="manage_rentals.php" class="btn btn-secondary">ຍົກເລີກ</a>
    </form>
</div>
</body>
</html>
