<?php
include "db_connect.php";

// When the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];
    $borrow_date = date("Y-m-d");

    $sql = "INSERT INTO Borrow_Records (user_id, book_id, borrow_date, status)
            VALUES (?, ?, ?, 'borrowed')";
    $params = array($user_id, $book_id, $borrow_date);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) {
        echo "<p style='color: green;'>✅ Book borrowed successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . print_r(sqlsrv_errors(), true) . "</p>";
    }
}

// Fetch users
$users = sqlsrv_query($conn, "SELECT user_id, full_name FROM Users");

// Fetch books
$books = sqlsrv_query($conn, "SELECT book_id, title FROM Books WHERE available_copies > 0");
?>

<h2>📘 Borrow a Book</h2>
<form method="post">
    <label>User:</label><br>
    <select name="user_id" required>
        <option value="">Select User</option>
        <?php while ($u = sqlsrv_fetch_array($users, SQLSRV_FETCH_ASSOC)) {
            echo "<option value='{$u['user_id']}'>{$u['full_name']}</option>";
        } ?>
    </select><br><br>

    <label>Book:</label><br>
    <select name="book_id" required>
        <option value="">Select Book</option>
        <?php while ($b = sqlsrv_fetch_array($books, SQLSRV_FETCH_ASSOC)) {
            echo "<option value='{$b['book_id']}'>{$b['title']}</option>";
        } ?>
    </select><br><br>

    <button type="submit">📚 Borrow</button>
</form>
