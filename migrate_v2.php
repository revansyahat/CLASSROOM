<?php
require_once __DIR__.'/config/database.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only\\n"); }
$pdo=db();
function hasColumn(PDO $pdo,string $table,string $column):bool{$q=$pdo->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?");$q->execute([$table,$column]);return (bool)$q->fetchColumn();}
if(!hasColumn($pdo,'users','profile_photo')) $pdo->exec("ALTER TABLE users ADD profile_photo VARCHAR(255) NULL AFTER password_hash");
if(!hasColumn($pdo,'users','student_number')) $pdo->exec("ALTER TABLE users ADD student_number VARCHAR(40) NULL UNIQUE AFTER profile_photo");
$pdo->exec("CREATE TABLE IF NOT EXISTS class_profile (id TINYINT UNSIGNED PRIMARY KEY DEFAULT 1,class_name VARCHAR(100) NOT NULL DEFAULT 'Kelas',school_name VARCHAR(160) NULL,academic_year VARCHAR(30) NULL,homeroom_teacher_id BIGINT UNSIGNED NULL,class_description TEXT NULL,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,CONSTRAINT fk_class_teacher FOREIGN KEY(homeroom_teacher_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB");
$pdo->exec("INSERT IGNORE INTO class_profile(id,class_name) VALUES(1,'Kelas Saya')");
$pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,ip_address VARCHAR(45) NOT NULL,email VARCHAR(190) NOT NULL,success TINYINT(1) NOT NULL DEFAULT 0,attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_login_attempts(ip_address,attempted_at,success)) ENGINE=InnoDB");
echo "MIGRASI CLASSROOM V2 BERHASIL\\n";
