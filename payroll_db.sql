-- ============================================================
-- PAYROLL SYSTEM DATABASE
-- CodeIgniter 3 - MySQL
-- ============================================================

CREATE DATABASE IF NOT EXISTS payroll_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE payroll_db;

-- ============================================================
-- MASTER TABLES
-- ============================================================

CREATE TABLE `m_gender` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(10) NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_gender` VALUES (1,'L','Laki-Laki',NOW(),NOW()), (2,'P','Perempuan',NOW(),NOW());

CREATE TABLE `m_religion` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(10) NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_religion` VALUES 
(1,'ISL','Islam',NOW(),NOW()),
(2,'KRI','Kristen',NOW(),NOW()),
(3,'KAT','Katolik',NOW(),NOW()),
(4,'HIN','Hindu',NOW(),NOW()),
(5,'BUD','Buddha',NOW(),NOW()),
(6,'KHO','Khonghucu',NOW(),NOW());

CREATE TABLE `m_grade` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(10) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `basic_salary` DECIMAL(15,2) DEFAULT 0,
  `meal_allowance` DECIMAL(15,2) DEFAULT 0,
  `transport_allowance` DECIMAL(15,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_grade` VALUES
(1,'G1','Grade 1',4000000,30000,20000,NOW(),NOW()),
(2,'G2','Grade 2',5000000,35000,25000,NOW(),NOW()),
(3,'G3','Grade 3',6500000,40000,30000,NOW(),NOW()),
(4,'G4','Grade 4',8000000,45000,35000,NOW(),NOW()),
(5,'G5','Grade 5',10000000,50000,40000,NOW(),NOW());

CREATE TABLE `m_title` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(10) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_title` VALUES
(1,'STF','Staff',NOW(),NOW()),
(2,'SPV','Supervisor',NOW(),NOW()),
(3,'MGR','Manager',NOW(),NOW()),
(4,'DIR','Director',NOW(),NOW()),
(5,'OPR','Operator',NOW(),NOW()),
(6,'TEC','Teknisi',NOW(),NOW());

CREATE TABLE `m_work_location` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `address` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_work_location` VALUES
(1,'HO','Head Office','Jl. Sudirman No.1, Jakarta',NOW(),NOW()),
(2,'PLT1','Plant 1 - Cikarang','Kawasan Industri EJIP, Cikarang',NOW(),NOW()),
(3,'PLT2','Plant 2 - Karawang','Kawasan Industri Karawang',NOW(),NOW());

CREATE TABLE `m_vendor` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `contact_person` VARCHAR(100),
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_vendor` VALUES
(1,'INT','Internal',NULL,NULL,NULL,NOW(),NOW()),
(2,'OUTK1','Outsourcing Partner A','John Doe','081234567890','john@example.com',NOW(),NOW()),
(3,'OUTK2','Outsourcing Partner B','Jane Doe','081234567891','jane@example.com',NOW(),NOW());

CREATE TABLE `m_group_shift` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `description` VARCHAR(200),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_group_shift` VALUES
(1,'Group A','Shift Reguler Pagi',NOW(),NOW()),
(2,'Group B','Shift Reguler Siang',NOW(),NOW()),
(3,'Group C','Shift Malam',NOW(),NOW()),
(4,'Group D','Non-Shift / Office Hours',NOW(),NOW());

-- ============================================================
-- EMPLOYEE TABLE
-- ============================================================

CREATE TABLE `m_employee` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `gender_id` INT(11),
  `birth_date` DATE,
  `place_of_birth` VARCHAR(100),
  `religion_id` INT(11),
  `ktp` VARCHAR(20),
  `join_date` DATE,
  `grade_id` INT(11),
  `title_id` INT(11),
  `work_location_id` INT(11),
  `bpjs_tk` VARCHAR(30),
  `bpjs_kes` VARCHAR(30),
  `phone1` VARCHAR(20),
  `phone2` VARCHAR(20),
  `email` VARCHAR(100),
  `vendor_id` INT(11),
  `group_shift` INT(11),
  `active` TINYINT(1) DEFAULT 1,
  `photo` VARCHAR(200),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`gender_id`) REFERENCES `m_gender`(`id`),
  FOREIGN KEY (`religion_id`) REFERENCES `m_religion`(`id`),
  FOREIGN KEY (`grade_id`) REFERENCES `m_grade`(`id`),
  FOREIGN KEY (`title_id`) REFERENCES `m_title`(`id`),
  FOREIGN KEY (`work_location_id`) REFERENCES `m_work_location`(`id`),
  FOREIGN KEY (`vendor_id`) REFERENCES `m_vendor`(`id`),
  FOREIGN KEY (`group_shift`) REFERENCES `m_group_shift`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `m_address` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `employee_id` INT(11) NOT NULL,
  `address1` TEXT,
  `address2` TEXT,
  `city` VARCHAR(100),
  `province` VARCHAR(100),
  `postal_code` VARCHAR(10),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`employee_id`) REFERENCES `m_employee`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SHIFT MASTER
-- ============================================================

CREATE TABLE `m_shift` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `code` VARCHAR(10) NOT NULL,
  `time_in` TIME NOT NULL,
  `time_out` TIME NOT NULL,
  `cross_midnight` TINYINT(1) DEFAULT 0,
  `tolerance_in` INT DEFAULT 15 COMMENT 'minutes',
  `tolerance_out` INT DEFAULT 15 COMMENT 'minutes',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `m_shift` VALUES
(1,'Shift 1','S1','07:00:00','15:00:00',0,15,15,NOW()),
(2,'Shift 2','S2','15:00:00','23:00:00',0,15,15,NOW()),
(3,'Shift 3','S3','23:00:00','07:00:00',1,15,15,NOW());

-- ============================================================
-- ATTENDANCE TABLE
-- ============================================================

CREATE TABLE `t_attendance` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `employee_id` INT(11) NOT NULL,
  `shift_id` INT(11),
  `attendance_date` DATE NOT NULL,
  `time_in` TIME,
  `time_out` TIME,
  `late_in` INT DEFAULT 0 COMMENT 'minutes late',
  `early_out` INT DEFAULT 0 COMMENT 'minutes early',
  `overtime` INT DEFAULT 0 COMMENT 'minutes overtime',
  `status` ENUM('H','A','S','I','L','OFF') DEFAULT 'H' COMMENT 'H=Hadir,A=Alpha,S=Sakit,I=Izin,L=Libur,OFF=Day Off',
  `note` TEXT,
  `source` ENUM('manual','upload','api') DEFAULT 'manual',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_emp_date` (`employee_id`, `attendance_date`),
  FOREIGN KEY (`employee_id`) REFERENCES `m_employee`(`id`),
  FOREIGN KEY (`shift_id`) REFERENCES `m_shift`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PAYROLL TABLE
-- ============================================================

CREATE TABLE `t_payroll` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `employee_id` INT(11) NOT NULL,
  `period_month` INT(2) NOT NULL,
  `period_year` INT(4) NOT NULL,
  `work_days` INT DEFAULT 0,
  `present_days` INT DEFAULT 0,
  `absent_days` INT DEFAULT 0,
  `sick_days` INT DEFAULT 0,
  `leave_days` INT DEFAULT 0,
  `late_total` INT DEFAULT 0 COMMENT 'total minutes',
  `overtime_total` INT DEFAULT 0 COMMENT 'total minutes',
  `basic_salary` DECIMAL(15,2) DEFAULT 0,
  `meal_allowance` DECIMAL(15,2) DEFAULT 0,
  `transport_allowance` DECIMAL(15,2) DEFAULT 0,
  `overtime_pay` DECIMAL(15,2) DEFAULT 0,
  `late_deduction` DECIMAL(15,2) DEFAULT 0,
  `absent_deduction` DECIMAL(15,2) DEFAULT 0,
  `bpjs_tk_deduction` DECIMAL(15,2) DEFAULT 0,
  `bpjs_kes_deduction` DECIMAL(15,2) DEFAULT 0,
  `tax_deduction` DECIMAL(15,2) DEFAULT 0,
  `gross_salary` DECIMAL(15,2) DEFAULT 0,
  `net_salary` DECIMAL(15,2) DEFAULT 0,
  `status` ENUM('draft','approved','paid') DEFAULT 'draft',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_emp_period` (`employee_id`, `period_month`, `period_year`),
  FOREIGN KEY (`employee_id`) REFERENCES `m_employee`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- USERS TABLE
-- ============================================================

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100),
  `role` ENUM('admin','hr','finance','viewer') DEFAULT 'viewer',
  `active` TINYINT(1) DEFAULT 1,
  `last_login` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` VALUES (1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Administrator','admin@payroll.com','admin',1,NULL,NOW());
-- Default password: password

-- ============================================================
-- API TOKENS
-- ============================================================

CREATE TABLE `api_tokens` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `token` VARCHAR(64) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `active` TINYINT(1) DEFAULT 1,
  `last_used` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `api_tokens` VALUES (1, 'payroll_api_token_2024_secure_key_abc123', 'Default API Token', 1, NULL, NOW());

-- ============================================================
-- SAMPLE EMPLOYEES
-- ============================================================

INSERT INTO `m_employee` (`code`,`name`,`gender_id`,`birth_date`,`place_of_birth`,`religion_id`,`ktp`,`join_date`,`grade_id`,`title_id`,`work_location_id`,`bpjs_tk`,`bpjs_kes`,`phone1`,`email`,`vendor_id`,`group_shift`,`active`) VALUES
('EMP001','Ahmad Fauzi',1,'1990-05-15','Jakarta',1,'3171012345678901','2020-01-01',3,2,2,'1234567890','0987654321','08123456781','ahmad.fauzi@company.com',1,1,1),
('EMP002','Siti Rahayu',2,'1992-08-20','Bandung',1,'3273012345678902','2019-06-01',2,1,2,'1234567891','0987654322','08123456782','siti.rahayu@company.com',1,2,1),
('EMP003','Budi Santoso',1,'1988-03-10','Surabaya',1,'3578012345678903','2018-03-15',4,3,1,'1234567892','0987654323','08123456783','budi.santoso@company.com',1,3,1),
('EMP004','Dewi Lestari',2,'1995-11-25','Yogyakarta',1,'3404012345678904','2021-09-01',1,1,3,'1234567893','0987654324','08123456784','dewi.lestari@company.com',2,4,1),
('EMP005','Rizky Pratama',1,'1993-07-30','Medan',1,'1271012345678905','2020-07-01',3,2,2,'1234567894','0987654325','08123456785','rizky.pratama@company.com',1,1,1);

INSERT INTO `m_address` (`employee_id`,`address1`,`address2`,`city`,`province`,`postal_code`) VALUES
(1,'Jl. Melati No. 10 RT 001/002','Kel. Cibitung Kec. Cibitung','Bekasi','Jawa Barat','17520'),
(2,'Jl. Mawar No. 5','Kel. Jababeka','Cikarang','Jawa Barat','17550'),
(3,'Jl. Anggrek No. 15 RT 003/004','','Jakarta Selatan','DKI Jakarta','12345'),
(4,'Jl. Kenanga No. 8','Kel. Kemuning','Karawang','Jawa Barat','41351'),
(5,'Jl. Dahlia No. 20','','Cikarang Utara','Jawa Barat','17530');
