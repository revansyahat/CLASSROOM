<?php
require_once dirname(__DIR__).'/includes/helpers.php';require_login();header('Content-Type: application/json; charset=utf-8');$q=trim($_GET['q']??'');if(mb_strlen($q)<2){echo json_encode([]);exit;}$like='%'.$q.'%';$out=[];
// User input is always bound as a value; quotes such as ' are treated literally, never SQL syntax.
$s=db()->prepare("SELECT id,name,'Siswa' category FROM users WHERE role='siswa' AND name LIKE ? LIMIT 6");$s->execute([$like]);foreach($s as $r)$out[]=['label'=>$r['name'],'category'=>$r['category'],'url'=>'students.php'];
$s=db()->prepare("SELECT id,title,'Pengumuman' category FROM announcements WHERE title LIKE ? LIMIT 5");$s->execute([$like]);foreach($s as $r)$out[]=['label'=>$r['title'],'category'=>$r['category'],'url'=>'announcements.php'];
$s=db()->prepare("SELECT id,provider_reference label,'Transaksi' category FROM payment_transactions WHERE provider_reference LIKE ? LIMIT 5");$s->execute([$like]);foreach($s as $r)$out[]=['label'=>$r['label'],'category'=>$r['category'],'url'=>'transactions.php'];
echo json_encode(array_slice($out,0,10),JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);