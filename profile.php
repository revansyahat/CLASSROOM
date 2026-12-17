<?php
require_once __DIR__.'/includes/helpers.php'; require_login(); $u=current_user(); $pageTitle='Profil';
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();
 try {
  $name=trim($_POST['name']??''); $studentNo=trim($_POST['student_number']??'');
  if(mb_strlen($name)<2) throw new RuntimeException('Nama terlalu pendek.');
  if(!empty($_FILES['photo']['name'])) {
   $photo=upload_profile_photo($_FILES['photo']);
   $q=db()->prepare('UPDATE users SET profile_photo=? WHERE id=?'); $q->execute([$photo,$u['id']]);
   $_SESSION['user']['profile_photo']=$photo;
  }
  $q=db()->prepare('UPDATE users SET name=?, student_number=? WHERE id=?'); $q->execute([$name,$studentNo!==''?$studentNo:null,$u['id']]);
  $_SESSION['user']['name']=$name;
  if(isset($_POST['new_password']) && $_POST['new_password']!=='') {
   if(strlen($_POST['new_password'])<12) throw new RuntimeException('Kata sandi baru minimal 12 karakter.');
   $q=db()->prepare('UPDATE users SET password_hash=? WHERE id=?'); $q->execute([password_hash($_POST['new_password'],PASSWORD_DEFAULT),$u['id']]);
  }
  log_activity('profile_updated'); flash('success','Profil berhasil diperbarui.');
 } catch(Throwable $e) { flash('error',$e->getMessage()); }
 redirect('profile.php');
}
$q=db()->prepare('SELECT name,email,role,student_number,profile_photo FROM users WHERE id=?');$q->execute([$u['id']]);$profile=$q->fetch();
require __DIR__.'/includes/header.php'; ?>
<div class="page-heading"><div><p class="eyebrow">AKUN</p><h1>Profil & pengaturan</h1><p class="muted">Kelola identitas dan keamanan akunmu.</p></div></div>
<section class="panel narrow"><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="profile-editor"><img class="profile-photo large" src="media.php?user=<?=(int)$u['id']?>" alt="Foto profil"><div><strong><?=e($profile['name'])?></strong><p class="muted">Foto JPG, PNG, atau WEBP · maksimal 3 MB</p></div></div><label>Foto profil</label><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><label>Nama lengkap</label><input name="name" value="<?=e($profile['name'])?>" required minlength="2"><label>Nomor induk siswa (opsional)</label><input name="student_number" value="<?=e($profile['student_number']??'')?>" maxlength="40"><label>Email (tidak dapat diubah)</label><input value="<?=e($profile['email'])?>" disabled><label>Role</label><input value="<?=e($profile['role'])?>" disabled><label>Kata sandi baru (minimal 12 karakter)</label><input type="password" name="new_password" minlength="12" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah"><button class="btn primary">Simpan perubahan</button></form></section>
<?php require __DIR__.'/includes/footer.php'; ?>
