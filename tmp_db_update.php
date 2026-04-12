<?php
require_once 'includes/db.php';
try {
    $pdo->exec("ALTER TABLE requests MODIFY COLUMN status ENUM('Pending', 'Under Survey', 'Approved', 'Rejected', 'Completed') DEFAULT 'Pending'");
    echo "Requests table updated successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
