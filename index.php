<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>WELCOME TO DASHBOARD</h1>
    <p>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
