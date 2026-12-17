<?php
require_once __DIR__.'/includes/helpers.php'; require_login(); $u=current_user(); $pageTitle='Dashboard';
$stats=[];
if($u['role']==='siswa'){
 $s=db()->prepare("SELECT status,COUNT(*) c FROM attendance WHERE student_id=? GROUP BY status");$s->execute([$u['id']]);foreach($s as $r)$stats[$r['status']]=$r['c'];
 $p=db()->prepare("SELECT COALESCE(SUM(amount),0) FROM class_funds WHERE student_id=? AND status IN ('unpaid','overdue')");$p->execute([$u['id']]);$debt=$p->fetchColumn();
}else{
 $stats['hadir']=db()->query("SELECT COUNT(*) FROM attendance WHERE attendance_date=CURDATE() AND status='hadir'")->fetchColumn();
 $stats['izin']=db()->query("SELECT COUNT(*) FROM permission_requests WHERE status='pending'")->fetchColumn();
 $stats['siswa']=db()->query("SELECT COUNT(*) FROM users WHERE role='siswa' AND is_active=1")->fetchColumn();
 $debt=db()->query("SELECT COALESCE(SUM(amount),0) FROM class_funds WHERE status IN ('unpaid','overdue')")->fetchColumn();
}
$recent=db()->query("SELECT title,body,created_at FROM announcements ORDER BY created_at DESC LIMIT 4")->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">RINGKASAN KELAS</p><h1>Selamat datang, <?=e($u['name'])?> 👋</h1><p class="muted">Berikut ringkasan aktivitas kelas hari ini.</p></div><span class="date-pill"><?=date('l, d F Y')?></span></div>
<?php if($u['role']==='siswa'): ?>
<div class="stats-grid"><article class="stat-card"><span class="stat-icon blue">▦</span><small>Hadir</small><strong><?= (int)($stats['hadir']??0)?></strong></article><article class="stat-card"><span class="stat-icon purple">✎</span><small>Izin / Sakit</small><strong><?= (int)($stats['izin']??0)+(int)($stats['sakit']??0)?></strong></article><article class="stat-card"><span class="stat-icon orange">!</span><small>Alpha</small><strong><?= (int)($stats['alpha']??0)?></strong></article><article class="stat-card"><span class="stat-icon green">◈</span><small>Tunggakan kas</small><strong><?=money($debt)?></strong></article></div>
<?php else: ?>
<div class="stats-grid"><article class="stat-card"><span class="stat-icon blue">♙</span><small>Total siswa</small><strong><?= (int)$stats['siswa']?></strong></article><article class="stat-card"><span class="stat-icon green">✓</span><small>Hadir hari ini</small><strong><?= (int)$stats['hadir']?></strong></article><article class="stat-card"><span class="stat-icon purple">✎</span><small>Izin menunggu</small><strong><?= (int)$stats['izin']?></strong></article><article class="stat-card"><span class="stat-icon orange">◈</span><small>Total tagihan terbuka</small><strong><?=money($debt)?></strong></article></div>
<?php endif; ?>
<div class="dashboard-grid"><section class="panel"><div class="panel-head"><div><h2>Akses cepat</h2><p class="muted">Fitur yang sering digunakan</p></div></div><div class="quick-grid"><a href="permissions.php"><b class="quick-icon blue">✎</b><span>Ajukan izin</span></a><a href="funds.php"><b class="quick-icon green">◈</b><span>Kas kelas</span></a><a href="attendance.php"><b class="quick-icon purple">▦</b><span>Absensi</span></a><a href="announcements.php"><b class="quick-icon orange">▤</b><span>Pengumuman</span></a></div></section><section class="panel"><div class="panel-head"><div><h2>Pengumuman terbaru</h2><p class="muted">Informasi dari kelas</p></div><a href="announcements.php" class="text-link">Lihat semua</a></div><?php if(!$recent): ?><p class="empty">Belum ada pengumuman.</p><?php endif; ?><?php foreach($recent as $a): ?><div class="announcement-row"><strong><?=e($a['title'])?></strong><p><?=e($a['body'])?></p><small><?=e($a['created_at'])?></small></div><?php endforeach; ?></section></div>
<?php require __DIR__.'/includes/footer.php'; ?>