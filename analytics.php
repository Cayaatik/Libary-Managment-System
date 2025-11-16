<?php
include "db_connect.php";

$sql1 = "SELECT COUNT(*) AS total_users FROM Users";
$stmt1 = sqlsrv_query($conn, $sql1);
$row1 = sqlsrv_fetch_array($stmt1);

$sql2 = "SELECT SUM(available_copies) AS total_available FROM Books";
$stmt2 = sqlsrv_query($conn, $sql2);
$row2 = sqlsrv_fetch_array($stmt2);

echo "<h2>📈 Library Statistics</h2>";
echo "<p>Total Users: {$row1['total_users']}</p>";
echo "<p>Total Available Books: {$row2['total_available']}</p>";
?>