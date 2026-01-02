<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    setcookie('theme', $_POST['theme'], time() + (86400 * 30));
    header("Location: dashboard.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Preferences</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $theme === 'dark' ? 'dark-mode' : '' ?>">
    <div class="container">
        <h2>Theme Preference</h2>
        <form method="POST">
            <select name="theme">
                <option value="light" <?= $theme=='light'?'selected':'' ?>>Light Mode</option>
                <option value="dark" <?= $theme=='dark'?'selected':'' ?>>Dark Mode</option>
            </select>
            <button type="submit">Save</button>
        </form>
        <p class="theme-toggle"><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>
