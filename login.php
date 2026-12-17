<?php
require_once __DIR__.'/includes/helpers.php';
if(current_user()) redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();
 $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $ip=substr($_SERVER['REMOTE_ADDR'] ?? 'unknown',0,45);
 $lim=db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_address=? AND attempted_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE) AND success=0');
 $lim->execute([$ip]); $blocked=(int)$lim->fetchColumn() >= 10;
 $s=db()->prepare('SELECT id,name,email,password_hash,role,is_active FROM users WHERE email=? LIMIT 1'); $s->execute([$email]); $u=$s->fetch();
 if(!$blocked && $u && $u['is_active'] && password_verify($password,$u['password_hash'])){
  $a=db()->prepare('INSERT INTO login_attempts(ip_address,email,success) VALUES(?,?,1)');$a->execute([$ip,$email]);
  session_regenerate_id(true); unset($u['password_hash']); $_SESSION['user']=$u; log_activity('login');
  // Reminder checks run at login as well as by cron.
  $q=db()->prepare("SELECT COUNT(*) FROM attendance WHERE student_id=? AND status='alpha' AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
  $q->execute([$u['id']]);
  if((int)$q->fetchColumn()>0) notify_user((int)$u['id'],'Pengingat kehadiran','Terdapat catatan Alpha dalam 7 hari terakhir. Periksa riwayat absensi.','warning');
  $p=db()->prepare("SELECT COALESCE(SUM(amount),0) FROM class_funds WHERE student_id=? AND status IN ('unpaid','overdue') AND due_date <= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
  $p->execute([$u['id']]);
  if((float)$p->fetchColumn()>0) notify_user((int)$u['id'],'Pengingat tunggakan kas','Ada tagihan kas yang telah melewati jatuh tempo minimal 7 hari.','warning');
  redirect('dashboard.php');
 } else {
  $a=db()->prepare('INSERT INTO login_attempts(ip_address,email,success) VALUES(?,?,0)');$a->execute([$ip,$email]);
  $error=$blocked?'Terlalu banyak percobaan masuk. Coba lagi setelah 15 menit.':'Email atau kata sandi salah, atau akun tidak aktif.';
 }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk · CLASSROOM</title><link rel="stylesheet" href="assets/css/app.css"></head><body class="auth-page"><div class="auth-card"><a class="brand auth-brand" href="index.php"><span class="brand-mark">C</span><span>CLASSROOM</span></a><h1>Selamat datang kembali</h1><p class="muted">Masuk untuk mengelola aktivitas kelas.</p><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Email</label><input type="email" name="email" required autocomplete="username" placeholder="nama@email.com"><label>Kata sandi</label><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"><button class="btn primary full">Masuk ke CLASSROOM</button></form><p class="muted tiny">Akun awal dibuat melalui seed_admin.php. Hubungi admin kelas untuk akun siswa.</p></div></body></html>