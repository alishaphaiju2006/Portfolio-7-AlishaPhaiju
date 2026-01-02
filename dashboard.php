<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

$theme = $_COOKIE['theme'] ?? "light";
$bg = $theme == "dark" ? "#000" : "#fff";
$color = $theme == "dark" ? "#fff" : "#000";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background-color: <?= $bg ?>; color: <?= $color ?>">

<h2>Welcome to Student Dashboard</h2>

<a href="preference.php">Change Theme</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>
