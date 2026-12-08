-- =====================================================================
-- منظومة الصحة والسلامة المهنية - مصنع الأخشاب
-- تثبيت نظيف على MySQL 8.0 / MariaDB 10.6+
-- قاعدة البيانات: ohs_wood_factory_db
--
-- هذا الملف نسخة مُصلحة من 04_OHS_WoodFactory_Database.sql الأصلي:
--   * أزيلت أوامر ALTER TABLE ... ADD COLUMN IF NOT EXISTS (صيغة MariaDB فقط
--     ويرفضها MySQL 8)، فكل الأعمدة تُنشأ داخل CREATE TABLE.
--   * أزيلت أوامر الترقية من إصدار سابق (MODIFY COLUMN / UPDATE status).
--   * بقيت أسماء الأعمدة والأنواع والفهارس والمفاتيح كما هي.
--   * قيود CHECK تُعرّف داخل الجدول نفسه، والعمود المحتسب risk_score كما هو.
--
-- للاستخدام من phpMyAdmin: استورد الملف كاملاً مرة واحدة على قاعدة فارغة.
-- لإعادة التثبيت من الصفر: DROP DATABASE ohs_wood_factory_db; ثم استورد الملف.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS ohs_wood_factory_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ohs_wood_factory_db;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 1) الأقسام
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS departments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO departments (department_name) VALUES
('الإنتاج والنجارة'),('التقطيع والنشر'),('الصنفرة والتشطيب'),
('التخزين والمخازن'),('الصيانة'),('الإدارة'),('السلامة والصحة المهنية');

-- ---------------------------------------------------------------------
-- 2) المستخدمون (كلمة المرور تُخزَّن بـ password_hash() / bcrypt)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  department_id BIGINT UNSIGNED NULL,
  job_title VARCHAR(120) NULL,
  role ENUM('worker','safety_officer','supervisor','admin') NOT NULL DEFAULT 'worker',
  status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ohs_user_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  INDEX idx_ohs_user_role_dept (role,department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3) البلاغات
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS incidents (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_code VARCHAR(32) NOT NULL UNIQUE,
  reported_by BIGINT UNSIGNED NULL,
  incident_type VARCHAR(120) NOT NULL,
  zone VARCHAR(120) NOT NULL,
  specific_location VARCHAR(180) NULL,
  incident_datetime DATETIME NOT NULL,
  reported_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  severity ENUM('low','medium','high','critical') NOT NULL,
  description TEXT NOT NULL,
  has_casualties BOOLEAN NOT NULL DEFAULT FALSE,
  injured_person_name VARCHAR(150) NULL,
  injury_nature TEXT NULL,
  immediate_actions TEXT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'new',
  assigned_officer BIGINT UNSIGNED NULL,
  assigned_supervisor BIGINT UNSIGNED NULL,
  response_at DATETIME NULL,
  response_minutes DECIMAL(10,2) NULL,
  accepted_at DATETIME NULL,
  inspected_at DATETIME NULL,
  action_started_at DATETIME NULL,
  maintenance_referred_at DATETIME NULL,
  verification_requested_at DATETIME NULL,
  closed_at DATETIME NULL,
  closure_note TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_incident_reporter FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_incident_officer FOREIGN KEY (assigned_officer) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_incident_supervisor FOREIGN KEY (assigned_supervisor) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT chk_incident_response_minutes CHECK (response_minutes IS NULL OR response_minutes >= 0),
  INDEX idx_incident_status_severity (status,severity),
  INDEX idx_incident_datetime (incident_datetime),
  INDEX idx_incident_reporter (reported_by),
  INDEX idx_incident_assigned (assigned_officer,assigned_supervisor)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4) سجل حالات البلاغ
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS incident_status_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id BIGINT UNSIGNED NOT NULL,
  from_status VARCHAR(40) NULL,
  to_status VARCHAR(40) NOT NULL,
  changed_by BIGINT UNSIGNED NULL,
  change_note TEXT NULL,
  changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_incident_history_incident FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
  CONSTRAINT fk_incident_history_user FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_incident_history_time (incident_id,changed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5) مرفقات البلاغ
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS incident_attachments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id BIGINT UNSIGNED NOT NULL,
  uploaded_by BIGINT UNSIGNED NULL,
  file_path VARCHAR(500) NOT NULL,
  original_name VARCHAR(255) NULL,
  mime_type VARCHAR(120) NULL,
  file_size BIGINT UNSIGNED NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_incident_attachment FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
  CONSTRAINT fk_incident_attachment_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6) سجل إجراءات البلاغ
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS incident_action_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id BIGINT UNSIGNED NOT NULL,
  action_type VARCHAR(80) NOT NULL,
  action_description TEXT NOT NULL,
  performed_by BIGINT UNSIGNED NULL,
  performed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_incident_action_incident FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
  CONSTRAINT fk_incident_action_user FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_incident_action_time (incident_id,performed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7) أرقام الطوارئ
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS emergency_contacts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  contact_name VARCHAR(150) NOT NULL,
  contact_type VARCHAR(100) NOT NULL,
  phone_number VARCHAR(30) NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order SMALLINT NOT NULL DEFAULT 0,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_emergency_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_emergency_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_emergency_active_order (is_active,sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO emergency_contacts (contact_name,contact_type,phone_number,sort_order)
SELECT 'الإسعاف','إسعاف','123',1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM emergency_contacts WHERE phone_number='123');
INSERT INTO emergency_contacts (contact_name,contact_type,phone_number,sort_order)
SELECT 'الحماية المدنية','حريق','180',2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM emergency_contacts WHERE phone_number='180');
INSERT INTO emergency_contacts (contact_name,contact_type,phone_number,sort_order)
SELECT 'الشرطة','شرطة','122',3 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM emergency_contacts WHERE phone_number='122');

-- ---------------------------------------------------------------------
-- 8) دليل إجراءات السلامة
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS safety_procedures (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  procedure_code VARCHAR(40) NOT NULL UNIQUE,
  problem_type VARCHAR(150) NOT NULL,
  procedure_title VARCHAR(180) NOT NULL,
  procedure_steps LONGTEXT NOT NULL,
  is_active BOOLEAN NOT NULL DEFAULT TRUE,
  version_no SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_procedure_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_procedure_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_procedure_type_active (problem_type,is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO safety_procedures (procedure_code,problem_type,procedure_title,procedure_steps) VALUES
('WOOD-DUST','غبار ونشارة الخشب','التعامل مع غبار ونشارة الخشب','إيقاف مصدر الانبعاث إن أمكن بأمان؛ عزل المنطقة؛ فحص نظام شفط الغبار؛ منع مصادر الاشتعال؛ استخدام معدات الوقاية المناسبة؛ توثيق السبب والإجراء.'),
('FIRE-SMOKE','حريق أو دخان','الاستجابة للحريق أو الدخان','إطلاق الإنذار؛ إيقاف المعدات والطاقة إذا كان ذلك آمنًا؛ إخلاء العاملين إلى نقطة التجمع؛ الاتصال بالطوارئ؛ لا يتعامل مع الحريق إلا شخص مدرب وبمعدات مناسبة.'),
('INJURY','إصابة عامل','التعامل مع إصابة عامل','تأمين موقع الحادث وإيقاف المعدة؛ طلب الإسعاف عند الحاجة؛ تقديم الإسعافات بواسطة شخص مؤهل؛ عدم تحريك المصاب عند الاشتباه بإصابة خطيرة؛ توثيق الواقعة.'),
('MACHINE','تعطل آلة أو معدة','التعامل مع تعطل المعدات','إيقاف المعدة؛ عزل مصادر الطاقة وتطبيق القفل ووضع بطاقة التحذير بواسطة المختص؛ منع إعادة التشغيل؛ إبلاغ الصيانة ومسؤول السلامة.'),
('CHEMICAL','تسرب دهانات أو مواد لاصقة','التعامل مع التسرب الكيميائي','عزل المكان وتهويته؛ إبعاد مصادر الاشتعال؛ الرجوع إلى صحيفة بيانات سلامة المادة؛ استخدام معدات الوقاية؛ احتواء التسرب بواسطة فريق مدرب.'),
('UNSAFE','خطر وشيك أو سلوك غير آمن','التعامل مع الخطر الوشيك','إيقاف العمل عند وجود خطر مباشر؛ تحذير العاملين؛ تأمين المنطقة؛ إزالة السبب بواسطة المختص؛ إعادة تقييم المخاطر قبل استئناف العمل.');

-- ---------------------------------------------------------------------
-- 9) تقييم المخاطر (risk_score عمود محتسب = probability * impact)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS risk_assessments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  risk_code VARCHAR(32) NOT NULL UNIQUE,
  created_by BIGINT UNSIGNED NULL,
  risk_source VARCHAR(180) NOT NULL,
  location VARCHAR(180) NOT NULL,
  probability TINYINT UNSIGNED NOT NULL,
  impact TINYINT UNSIGNED NOT NULL,
  risk_score SMALLINT UNSIGNED GENERATED ALWAYS AS (probability * impact) STORED,
  severity ENUM('low','medium','high','critical') NOT NULL,
  corrective_action TEXT NOT NULL,
  due_date DATE NULL,
  status ENUM('open','in_progress','controlled','closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_risk_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT chk_risk_probability CHECK (probability BETWEEN 1 AND 5),
  CONSTRAINT chk_risk_impact CHECK (impact BETWEEN 1 AND 5),
  INDEX idx_risk_status_score (status,risk_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10) الإجراءات التصحيحية
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS corrective_actions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id BIGINT UNSIGNED NULL,
  risk_assessment_id BIGINT UNSIGNED NULL,
  assigned_to BIGINT UNSIGNED NULL,
  action_category VARCHAR(120) NOT NULL,
  action_description TEXT NOT NULL,
  due_date DATE NULL,
  completed_at DATETIME NULL,
  status ENUM('open','in_progress','completed','overdue') NOT NULL DEFAULT 'open',
  officer_notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_action_incident FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
  CONSTRAINT fk_action_risk FOREIGN KEY (risk_assessment_id) REFERENCES risk_assessments(id) ON DELETE CASCADE,
  CONSTRAINT fk_action_assignee FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_action_incident_status (incident_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11) جولات الفحص
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS safety_inspections (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  inspection_code VARCHAR(32) NOT NULL UNIQUE,
  inspector_id BIGINT UNSIGNED NULL,
  department_id BIGINT UNSIGNED NULL,
  inspection_date DATE NOT NULL,
  checklist_area VARCHAR(180) NOT NULL,
  findings TEXT NULL,
  score TINYINT UNSIGNED NULL,
  status ENUM('scheduled','completed','needs_action','cancelled') NOT NULL DEFAULT 'scheduled',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_safety_inspector FOREIGN KEY (inspector_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_safety_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  CONSTRAINT chk_safety_score CHECK (score IS NULL OR score BETWEEN 0 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12) الإشعارات
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  incident_id BIGINT UNSIGNED NULL,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  is_read BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ohs_notification_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_ohs_notification_incident FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
  INDEX idx_notification_user_read (user_id,is_read,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13) سجل التدقيق
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  action VARCHAR(160) NOT NULL,
  entity_type VARCHAR(100) NOT NULL,
  entity_id BIGINT UNSIGNED NULL,
  details JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ohs_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_audit_entity (entity_type,entity_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 14) مصفوفة صلاحيات الأدوار
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS role_permissions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role ENUM('worker','safety_officer','supervisor','admin') NOT NULL,
  permission_code VARCHAR(100) NOT NULL,
  is_allowed BOOLEAN NOT NULL DEFAULT TRUE,
  UNIQUE KEY uq_role_permission (role,permission_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO role_permissions (role,permission_code,is_allowed) VALUES
('worker','incident.create',1),('worker','incident.view_own',1),('worker','incident.add_comment',1),
('worker','incident.change_status',0),('worker','incident.close',0),('worker','users.manage',0),
('safety_officer','incident.view_all',1),('safety_officer','incident.accept',1),('safety_officer','incident.inspect',1),
('safety_officer','incident.manage_action',1),('safety_officer','incident.refer_maintenance',1),
('safety_officer','incident.verify',1),('safety_officer','incident.close',1),
('safety_officer','emergency_contacts.manage',1),('safety_officer','procedures.manage',1),
('supervisor','incident.view_department',1),('supervisor','incident.add_field_note',1),
('supervisor','safety_alert.create',1),('supervisor','incident.close',0),('supervisor','incident.change_status',0),
('admin','reports.view_all',1),('admin','users.manage',1),('admin','permissions.view',1),
('admin','incident.view_all',1),('admin','incident.change_operational_status',0),('admin','incident.close',0);

-- حالات البلاغ المعتمدة:
-- new | received | inspecting | action_in_progress | awaiting_maintenance | awaiting_verification | closed
-- لا تُنشأ حسابات بكلمات مرور افتراضية. الحسابات تُنشأ من التطبيق أو من Seeder المشروع.
