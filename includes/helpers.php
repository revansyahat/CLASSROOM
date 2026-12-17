<?php
require_once dirname(__DIR__) . '/config/database.php';

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
            http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman.');
        }
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('login.php'); }
function require_roles(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) { http_response_code(403); exit('Akses ditolak.'); }
}
function flash(string $type, string $message): void { $_SESSION['flash'] = compact('type','message'); }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function notify_user(int $userId, string $title, string $body, string $type='info'): void {
    $s = db()->prepare('INSERT INTO notifications(user_id,title,body,type) VALUES(?,?,?,?)');
    $s->execute([$userId,$title,$body,$type]);
}
function notify_roles(array $roles, string $title, string $body, string $type='info'): void {
    if (!$roles) return;
    $in = implode(',', array_fill(0, count($roles), '?'));
    $s = db()->prepare("SELECT id FROM users WHERE role IN ($in) AND is_active=1");
    $s->execute($roles);
    foreach ($s->fetchAll() as $u) notify_user((int)$u['id'],$title,$body,$type);
}
function log_activity(string $action, string $detail=''): void {
    if (!current_user()) return;
    $s = db()->prepare('INSERT INTO audit_logs(user_id,action,detail,ip_address) VALUES(?,?,?,?)');
    $s->execute([current_user()['id'],$action,$detail,$_SERVER['REMOTE_ADDR'] ?? null]);
}
function money(int|float|string $amount): string { return 'Rp' . number_format((float)$amount,0,',','.'); }
function upload_profile_photo(array $file): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Pilih foto profil terlebih dahulu.');
    if (($file['size'] ?? 0) > 3 * 1024 * 1024) throw new RuntimeException('Foto profil maksimal 3 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Foto harus JPG, PNG, atau WEBP.');
    if (@getimagesize($file['tmp_name']) === false) throw new RuntimeException('File foto tidak valid.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0700,true);
    $name = 'avatar_' . bin2hex(random_bytes(20)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) throw new RuntimeException('Gagal menyimpan foto profil.');
    return $name;
}
function upload_evidence(array $file): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Bukti wajib diunggah.');
    if (($file['size'] ?? 0) > MAX_UPLOAD_BYTES) throw new RuntimeException('Ukuran bukti maksimal 5 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Bukti hanya boleh JPG, PNG, atau PDF.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0700,true);
    $name = bin2hex(random_bytes(20)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) throw new RuntimeException('Gagal menyimpan bukti.');
    return $name;
}
