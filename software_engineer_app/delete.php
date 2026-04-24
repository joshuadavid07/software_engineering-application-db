<?php
require 'database.php';

// Get applicant ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Verify the record exists before deleting
$check = $pdo->prepare("SELECT applicant_id FROM software_engineer_applications WHERE applicant_id = :id");
$check->execute([':id' => $id]);

if ($check->fetch()) {
    // PDO DELETE
    $stmt = $pdo->prepare("DELETE FROM software_engineer_applications WHERE applicant_id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php?success=deleted');
} else {
    header('Location: index.php');
}

exit;
?>
