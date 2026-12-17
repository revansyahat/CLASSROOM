</section><footer class="footer">CLASSROOM · Your Class, One Platform</footer></main>
<?php
// Five primary destinations adapt to the signed-in role. Full navigation remains in the sidebar.
$role = $user['role'] ?? 'siswa';
$navItems = [
    ['label'=>'Beranda','url'=>'dashboard.php','icon'=>'home'],
    ['label'=>'Absensi','url'=>'attendance.php','icon'=>'calendar'],
    ['label'=>'Kas','url'=>'funds.php','icon'=>'wallet'],
    ['label'=>'Notifikasi','url'=>'notifications.php','icon'=>'bell'],
    ['label'=>'Profil','url'=>'profile.php','icon'=>'user'],
];
if (in_array($role, ['guru','ketua','wakil','sekretaris'], true)) {
    $navItems[1] = ['label'=>'Persetujuan','url'=>'permissions.php','icon'=>'check'];
    $navItems[2] = ['label'=>'Siswa','url'=>'students.php','icon'=>'users'];
} elseif ($role === 'bendahara') {
    $navItems[1] = ['label'=>'Kas','url'=>'funds.php','icon'=>'wallet'];
    $navItems[2] = ['label'=>'Transaksi','url'=>'transactions.php','icon'=>'receipt'];
} elseif ($role === 'admin') {
    $navItems[1] = ['label'=>'Kelas','url'=>'class_profile.php','icon'=>'school'];
    $navItems[2] = ['label'=>'Data Siswa','url'=>'students.php','icon'=>'users'];
}
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$iconPaths = [
 'home'=>'<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-6h-4v6H4a1 1 0 0 1-1-1z"/>',
 'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15l2 2 5-5"/>',
 'wallet'=>'<rect x="2.5" y="5" width="19" height="15" rx="3"/><path d="M2.5 9h19M16 14h2"/>',
 'bell'=>'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
 'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
 'check'=>'<path d="M5 12.5 9.5 17 19 7.5"/><circle cx="12" cy="12" r="9"/>',
 'users'=>'<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8a3 3 0 0 1-2 2.83M20 21v-2a4 4 0 0 0-3-3.87"/>',
 'receipt'=>'<path d="M4 3h16v18l-3-2-3 2-3-2-3 2-4-2zM8 8h8M8 12h8M8 16h4"/>',
 'school'=>'<path d="m2 9 10-6 10 6-10 6zM6 12v5c4 3 8 3 12 0v-5M22 9v7"/>',
];
?>
<nav class="liquid-tabbar" aria-label="Navigasi utama">
  <?php foreach ($navItems as $item): $active = $currentPage === $item['url']; ?>
    <a class="tab-item<?= $active ? ' active' : '' ?>" href="<?=e($item['url'])?>" <?= $active ? 'aria-current="page"' : '' ?>>
      <span class="tab-icon"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?=$iconPaths[$item['icon']]?></svg>
      <?php if ($item['icon']==='bell' && $unreadCount): ?><i class="tab-badge"><?= $unreadCount > 9 ? '9+' : $unreadCount ?></i><?php endif; ?></span>
      <span class="tab-label"><?=e($item['label'])?></span>
    </a>
  <?php endforeach; ?>
</nav>
</div>
<script src="assets/js/app.js"></script></body></html>
