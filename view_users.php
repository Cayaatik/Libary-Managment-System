<?php
include "db_connect.php";

$sql = "SELECT user_id, full_name, email, phone, role FROM Users";
$stmt = sqlsrv_query($conn, $sql);

echo "<h2>👤 Registered Users</h2><table border='1'>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th></tr>";

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    echo "<tr>
        <td>{$row['user_id']}</td>
        <td>{$row['full_name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['role']}</td>
    </tr>";
}

echo "</table>";
?>
