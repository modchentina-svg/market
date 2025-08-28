<?php
require '../db_connect.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=users_report.xls");

$sql = "SELECT * FROM user";
$result = $conn->query($sql);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Username</th><th>Full Name</th><th>Phone</th><th>Email</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['user_id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['fullname']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['email']}</td>
    </tr>";
}
echo "</table>";
