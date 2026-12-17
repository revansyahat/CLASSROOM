<?php
require_once __DIR__.'/includes/helpers.php';
if(PHP_SAPI!=='cli'){http_response_code(403);exit('Jalankan hanya dari terminal.');}
if($argc<4){echo "Usage: php seed_admin.php \"Nama Admin\" email password-min-10-char\n";exit(1);}
$name=$argv[1];$email=$argv[2];$password=$argv[3];
if(strlen($password)<10){echo "Password minimal 10 karakter.\n";exit(1);}
$s=db()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
echo "Admin created: $email\n";
