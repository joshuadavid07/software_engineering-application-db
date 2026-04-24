<?php
// database.php - PDO Connection

$host   = 'localhost';
$dbname = 'job_application_db';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<div style='font-family:Arial;padding:20px;color:red;'><strong>Connection Failed:</strong> " . $e->getMessage() . "</div>");
}
?>
