<?php
$setupDone = __DIR__ . '/.setup_done';
if (!file_exists($setupDone) && isset($_SERVER['RAILWAY_MYSQL_URL'])) {
    require_once 'includes/config.php';

    $sqlFile = __DIR__ . '/database/database.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        $errors = [];
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $result = $conn->query($statement);
                if (!$result) {
                    $errors[] = $conn->error;
                }
            }
        }
        if (!empty($errors)) {
            error_log('Setup errors: ' . implode('; ', $errors));
        }
        file_put_contents($setupDone, date('Y-m-d H:i:s'));
    }
}
