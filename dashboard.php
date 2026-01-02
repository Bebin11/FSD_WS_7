
<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $theme === 'dark' ? 'dark-mode' : '' ?>">
    <div class="container" style="text-align:center;">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['student_name']) ?></h2>
        <p>
            <a href="preference.php">Change Theme</a> |
            <a href="logout.php">Logout</a>
        </p>
    </div>
</body>
</html>

