-- Tablas para el modulo de Finanzas y Cobros por Actividad (EduNote P)
USE `edunote_p`;

CREATE TABLE IF NOT EXISTS `finanzas_actividades` (
  `id_actividad` INT AUTO_INCREMENT PRIMARY KEY,
  `id_gestion` INT NOT NULL,
  `alcance` ENUM('todos','curso','varios') NOT NULL DEFAULT 'todos',
  `id_curso` INT DEFAULT NULL COMMENT 'Referencia cuando alcance = curso; NULL en varios o todos',
  `titulo` VARCHAR(150) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `monto_unitario` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `fecha_actividad` DATE DEFAULT NULL,
  `fecha_limite` DATE DEFAULT NULL,
  `estado` ENUM('activa','cerrada','anulada') NOT NULL DEFAULT 'activa',
  `id_usuario_creador` INT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_fin_act_gestion` (`id_gestion`),
  KEY `idx_fin_act_curso` (`id_curso`),
  CONSTRAINT `fk_fin_act_gestion` FOREIGN KEY (`id_gestion`) REFERENCES `gestiones`(`id_gestion`) ON UPDATE CASCADE,
  CONSTRAINT `fk_fin_act_curso` FOREIGN KEY (`id_curso`) REFERENCES `cursos`(`id_curso`) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT `fk_fin_act_usuario` FOREIGN KEY (`id_usuario_creador`) REFERENCES `usuarios`(`id_usuario`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `finanzas_actividad_cursos` (
  `id_actividad` INT NOT NULL,
  `id_curso` INT NOT NULL,
  PRIMARY KEY (`id_actividad`, `id_curso`),
  KEY `idx_fin_ac_curso` (`id_curso`),
  CONSTRAINT `fk_fin_ac_act` FOREIGN KEY (`id_actividad`) REFERENCES `finanzas_actividades`(`id_actividad`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_fin_ac_curso` FOREIGN KEY (`id_curso`) REFERENCES `cursos`(`id_curso`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `finanzas_cobros` (
  `id_cobro` INT AUTO_INCREMENT PRIMARY KEY,
  `id_actividad` INT NOT NULL,
  `id_matricula` INT NOT NULL,
  `monto_pagado` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `estado` ENUM('pendiente','parcial','pagado','exento') NOT NULL DEFAULT 'pendiente',
  `metodo_pago` ENUM('efectivo','transferencia','qr','otro') NOT NULL DEFAULT 'efectivo',
  `numero_recibo` VARCHAR(40) DEFAULT NULL,
  `observacion` VARCHAR(255) DEFAULT NULL,
  `fecha_pago` DATETIME DEFAULT NULL,
  `id_usuario_registro` INT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_fin_cobro_act_mat` (`id_actividad`, `id_matricula`),
  KEY `idx_fin_cobro_matricula` (`id_matricula`),
  CONSTRAINT `fk_fin_cobro_act` FOREIGN KEY (`id_actividad`) REFERENCES `finanzas_actividades`(`id_actividad`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_fin_cobro_mat` FOREIGN KEY (`id_matricula`) REFERENCES `matriculas`(`id_matricula`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_fin_cobro_user` FOREIGN KEY (`id_usuario_registro`) REFERENCES `usuarios`(`id_usuario`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `finanzas_informes` (
  `id_informe` INT AUTO_INCREMENT PRIMARY KEY,
  `id_actividad` INT NOT NULL,
  `id_curso` INT NOT NULL,
  `id_usuario_docente` INT NOT NULL,
  `total_estudiantes` INT NOT NULL DEFAULT 0,
  `estudiantes_pagados` INT NOT NULL DEFAULT 0,
  `total_recaudado` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `detalle_docente` TEXT DEFAULT NULL,
  `estado_revision` ENUM('enviado','aprobado','observado') NOT NULL DEFAULT 'enviado',
  `observacion_admin` TEXT DEFAULT NULL,
  `id_usuario_revisor` INT DEFAULT NULL,
  `fecha_envio` DATETIME DEFAULT NULL,
  `fecha_revision` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_fin_inf_act_curso` (`id_actividad`, `id_curso`),
  KEY `idx_fin_inf_curso` (`id_curso`),
  CONSTRAINT `fk_fin_inf_act` FOREIGN KEY (`id_actividad`) REFERENCES `finanzas_actividades`(`id_actividad`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_fin_inf_curso` FOREIGN KEY (`id_curso`) REFERENCES `cursos`(`id_curso`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_fin_inf_docente` FOREIGN KEY (`id_usuario_docente`) REFERENCES `usuarios`(`id_usuario`) ON UPDATE CASCADE,
  CONSTRAINT `fk_fin_inf_revisor` FOREIGN KEY (`id_usuario_revisor`) REFERENCES `usuarios`(`id_usuario`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
