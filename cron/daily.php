<?php
// Jalankan via cron sekali sehari. Contoh: php /path/to/CLASSROOM/cron/daily.php
require_once dirname(__DIR__).'/includes/helpers.php';
$pdo=db();
// Ubah tagihan lewat jatuh tempo menjadi overdue.
$pdo->exec("UPDATE class_funds SET status='overdue' WHERE status='unpaid' AND due_date < CURDATE()");
// Notifikasi alpha tujuh hari terakhir. Cegah spam: satu notifikasi serupa per siswa per hari.
$students=$pdo->query("SELECT DISTINCT student_id FROM attendance WHERE status='alpha' AND attendance_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchAll(PDO::FETCH_COLUMN);
foreach($students as $sid){
 $q=$pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND title='Pengingat kehadiran' AND DATE(created_at)=CURDATE()");$q->execute([$sid]);
 if(!(int)$q->fetchColumn()) notify_user((int)$sid,'Pengingat kehadiran','Terdapat catatan Alpha dalam 7 hari terakhir. Periksa riwayat absensi.','warning');
}
$debts=$pdo->query("SELECT DISTINCT student_id FROM class_funds WHERE status='overdue' AND due_date <= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")->fetchAll(PDO::FETCH_COLUMN);
foreach($debts as $sid){
 $q=$pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND title='Pengingat tunggakan kas' AND DATE(created_at)=CURDATE()");$q->execute([$sid]);
 if(!(int)$q->fetchColumn()) notify_user((int)$sid,'Pengingat tunggakan kas','Ada tagihan kas yang telah melewati jatuh tempo minimal 7 hari.','warning');
}
echo "Daily checks completed.\n";
