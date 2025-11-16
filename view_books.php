<?php
include "db_connect.php";

$sql = "SELECT b.title, b.author, c.category_name, b.available_copies
        FROM Books b JOIN Categories c ON b.category_id = c.category_id";
$stmt = sqlsrv_query($conn, $sql);

echo "<h2>Available Books</h2><table border='1'>
<tr><th>Title</th><th>Author</th><th>Category</th><th>Available</th></tr>";

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    echo "<tr><td>{$row['title']}</td><td>{$row['author']}</td>
    <td>{$row['category_name']}</td><td>{$row['available_copies']}</td></tr>";
}

echo "</table>";
?>
