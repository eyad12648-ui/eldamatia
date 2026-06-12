<?php
require_once 'config.php';
try {
    $stmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    $stmt->execute(['site_status', 'active']);
    echo "Site status setting added successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
