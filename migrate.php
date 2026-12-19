#!/usr/bin/env php
<?php
require 'config.php';

$migrationsDir = __DIR__ . '/migrations';
$applied = $conn->query("SELECT name FROM migrations")->fetch_all(MYSQLI_ASSOC);
$applied = array_column($applied, 'name');

$files = glob("$migrationsDir/*.sql");
sort($files);

foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied)) continue;

    $sql = file_get_contents($file);
    if ($conn->multi_query($sql)) {
        $conn->query("INSERT INTO migrations (name) VALUES ('$name')");
        echo "[V] $name\n";
    } else {
        echo "[X] $name : " . $conn->error . "\n";
        exit(1);
    }
}
echo "Terminé.\n";
?>