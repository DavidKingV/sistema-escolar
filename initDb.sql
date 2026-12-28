-- =============================================================
-- initDb.sql — Crea la base desde cero o actualiza una existente.
--
-- Uso:  php initDb.php          (toma DB_HOST/DB_USER/DB_NAME del .env)
--
-- La estructura corresponde a producción (revisada el 2026-12-28).
-- No contiene USE, DROP, TRUNCATE ni DELETE: conserva los datos y se
-- puede ejecutar varias veces. Requiere MariaDB 10.4 o posterior.
-- =============================================================

SET NAMES utf8mb4;

-- =============================================================
-- 1. TABLAS (en orden de dependencias; solo se crean si no existen)
-- =============================================================

CREATE TABLE IF NOT EXISTS `carreers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  `area` varchar(100) NOT NULL,
  `subarea` varchar(100) NOT NULL,
  `descripcion` varchar(400) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `data_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(12) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `microsoft_admins` (
  `id` int(11) NOT NULL,
  `microsoft_id` text NOT NULL,
  `microsoft_user_name` varchar(200) NOT NULL,
  `microsoft_user_email` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `practical_hours_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `registrationApplications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstName` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lastNames` varchar(200) NOT NULL,
  `gender` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `birthday` date NOT NULL,
  `placeBirth` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nationality` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `curp` varchar(300) NOT NULL,
  `age` int(10) DEFAULT NULL,
  `civilStatus` varchar(200) NOT NULL,
  `adress` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lastStudies` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `program` varchar(200) NOT NULL,
  `pdf` longblob NOT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `controlNo` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `students_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) DEFAULT NULL,
  `nombre` text NOT NULL,
  `descripcion` varchar(300) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  `genero` varchar(25) NOT NULL,
  `nacimiento` varchar(11) NOT NULL,
  `estado_civil` varchar(30) NOT NULL,
  `telefono` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_carreer` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `fecha_inicio` varchar(11) NOT NULL,
  `fecha_termino` varchar(11) NOT NULL,
  `descripcion` varchar(400) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_carreer` (`id_carreer`) USING BTREE,
  CONSTRAINT `groups_ibfk_2` FOREIGN KEY (`id_carreer`) REFERENCES `carreers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `login_teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_teacher` int(11) NOT NULL,
  `user` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `hashed_password` text NOT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_techaer` (`id_teacher`),
  CONSTRAINT `login_teachers_ibfk_1` FOREIGN KEY (`id_teacher`) REFERENCES `teachers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `login_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `data_user` int(11) NOT NULL,
  `user` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `hashed_password` text DEFAULT NULL,
  `type` varchar(100) NOT NULL,
  `estado` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `data_user` (`data_user`),
  CONSTRAINT `login_users_ibfk_1` FOREIGN KEY (`data_user`) REFERENCES `data_users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `subject_child` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_subject` int(11) NOT NULL,
  `clave` varchar(100) DEFAULT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` varchar(300) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_subject` (`id_subject`),
  CONSTRAINT `subject_child_ibfk_1` FOREIGN KEY (`id_subject`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `subjects_teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_subjet` int(11) NOT NULL,
  `id_teacher` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_subjet` (`id_subjet`),
  KEY `id_teacher` (`id_teacher`),
  CONSTRAINT `subjects_teachers_ibfk_1` FOREIGN KEY (`id_teacher`) REFERENCES `teachers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `subjects_teachers_ibfk_2` FOREIGN KEY (`id_subjet`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `user_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(150) NOT NULL,
  `provider` enum('local','microsoft') NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `user_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(150) NOT NULL,
  `provider` enum('local','microsoft') NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `carreers_subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_subject` int(11) NOT NULL,
  `id_child_subject` int(11) DEFAULT NULL,
  `id_carreer` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subject_carreer` (`id_subject`,`id_carreer`),
  KEY `id_subjet` (`id_subject`),
  KEY `id_career` (`id_carreer`),
  KEY `id_child_subject` (`id_child_subject`),
  CONSTRAINT `carreers_subjects_ibfk_1` FOREIGN KEY (`id_subject`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `carreers_subjects_ibfk_2` FOREIGN KEY (`id_carreer`) REFERENCES `carreers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `carreers_subjects_ibfk_3` FOREIGN KEY (`id_child_subject`) REFERENCES `subject_child` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `childsubjects_techers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_childsubject` int(11) NOT NULL,
  `id_teacher` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_childsubject` (`id_childsubject`),
  KEY `id_teacher` (`id_teacher`),
  CONSTRAINT `childsubjects_techers_ibfk_1` FOREIGN KEY (`id_teacher`) REFERENCES `teachers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `childsubjects_techers_ibfk_2` FOREIGN KEY (`id_childsubject`) REFERENCES `subject_child` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `groupsMaterial` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idGroup` int(11) NOT NULL,
  `name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lastUpdate` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idGroup` (`idGroup`),
  CONSTRAINT `groupIds` FOREIGN KEY (`idGroup`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_group` int(11) NOT NULL,
  `title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `start` time NOT NULL,
  `end` time NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_group` (`id_group`),
  CONSTRAINT `groupId` FOREIGN KEY (`id_group`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_control` varchar(30) NOT NULL,
  `noControlSEP` varchar(30) DEFAULT NULL,
  `nombre` varchar(250) NOT NULL,
  `genero` varchar(25) NOT NULL,
  `nacimiento` varchar(11) NOT NULL,
  `estado_civil` varchar(30) NOT NULL,
  `nacionalidad` varchar(50) NOT NULL,
  `curp` text NOT NULL,
  `telefono` varchar(13) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_group` int(11) DEFAULT NULL,
  `academical_status` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_control` (`no_control`),
  UNIQUE KEY `noControlSEP` (`noControlSEP`),
  KEY `id_group` (`id_group`),
  KEY `academical_status` (`academical_status`),
  CONSTRAINT `academicalStatus` FOREIGN KEY (`academical_status`) REFERENCES `students_status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `students_ibfk_1` FOREIGN KEY (`id_group`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `invoice_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_student` int(11) NOT NULL,
  `factuarapi_id` varchar(200) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `student_invoice_data` (`id_student`),
  CONSTRAINT `student_invoice_data` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `login_students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `user` varchar(100) NOT NULL,
  `password` varchar(150) NOT NULL,
  `hashed_password` text DEFAULT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_alumno` (`student_id`),
  CONSTRAINT `login_students_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `microsoft_students` (
  `id` varchar(300) NOT NULL,
  `student_id` int(11) NOT NULL,
  `displayName` varchar(200) NOT NULL,
  `mail` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`),
  CONSTRAINT `microsoft_students_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `payments_dates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_student` int(11) NOT NULL,
  `payment_day` int(11) NOT NULL,
  `concept` varchar(200) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_student` (`id_student`),
  CONSTRAINT `student_payments_date` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `practical_hours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `googleCalendarId` varchar(300) DEFAULT NULL,
  `status_id` int(11) DEFAULT NULL,
  `id_student` int(15) NOT NULL,
  `date` date NOT NULL,
  `start` time NOT NULL,
  `end` time NOT NULL,
  `hours` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish_ci DEFAULT NULL,
  `isConfirmed` tinyint(1) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_repeat_date` (`id_student`,`date`),
  KEY `status_id` (`status_id`),
  CONSTRAINT `srudent_hours` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `status_id` FOREIGN KEY (`status_id`) REFERENCES `practical_hours_status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `student_acceptance_documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `issue_date` date NOT NULL,
  `career_id` int(11) NOT NULL,
  `requested_schedules` text NOT NULL,
  `signature_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_student_active_document` (`student_id`,`is_active`),
  KEY `fk_student_acceptance_career` (`career_id`),
  CONSTRAINT `fk_student_acceptance_career` FOREIGN KEY (`career_id`) REFERENCES `carreers` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_student_acceptance_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_grades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_student` int(11) NOT NULL,
  `id_subject` int(11) NOT NULL,
  `continuos_grade` decimal(5,2) NOT NULL,
  `exam_grade` decimal(5,2) NOT NULL,
  `final_grade` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `makeOver` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_student_subject` (`id_student`,`id_subject`),
  KEY `id_student` (`id_student`),
  KEY `id_subject` (`id_subject`),
  KEY `makeover` (`makeOver`),
  CONSTRAINT `student_grades_ibfk_1` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_grades_ibfk_2` FOREIGN KEY (`id_subject`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `assigned_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`,`group_id`),
  KEY `group_id` (`group_id`),
  CONSTRAINT `student_groups_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_groups_ibfk_2` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `students_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_student` int(11) NOT NULL,
  `payment_date` date NOT NULL DEFAULT current_timestamp(),
  `payment_method` int(11) NOT NULL,
  `invoice` tinyint(1) NOT NULL DEFAULT 0,
  `invoice_id` varchar(100) DEFAULT NULL,
  `concept` varchar(100) NOT NULL,
  `concept_subject` varchar(200) DEFAULT NULL,
  `concept_subject_child` varchar(200) DEFAULT NULL,
  `concept_carreer` varchar(200) DEFAULT NULL,
  `concept_month` varchar(200) DEFAULT NULL,
  `cost` decimal(10,2) NOT NULL,
  `extra` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `comments` text NOT NULL,
  `status` varchar(200) DEFAULT NULL,
  `registred_by` varchar(100) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `student_payment` (`id_student`),
  CONSTRAINT `student_payment` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `students_payments_amounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_student` int(11) NOT NULL,
  `monthly_amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_student` (`id_student`),
  CONSTRAINT `students_payments_amounts_ibfk_1` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `tyc` (
  `id` int(11) NOT NULL,
  `studentID` int(11) NOT NULL,
  `accepted` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `studentID` (`studentID`),
  CONSTRAINT `tyc_ibfk_1` FOREIGN KEY (`studentID`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `makeOverGrades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `studentId` int(11) NOT NULL,
  `subjectId` int(11) NOT NULL,
  `subjectChildId` int(11) DEFAULT NULL,
  `continuosGrade` decimal(5,2) NOT NULL,
  `examGrade` decimal(5,2) NOT NULL,
  `finalGrade` decimal(5,2) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `lastModify` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `studentId` (`studentId`),
  KEY `id_subject` (`subjectId`),
  KEY `subjectId` (`subjectId`),
  KEY `subjectChildId` (`subjectChildId`),
  CONSTRAINT `studentsId` FOREIGN KEY (`studentId`) REFERENCES `student_grades` (`id_student`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `subjectChildId` FOREIGN KEY (`subjectChildId`) REFERENCES `subject_child` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `subjectsId` FOREIGN KEY (`subjectId`) REFERENCES `student_grades` (`id_subject`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `student_practice_qr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `practical_hour_id` int(11) NOT NULL,
  `qr_payload` varchar(255) NOT NULL,
  `qr_image_url` varchar(500) NOT NULL,
  `qr_storage_provider` varchar(50) NOT NULL DEFAULT 'cloudflare',
  `qr_storage_key` varchar(255) DEFAULT NULL,
  `qr_hash` char(64) NOT NULL,
  `generated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_qr_student` (`student_id`),
  KEY `idx_practical_hour` (`practical_hour_id`),
  KEY `idx_student_active` (`student_id`,`active`),
  CONSTRAINT `fk_qr_practical_hour` FOREIGN KEY (`practical_hour_id`) REFERENCES `practical_hours` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_qr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_grades_child` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_student` int(11) NOT NULL,
  `id_subject` int(11) NOT NULL,
  `id_subject_child` int(11) NOT NULL,
  `continuos_grade` decimal(5,2) NOT NULL,
  `exam_grade` decimal(5,2) NOT NULL,
  `final_grade` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `makeOverId` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `studend_childsubject` (`id_student`,`id_subject`,`id_subject_child`),
  KEY `id_student` (`id_student`),
  KEY `id_subject` (`id_subject`),
  KEY `id_subject_child` (`id_subject_child`),
  KEY `makeOverId` (`makeOverId`),
  CONSTRAINT `makeOverChild` FOREIGN KEY (`makeOverId`) REFERENCES `makeOverGrades` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_grades_child_ibfk_1` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_grades_child_ibfk_2` FOREIGN KEY (`id_subject_child`) REFERENCES `subject_child` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================================
-- 2. CATÁLOGOS (valores de producción)
-- =============================================================

-- La versión anterior de este script usaba otros nombres para estos ids. Solo se
-- corrigen esos valores exactos; el código guarda 1 al registrar una asistencia.
UPDATE `students_status` SET `status` = 'Inactivo' WHERE `id` = 3 AND `status` = 'Baja definitiva';
UPDATE `practical_hours_status` SET `status` = 'ASISTENCIA' WHERE `id` = 1 AND `status` = 'Pendiente';
UPDATE `practical_hours_status` SET `status` = 'AUSENCIA' WHERE `id` = 2 AND `status` = 'Confirmada';
UPDATE `practical_hours_status` SET `status` = 'AUSENCIA NOTIFICADA' WHERE `id` = 3 AND `status` = 'Rechazada';

INSERT IGNORE INTO `students_status` (`id`, `status`) VALUES
  (1, 'Activo'), (2, 'Baja Temporal'), (3, 'Inactivo'), (4, 'Egresado');

INSERT IGNORE INTO `practical_hours_status` (`id`, `status`) VALUES
  (1, 'ASISTENCIA'), (2, 'AUSENCIA'), (3, 'AUSENCIA NOTIFICADA'), (4, 'OTRO');

INSERT IGNORE INTO `roles` (`slug`, `name`, `is_admin`) VALUES
  ('admin', 'Administrador', 1), ('user', 'Usuario', 0);

INSERT IGNORE INTO `permissions` (`slug`, `name`) VALUES
  ('view', 'user'), ('edit', 'editor'), ('total_access', 'acceso total');

-- Solo si no hay ninguna asignación, para respetar la configuración existente.
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.`id`, p.`id`
FROM `roles` r
JOIN `permissions` p
  ON (r.`slug` = 'admin' AND p.`slug` IN ('edit', 'total_access'))
  OR (r.`slug` = 'user' AND p.`slug` = 'view')
WHERE (SELECT COUNT(*) FROM `role_permissions`) = 0;

-- Con user_roles vacía, auth.php dejaría sin acceso a los administradores locales.
INSERT INTO `user_roles` (`user_id`, `provider`, `role_id`, `is_admin`)
SELECT CAST(l.`id` AS CHAR), 'local', r.`id`, 1
FROM `login_users` l
JOIN `roles` r ON r.`slug` = 'admin'
WHERE UPPER(TRIM(l.`type`)) = 'ADMIN' AND l.`estado` = 1
  AND (SELECT COUNT(*) FROM `user_roles`) = 0;

-- =============================================================
-- 3. ACTUALIZACIÓN DE BASES ANTERIORES (solo agrega o amplía)
-- =============================================================

-- Alumnos
ALTER TABLE `students`
  ADD COLUMN IF NOT EXISTS `noControlSEP` varchar(30) DEFAULT NULL AFTER `no_control`,
  ADD COLUMN IF NOT EXISTS `academical_status` int(11) DEFAULT 1,
  MODIFY COLUMN `telefono` varchar(13) NOT NULL;
ALTER TABLE `students` ADD UNIQUE KEY IF NOT EXISTS `noControlSEP` (`noControlSEP`);

SET @sql = IF(NOT EXISTS (SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'students' AND COLUMN_NAME = 'academical_status' AND REFERENCED_TABLE_NAME IS NOT NULL),
  'ALTER TABLE `students` ADD CONSTRAINT `academicalStatus` FOREIGN KEY (`academical_status`) REFERENCES `students_status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Primera vez que se usa student_groups: se copia el grupo guardado en students.
INSERT INTO `student_groups` (`student_id`, `group_id`, `is_primary`)
SELECT s.`id`, s.`id_group`, 1
FROM `students` s
WHERE s.`id_group` IS NOT NULL
  AND (SELECT COUNT(*) FROM `student_groups`) = 0;

-- Pagos
ALTER TABLE `students_payments`
  ADD COLUMN IF NOT EXISTS `concept_subject` varchar(200) DEFAULT NULL AFTER `concept`,
  ADD COLUMN IF NOT EXISTS `concept_subject_child` varchar(200) DEFAULT NULL AFTER `concept_subject`,
  ADD COLUMN IF NOT EXISTS `concept_carreer` varchar(200) DEFAULT NULL AFTER `concept_subject_child`,
  ADD COLUMN IF NOT EXISTS `concept_month` varchar(200) DEFAULT NULL AFTER `concept_carreer`,
  ADD COLUMN IF NOT EXISTS `comments` text NOT NULL DEFAULT '',
  ADD COLUMN IF NOT EXISTS `status` varchar(200) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `password` varchar(200) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `isDeleted` tinyint(1) DEFAULT 0;

-- total era decimal(6,2) y recortaba a 9999.99 los pagos mayores.
ALTER TABLE `students_payments`
  MODIFY COLUMN `cost` decimal(10,2) NOT NULL,
  MODIFY COLUMN `extra` decimal(10,2) DEFAULT NULL,
  MODIFY COLUMN `total` decimal(10,2) NOT NULL;

-- El código puede guardar un pago sin registred_by.
SET @sql = IF(EXISTS (SELECT 1 FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'students_payments'
    AND COLUMN_NAME = 'registred_by' AND (IS_NULLABLE = 'NO' OR DATA_TYPE = 'int')),
  'ALTER TABLE `students_payments` MODIFY COLUMN `registred_by` varchar(100) DEFAULT NULL',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Horas prácticas. Las bases antiguas usan student_id: se conserva (otros
-- proyectos pueden escribir en ella) y se copia a id_student, la que usa el código.
ALTER TABLE `practical_hours`
  ADD COLUMN IF NOT EXISTS `googleCalendarId` varchar(300) DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `status_id` int(11) DEFAULT NULL AFTER `googleCalendarId`,
  ADD COLUMN IF NOT EXISTS `id_student` int(11) DEFAULT NULL AFTER `status_id`,
  ADD COLUMN IF NOT EXISTS `isConfirmed` tinyint(1) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `comments` text DEFAULT NULL;

SET @sql = IF(EXISTS (SELECT 1 FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'practical_hours' AND COLUMN_NAME = 'student_id'),
  'ALTER TABLE `practical_hours` MODIFY COLUMN `student_id` int(11) DEFAULT NULL',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(EXISTS (SELECT 1 FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'practical_hours' AND COLUMN_NAME = 'student_id'),
  'UPDATE `practical_hours` SET `id_student` = `student_id` WHERE `id_student` IS NULL',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(NOT EXISTS (SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'practical_hours' AND COLUMN_NAME = 'id_student' AND REFERENCED_TABLE_NAME IS NOT NULL),
  'ALTER TABLE `practical_hours` ADD CONSTRAINT `srudent_hours` FOREIGN KEY (`id_student`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(NOT EXISTS (SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'practical_hours' AND COLUMN_NAME = 'status_id' AND REFERENCED_TABLE_NAME IS NOT NULL),
  'ALTER TABLE `practical_hours` ADD CONSTRAINT `status_id` FOREIGN KEY (`status_id`) REFERENCES `practical_hours_status` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Admisiones
ALTER TABLE `registrationApplications` MODIFY COLUMN `age` int(10) DEFAULT NULL;

-- Calificaciones (student_grades y makeOverGrades se referencian entre sí)
ALTER TABLE `student_grades` ADD COLUMN IF NOT EXISTS `makeOver` int(11) DEFAULT NULL;
ALTER TABLE `student_grades_child` ADD COLUMN IF NOT EXISTS `makeOverId` int(11) DEFAULT NULL;

SET @sql = IF(NOT EXISTS (SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'student_grades' AND COLUMN_NAME = 'makeOver' AND REFERENCED_TABLE_NAME IS NOT NULL),
  'ALTER TABLE `student_grades` ADD CONSTRAINT `makeover` FOREIGN KEY (`makeOver`) REFERENCES `makeOverGrades` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(NOT EXISTS (SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'student_grades_child' AND COLUMN_NAME = 'makeOverId' AND REFERENCED_TABLE_NAME IS NOT NULL),
  'ALTER TABLE `student_grades_child` ADD CONSTRAINT `makeOverChild` FOREIGN KEY (`makeOverId`) REFERENCES `makeOverGrades` (`id`) ON DELETE CASCADE ON UPDATE CASCADE',
  'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
