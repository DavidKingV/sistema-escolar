USE control_escolar;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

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

CREATE TABLE IF NOT EXISTS `user_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(150) NOT NULL,
  `provider` enum('local','microsoft') NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT IGNORE INTO `roles` (`id`, `slug`, `name`, `is_admin`) VALUES
  (1, 'admin',    'Administrador', 1),
  (2, 'control',  'Control Escolar', 0),
  (3, 'teacher',  'Docente', 0),
  (4, 'student',  'Alumno', 0);

INSERT IGNORE INTO `permissions` (`slug`, `name`) VALUES
  ('ver_alumnos',      'Ver alumnos'),
  ('editar_alumnos',   'Editar alumnos'),
  ('ver_calificaciones',   'Ver calificaciones'),
  ('editar_calificaciones','Editar calificaciones'),
  ('ver_pagos',        'Ver pagos'),
  ('editar_pagos',     'Editar pagos'),
  ('ver_grupos',       'Ver grupos'),
  ('editar_grupos',    'Editar grupos'),
  ('ver_horarios',     'Ver horarios'),
  ('editar_horarios',  'Editar horarios');

-- Conservar los administradores locales activos que aún no tienen rol.
INSERT INTO user_roles (user_id, provider, role_id, is_admin)
SELECT CAST(l.id AS CHAR), 'local', r.id, 1
FROM login_users AS l
JOIN roles AS r ON r.slug = 'admin' AND r.is_admin = 1
WHERE UPPER(TRIM(l.type)) = 'ADMIN' AND l.estado = 1
  AND NOT EXISTS (
    SELECT 1 FROM user_roles AS u
    WHERE u.provider = 'local' AND u.user_id = CAST(l.id AS CHAR)
  );

SELECT u.user_id, u.provider, r.slug, r.is_admin
FROM user_roles AS u JOIN roles AS r ON r.id = u.role_id
WHERE u.provider = 'local' AND r.is_admin = 1;