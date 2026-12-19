<?php
require_once 'config.php';

header('X-Accel-Buffering: no');

if (!isset($_SESSION['id']) || !$_SESSION['is_admin']) {
    http_response_code(401);
    exit;
}

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
while (ob_get_level()) ob_end_flush();

function send(string $msg): void {
    echo "data: $msg\n\n";
    flush();
    ob_flush();
}

$migrationsDir = __DIR__ . '/migrations';
$applied = $conn->query("SELECT name FROM migrations")->fetch_all(MYSQLI_ASSOC);
$applied = array_column($applied, 'name');

$files = glob("$migrationsDir/*.sql");
sort($files);

foreach ($files as $file) {
    $name = basename($file);

    if (in_array($name, $applied)) {
        send("[PASS] $name");
        continue;
    }

    $sql = trim(file_get_contents($file));
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    try {
        foreach ($statements as $stmt_sql) {
            if (!$conn->query($stmt_sql)) {
                throw new Exception($conn->error);
            }
        }

        $insert = $conn->prepare("INSERT INTO migrations (name) VALUES (?)");
        $insert->bind_param("s", $name);
        $insert->execute();

        send("[SUCCESS] $name");
    } catch (Exception $e) {
        send("[ERROR] $name => " . $e->getMessage());
        break;
    }
}

send("TERMINATED");