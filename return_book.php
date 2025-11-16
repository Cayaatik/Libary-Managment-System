<?php
include "db_connect.php";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $record_id = $_POST['record_id'];
    $return_date = date("Y-m-d");

    $sql = "UPDATE Borrow_Records SET return_date = ?, status = 'returned' WHERE record_id = ?";
    $params = array($return_date, $record_id);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) {
        echo "<p style='color: green;'>✅ Book returned successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . print_r(sqlsrv_errors(), true) . "</p>";
    }
}

// Show all books that are borrowed (not returned)
$sql = "SELECT br.record_id, u.full_name, b.title
        FROM Borrow_Records br
        JOIN Users u ON br.user_id = u.user_id
        JOIN Books b ON br.book_id = b.book_id
        WHERE br.return_date IS NULL";

$result = sqlsrv_query($conn, $sql);
?>

<h2>🔁 Return a Book</h2>
<form method="post">
    <label>Select Borrowed Book:</label><br>
    <select name="record_id" required>
        <option value="">Choose</option>
        <?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            echo "<option value='{$row['record_id']}'>
                  {$row['full_name']} - {$row['title']}
                  </option>";
        } ?>
    </select><br><br>

    <button type="submit">✔️ Return</button>
</form>