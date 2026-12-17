<?php
declare(strict_types=1);

define('APP_NAME', 'CLASSROOM');
define('BASE_URL', getenv('APP_BASE_URL') ?: '');
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', (int)(getenv('DB_PORT') ?: 3306));
define('DB_SOCKET', getenv('DB_SOCKET') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'classroom_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('UPLOAD_DIR', dirname(__DIR__) . '/storage/private_uploads');
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024);

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly'=>true, 'secure'=>$secure, 'samesite'=>'Lax', 'path'=>'/']);
    session_start();
}
// Defensive browser headers. Keep local development compatible with the current assets.
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

date_default_timezone_set('Asia/Jakarta');
