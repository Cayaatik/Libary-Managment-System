<?php
session_start();
include "db_connect.php";

$login_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE email = ?";
    $stmt = sqlsrv_query($conn, $sql, array($email));

    if ($stmt && $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_id'] = $user['user_id'];
            header("Location: home.php");
            exit();
        } else {
            $login_error = "❌ Incorrect password.";
        }
    } else {
        $login_error = "❌ Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('library.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        .container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: rgba(0,0,0,0.5);
        }

        .login-image {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
        }

        h1 {
            color: white;
            margin-bottom: 10px;
        }

        .login-box {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            width: 350px;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background-color: #006699;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }

        .login-box button:hover {
            background-color: #004d66;
        }

        .login-box p {
            margin-top: 10px;
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="library.jpg" class="login-image">
        <h1>📚 Welcome to the Library</h1>

        <div class="login-box">
            <h2>🔐 Login</h2>
            <?php if ($login_error) echo "<p>$login_error</p>"; ?>

            <form method="post">
                <input type="email" name="email" placeholder="📧 Email" required><br>
                <input type="password" name="password" placeholder="🔒 Password" required><br>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
