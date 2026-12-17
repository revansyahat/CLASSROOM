CREATE DATABASE IF NOT EXISTS classroom_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE classroom_db;

CREATE TABLE roles (id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(30) NOT NULL UNIQUE);
INSERT INTO roles(name) VALUES ('siswa'),('guru'),('ketua'),('wakil'),('sekretaris'),('bendahara'),('admin');

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 profile_photo VARCHAR(255) NULL,
 student_number VARCHAR(40) NULL UNIQUE,
 role ENUM('siswa','guru','ketua','wakil','sekretaris','bendahara','admin') NOT NULL DEFAULT 'siswa',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_users_role_active(role,is_active), INDEX idx_users_name(name)
) ENGINE=InnoDB;

CREATE TABLE attendance (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 attendance_date DATE NOT NULL,
 status ENUM('hadir','izin','sakit','alpha') NOT NULL,
 recorded_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_student_date(student_id,attendance_date),
 INDEX idx_attendance_date_status(attendance_date,status),
 CONSTRAINT fk_att_student FOREIGN KEY(student_id) REFERENCES users(id),
 CONSTRAINT fk_att_recorder FOREIGN KEY(recorded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE permission_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 type ENUM('izin','sakit') NOT NULL,
 reason TEXT NOT NULL,
 absence_date DATE NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_permission_status(status,created_at),
 CONSTRAINT fk_permission_student FOREIGN KEY(student_id) REFERENCES users(id),
 CONSTRAINT fk_permission_reviewer FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE permission_evidence (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 permission_id BIGINT UNSIGNED NOT NULL UNIQUE,
 stored_name VARCHAR(255) NOT NULL,
 original_name VARCHAR(255) NOT NULL,
 mime_type VARCHAR(100) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_evidence_permission FOREIGN KEY(permission_id) REFERENCES permission_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE class_funds (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 due_date DATE NOT NULL,
 description VARCHAR(255) NOT NULL DEFAULT 'Kas kelas',
 status ENUM('unpaid','overdue','paid') NOT NULL DEFAULT 'unpaid',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_funds_student_status(student_id,status),
 CONSTRAINT fk_funds_student FOREIGN KEY(student_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE payment_methods (
 id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(30) NOT NULL UNIQUE,
 display_name VARCHAR(60) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1
);
INSERT INTO payment_methods(code,display_name) VALUES ('bank_transfer','Transfer Bank'),('qris','QRIS'),('gopay','GoPay'),('dana','DANA'),('ovo','OVO'),('shopeepay','ShopeePay'),('manual','Manual');

CREATE TABLE payment_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 fund_id BIGINT UNSIGNED NOT NULL,
 user_id BIGINT UNSIGNED NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 method VARCHAR(30) NOT NULL,
 status ENUM('pending','paid','rejected','failed') NOT NULL DEFAULT 'pending',
 provider_reference VARCHAR(100) NOT NULL UNIQUE,
 provider_transaction_id VARCHAR(150) NULL,
 verified_by BIGINT UNSIGNED NULL,
 verified_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_payment_status(status,created_at),
 CONSTRAINT fk_payment_fund FOREIGN KEY(fund_id) REFERENCES class_funds(id),
 CONSTRAINT fk_payment_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_payment_verifier FOREIGN KEY(verified_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE fund_expenses (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 created_by BIGINT UNSIGNED NOT NULL,
 amount DECIMAL(12,2) NOT NULL,
 description VARCHAR(255) NOT NULL,
 expense_date DATE NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_expense_creator FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE notifications (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 type ENUM('info','success','warning','error') NOT NULL DEFAULT 'info',
 is_read TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_notifications_user_read(user_id,is_read,created_at),
 CONSTRAINT fk_notification_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE announcements (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 author_id BIGINT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_announcement_author FOREIGN KEY(author_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE schedules (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 day_name ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 subject VARCHAR(120) NOT NULL,
 teacher VARCHAR(120) NULL,
 room VARCHAR(60) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 action VARCHAR(100) NOT NULL,
 detail TEXT NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_audit_created(created_at),
 CONSTRAINT fk_audit_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


CREATE TABLE class_profile (
 id TINYINT UNSIGNED PRIMARY KEY DEFAULT 1,
 class_name VARCHAR(100) NOT NULL DEFAULT 'Kelas',
 school_name VARCHAR(160) NULL,
 academic_year VARCHAR(30) NULL,
 homeroom_teacher_id BIGINT UNSIGNED NULL,
 class_description TEXT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_class_teacher FOREIGN KEY(homeroom_teacher_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT INTO class_profile(id,class_name) VALUES(1,'Kelas Saya');

CREATE TABLE login_attempts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 ip_address VARCHAR(45) NOT NULL,
 email VARCHAR(190) NOT NULL,
 success TINYINT(1) NOT NULL DEFAULT 0,
 attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_login_attempts(ip_address,attempted_at,success)
) ENGINE=InnoDB;
