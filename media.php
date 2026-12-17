<?php
require_once __DIR__.'/includes/helpers.php'; require_login();
$id=(int)($_GET['user']??0); $q=db()->prepare('SELECT profile_photo FROM users WHERE id=? AND is_active=1');$q->execute([$id]);$photo=$q->fetchColumn();
if(!$photo){ header('Content-Type: image/svg+xml; charset=utf-8'); echo '<svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96"><rect width="96" height="96" rx="48" fill="#dce8ff"/><circle cx="48" cy="36" r="17" fill="#6c91d9"/><path d="M17 91c2-21 14-32 31-32s29 11 31 32" fill="#6c91d9"/></svg>'; exit; }
$path=UPLOAD_DIR.'/'.$photo; if(!is_file($path)){http_response_code(404);exit('Foto tidak ditemukan.');}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path); if(!in_array($mime,['image/jpeg','image/png','image/webp'],true)){http_response_code(415);exit;}
header('Content-Type: '.$mime);header('Content-Length: '.filesize($path));header('Cache-Control: private, max-age=300');header('X-Content-Type-Options: nosniff');readfile($path);
