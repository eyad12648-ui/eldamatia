<?php
require_once 'config.php';
$stmt = $pdo->query("SELECT * FROM site_settings");
$settings = $stmt->fetchAll();
foreach ($settings as $setting) {
    echo $setting['setting_key'] . ": " . $setting['setting_value'] . "\n";
}
