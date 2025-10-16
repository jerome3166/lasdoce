<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <style> /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Full screen center */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #74b9ff, #0984e3);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #2d3436;
}

/* Centered card */
.container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    width: 350px;
}

/* Heading */
.container h2 {
    margin-bottom: 15px;
    color: #2d3436;
}

/* Paragraph */
.container p {
    margin-bottom: 20px;
    font-size: 16px;
    color: #636e72;
}

/* Button */
.btn {
    display: inline-block;
    padding: 10px 20px;
    background: #0984e3;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    transition: background 0.3s ease;
}

.btn:hover {
    background: #74b9ff;
}
</style>
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>You are logged in.</p>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</body>
</html>
