-- Tabla para asignar un Profesor Asesor único por curso y gestión (EduNote P)
USE `edunote_p`;

CREATE TABLE IF NOT EXISTS `curso_asesores` (
  `id_asesor` INT AUTO_INCREMENT PRIMARY KEY,
  `id_gestion` INT NOT NULL,
  `id_curso` INT NOT NULL,
  `id_personal` INT NOT NULL,
  `observacion` VARCHAR(255) DEFAULT NULL,
  `id_usuario_asignador` INT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_ca_gestion_curso` (`id_gestion`, `id_curso`),
  UNIQUE KEY `uk_ca_gestion_personal` (`id_gestion`, `id_personal`),
  KEY `idx_ca_curso` (`id_curso`),
  KEY `idx_ca_personal` (`id_personal`),
  CONSTRAINT `fk_ca_gestion` FOREIGN KEY (`id_gestion`) REFERENCES `gestiones`(`id_gestion`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_ca_curso` FOREIGN KEY (`id_curso`) REFERENCES `cursos`(`id_curso`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_ca_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal`(`id_personal`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_ca_usuario` FOREIGN KEY (`id_usuario_asignador`) REFERENCES `usuarios`(`id_usuario`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
