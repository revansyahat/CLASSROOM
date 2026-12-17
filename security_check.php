<?php
require_once __DIR__.'/config/database.php';
if(PHP_SAPI!=='cli'){http_response_code(403);exit("CLI only\\n");}
$pdo=db();
// Benign regression check: a quote in user-controlled text remains a bound value.
$input="kelas' OR '1'='1";
$stmt=$pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
$stmt->execute([$input]);
$count=(int)$stmt->fetchColumn();
if($count!==0){fwrite(STDERR,"PERIKSA: email uji ternyata ada di database.\\n");exit(1);}
echo "PASS: input bertanda petik diproses sebagai nilai parameter, bukan sintaks SQL.\\n";
// Verify the core security schema needed by V2 exists.
foreach(['login_attempts','class_profile'] as $table){$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);if(!(int)$q->fetchColumn()){fwrite(STDERR,"GAGAL: tabel $table belum ada. Jalankan php migrate_v2.php\\n");exit(1);}}
echo "PASS: tabel keamanan dan profil kelas tersedia.\\n";
