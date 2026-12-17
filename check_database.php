<?php
require_once __DIR__ . '/config/database.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Jalankan dari terminal saja.\\n");
}
try {
    $row = db()->query('SELECT VERSION() AS version')->fetch();
    echo "KONEKSI DATABASE BERHASIL\\n";
    echo "Server: " . $row['version'] . "\\n";
    echo "Database: " . DB_NAME . "\\n";
} catch (Throwable $e) {
    fwrite(STDERR, "KONEKSI GAGAL: " . $e->getMessage() . "\\n");
    exit(1);
}
