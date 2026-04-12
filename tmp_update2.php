<?php
require_once 'includes/db.php';
try {
    $pdo->exec("ALTER TABLE requests ADD COLUMN image_path VARCHAR(255) NULL AFTER location");
    echo "Column image_path added successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
