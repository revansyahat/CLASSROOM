<?php
require_once __DIR__ . '/config.php';

/**
 * Create one shared PDO connection.
 * Supports TCP (host + port) and an optional Unix socket.
 */
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    if (DB_SOCKET !== '') {
        $dsn = 'mysql:unix_socket=' . DB_SOCKET . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    } else {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    }

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Keep credentials out of the error message shown to the user.
        error_log('[CLASSROOM DB] ' . $e->getMessage());
        throw new RuntimeException(
            'Database CLASSROOM belum dapat dihubungi. Pastikan MariaDB/MySQL aktif, database sudah dibuat, dan pengaturan DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASS benar.',
            0,
            $e
        );
    }
}
