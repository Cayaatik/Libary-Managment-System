<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Home</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #d0e6f6, #f0f8ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background-color: #ffffff;
            padding: 40px;
            width: 90%;
            max-width: 600px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #333;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .buttons a {
            display: inline-block;
            background-color: #007acc;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
            width: 180px;
            text-align: center;
        }

        .buttons a:hover {
            background-color: #005b99;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Welcome to the Library</h1>
        <p>Hello, <strong><?php echo $_SESSION['user_name']; ?></strong>!</p>

        <div class="buttons">
            <a href="view_books.php">📖 View Books</a>
            <a href="borrow_book.php">📚 Borrow Book</a>
            <a href="return_book.php">🔄 Return Book</a>
            <a href="view_users.php">👤 View Users</a>
            <a href="analytics.php">📊 Reports</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
