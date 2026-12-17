<?php
require_once __DIR__ . '/helpers.php';
require_login();
$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$flash = take_flash();
$unread = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');
$unread->execute([$user['id']]); $unreadCount = (int)$unread->fetchColumn();
?>
<!doctype html><html lang="id" data-theme="<?=e($_COOKIE['theme'] ?? 'light')?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($pageTitle)?> · CLASSROOM</title><link rel="stylesheet" href="assets/css/app.css">
</head><body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
<a class="brand" href="dashboard.php"><span class="brand-mark">C</span><span>CLASSROOM</span></a>
<div class="side-label">MENU UTAMA</div>
<nav>
<a href="dashboard.php" class="<?=basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':''?>"><span>⌂</span>Dashboard</a>
<a href="class_profile.php"><span>▣</span>Profil Kelas</a>
<a href="attendance.php"><span>▦</span>Absensi</a>
<a href="permissions.php"><span>✎</span>Perizinan</a>
<a href="funds.php"><span>◈</span>Kas Kelas</a>
<a href="transactions.php"><span>⇄</span>Riwayat Transaksi</a>
<?php if(in_array($user['role'],['admin','guru','ketua','wakil','sekretaris','bendahara'],true)): ?>
<a href="students.php"><span>♙</span>Data Siswa</a>
<?php endif; ?>
<a href="announcements.php"><span>▤</span>Pengumuman</a>
<a href="schedules.php"><span>▦</span>Jadwal Pelajaran</a>
<a href="calendar.php"><span>▣</span>Kalender Kelas</a>
<?php if(in_array($user['role'],['admin','guru','bendahara'],true)): ?><a href="reports.php"><span>▥</span>Laporan</a><?php endif; ?>
<?php if($user['role']==='admin'): ?><a href="users.php"><span>⚙</span>Manajemen Akun</a><?php endif; ?>
</nav>
<div class="sidebar-bottom"><a href="profile.php"><span>◎</span>Profil & Pengaturan</a><a href="logout.php"><span>↪</span>Keluar</a></div>
</aside>
<main class="main-area">
<header class="topbar">
<button class="icon-btn mobile-menu" id="menuToggle" aria-label="Buka menu">☰</button>
<div class="global-search"><span>⌕</span><input id="globalSearch" type="search" placeholder="Cari siswa, transaksi, pengumuman..."><kbd>Ctrl K</kbd><div id="searchResults" class="search-results hidden"></div></div>
<div class="top-actions"><a class="icon-btn notification-link" href="notifications.php" aria-label="Notifikasi">♧<?php if($unreadCount): ?><i><?=$unreadCount?></i><?php endif; ?></a><button class="icon-btn" id="themeToggle" aria-label="Ganti tema">◐</button><a class="profile-chip" href="profile.php"><?php if(!empty($user['profile_photo'])): ?><img class="avatar avatar-img" src="media.php?user=<?=(int)$user['id']?>" alt="Foto profil"><?php else: ?><span class="avatar"><?=e(strtoupper(substr($user['name'],0,1)))?></span><?php endif; ?><span><?=e($user['name'])?><small><?=e(ucfirst($user['role']))?></small></span></a></div>
</header>
<section class="content">
<?php if($flash): ?><div class="toast <?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif; ?>
