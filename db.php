<?php
// $host = "localhost";
// $dbname = "herald_db";
// $user = "root";
// $pass = "";

$host = "localhost";
$dbname = "np03cs4a240058";
$user = "np03cs4a240058";
$pass = "GNy58hoSQL";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed");
}
?>
