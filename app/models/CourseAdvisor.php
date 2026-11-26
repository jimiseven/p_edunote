<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class CourseAdvisor
{
    public static function activeGestion(): ?array
    {
        $stmt = Database::connection()->query(
            "SELECT id_gestion, anio, nombre, estado
             FROM gestiones
             WHERE estado = 'activa'
             ORDER BY anio DESC
             LIMIT 1"
        );
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function allGestiones(): array
    {
        $stmt = Database::connection()->query(
            "SELECT id_gestion, anio, nombre, estado
             FROM gestiones
             ORDER BY anio DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function allForGestion(int $idGestion, array $filters = []): array
    {
        $sql = "SELECT c.id_curso, c.nivel, c.grado, c.paralelo, c.turno,
                       ca.id_asesor, ca.id_personal, ca.observacion, ca.created_at AS fecha_asignacion,
                       p.nombres AS asesor_nombres, p.apellidos AS asesor_apellidos,
                       p.ci AS asesor_ci, p.especialidad AS asesor_especialidad, p.celular AS asesor_celular,
                       (SELECT COUNT(*)
                        FROM matriculas m
                        WHERE m.id_curso = c.id_curso
                          AND m.id_gestion = :g_mat
                          AND m.estado = 'activo'
                          AND m.deleted_at IS NULL) AS total_estudiantes,
                       CASE WHEN ca.id_personal IS NOT NULL THEN (
                           SELECT COUNT(*)
                           FROM docente_asignaciones da
                           INNER JOIN curso_materia cm ON cm.id_curso_materia = da.id_curso_materia
                           WHERE da.id_personal = ca.id_personal
                             AND da.id_gestion = :g_da
                             AND da.estado = 'activo'
                             AND cm.id_curso = c.id_curso
                             AND cm.estado = 1
                       ) ELSE 0 END AS materias_en_curso
                FROM cursos c
                LEFT JOIN curso_asesores ca ON ca.id_curso = c.id_curso AND ca.id_gestion = :g_ca
                LEFT JOIN personal p ON p.id_personal = ca.id_personal AND p.deleted_at IS NULL
                WHERE c.estado = 1";

        $params = [
            'g_mat' => $idGestion,
            'g_da' => $idGestion,
            'g_ca' => $idGestion,
        ];

        if (!empty($filters['nivel']) && in_array($filters['nivel'], ['Inicial', 'Primaria', 'Secundaria'], true)) {
            $sql .= " AND c.nivel = :nivel";
            $params['nivel'] = $filters['nivel'];
        }

        if (!empty($filters['estado_asesor'])) {
            if ($filters['estado_asesor'] === 'asignado') {
                $sql .= " AND ca.id_asesor IS NOT NULL";
            } elseif ($filters['estado_asesor'] === 'pendiente') {
                $sql .= " AND ca.id_asesor IS NULL";
            }
        }

        if (!empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $sql .= " AND (
                c.nivel LIKE :s1
                OR CONCAT(c.grado, '° ', c.paralelo) LIKE :s2
                OR p.nombres LIKE :s3
                OR p.apellidos LIKE :s4
                OR CONCAT_WS(' ', p.nombres, p.apellidos) LIKE :s5
                OR p.ci LIKE :s6
            )";
            $params['s1'] = $s;
            $params['s2'] = $s;
            $params['s3'] = $s;
            $params['s4'] = $s;
            $params['s5'] = $s;
            $params['s6'] = $s;
        }

        $sql .= " ORDER BY FIELD(c.nivel, 'Inicial', 'Primaria', 'Secundaria'), c.grado, c.paralelo";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function summaryStats(int $idGestion): array
    {
        $conn = Database::connection();

        $totalCursos = (int) $conn->query("SELECT COUNT(*) FROM cursos WHERE estado = 1")->fetchColumn();

        $stmtAsig = $conn->prepare(
            "SELECT COUNT(*)
             FROM curso_asesores ca
             INNER JOIN cursos c ON c.id_curso = ca.id_curso
             WHERE ca.id_gestion = ? AND c.estado = 1"
        );
        $stmtAsig->execute([$idGestion]);
        $conAsesor = (int) $stmtAsig->fetchColumn();

        return [
            'total_cursos' => $totalCursos,
            'con_asesor' => $conAsesor,
            'sin_asesor' => max(0, $totalCursos - $conAsesor),
        ];
    }

    public static function teachersWithStatus(int $idGestion): array
    {
        $sql = "SELECT DISTINCT p.id_personal, p.nombres, p.apellidos, p.ci, p.especialidad,
                       ca.id_curso AS asesor_id_curso,
                       c.nivel AS asesor_nivel, c.grado AS asesor_grado, c.paralelo AS asesor_paralelo
                FROM personal p
                INNER JOIN usuarios u ON u.id_personal = p.id_personal
                INNER JOIN roles r ON r.id_rol = u.id_rol
                LEFT JOIN curso_asesores ca ON ca.id_personal = p.id_personal AND ca.id_gestion = :id_gestion
                LEFT JOIN cursos c ON c.id_curso = ca.id_curso
                WHERE r.nombre = 'Docente'
                  AND p.estado = 1
                  AND p.deleted_at IS NULL
                  AND u.estado = 'activo'
                  AND u.deleted_at IS NULL
                ORDER BY p.apellidos ASC, p.nombres ASC";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id_gestion' => $idGestion]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function assign(int $idGestion, int $idCurso, int $idPersonal, ?string $observacion, int $userId): void
    {
        $conn = Database::connection();

        $stmtCurso = $conn->prepare("SELECT id_curso, nivel, grado, paralelo FROM cursos WHERE id_curso = ? AND estado = 1 LIMIT 1");
        $stmtCurso->execute([$idCurso]);
        if (!$stmtCurso->fetch(PDO::FETCH_ASSOC)) {
            throw new \RuntimeException('El curso seleccionado no existe o está inactivo.');
        }

        $stmtDoc = $conn->prepare(
            "SELECT p.id_personal
             FROM personal p
             INNER JOIN usuarios u ON u.id_personal = p.id_personal
             INNER JOIN roles r ON r.id_rol = u.id_rol
             WHERE p.id_personal = ?
               AND r.nombre = 'Docente'
               AND p.estado = 1
               AND p.deleted_at IS NULL
               AND u.estado = 'activo'
               AND u.deleted_at IS NULL
             LIMIT 1"
        );
        $stmtDoc->execute([$idPersonal]);
        if (!$stmtDoc->fetchColumn()) {
            throw new \RuntimeException('El docente seleccionado no es válido o no tiene cuenta activa.');
        }

        $stmtDup = $conn->prepare(
            "SELECT c.nivel, c.grado, c.paralelo, ca.id_curso
             FROM curso_asesores ca
             INNER JOIN cursos c ON c.id_curso = ca.id_curso
             WHERE ca.id_gestion = ? AND ca.id_personal = ? AND ca.id_curso <> ?
             LIMIT 1"
        );
        $stmtDup->execute([$idGestion, $idPersonal, $idCurso]);
        $existingOther = $stmtDup->fetch(PDO::FETCH_ASSOC);
        if ($existingOther) {
            $cursoOtro = $existingOther['nivel'] . ' ' . $existingOther['grado'] . '° ' . $existingOther['paralelo'];
            throw new \RuntimeException('Este docente ya es asesor de "' . $cursoOtro . '". Un asesor no puede estar asignado a más de un curso.');
        }

        $obsClean = mb_substr(trim((string) $observacion), 0, 255) ?: null;

        $sql = "INSERT INTO curso_asesores (id_gestion, id_curso, id_personal, observacion, id_usuario_asignador)
                VALUES (:id_gestion, :id_curso, :id_personal, :observacion, :id_usuario_asignador)
                ON DUPLICATE KEY UPDATE
                  id_personal = VALUES(id_personal),
                  observacion = VALUES(observacion),
                  id_usuario_asignador = VALUES(id_usuario_asignador),
                  updated_at = NOW()";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'id_gestion' => $idGestion,
            'id_curso' => $idCurso,
            'id_personal' => $idPersonal,
            'observacion' => $obsClean,
            'id_usuario_asignador' => $userId > 0 ? $userId : null,
        ]);
    }

    public static function unassign(int $idGestion, int $idCurso): void
    {
        $stmt = Database::connection()->prepare(
            "DELETE FROM curso_asesores WHERE id_gestion = ? AND id_curso = ?"
        );
        $stmt->execute([$idGestion, $idCurso]);
    }

    public static function findByUser(int $userId, int $idGestion): ?array
    {
        if ($userId <= 0 || $idGestion <= 0) {
            return null;
        }

        $sql = "SELECT ca.id_asesor, ca.id_gestion, ca.id_curso, ca.id_personal, ca.observacion,
                       c.nivel, c.grado, c.paralelo, c.turno,
                       g.anio, g.nombre AS gestion_nombre,
                       (SELECT COUNT(*)
                        FROM matriculas m
                        WHERE m.id_curso = c.id_curso
                          AND m.id_gestion = ca.id_gestion
                          AND m.estado = 'activo'
                          AND m.deleted_at IS NULL) AS total_estudiantes
                FROM usuarios u
                INNER JOIN personal p ON p.id_personal = u.id_personal
                INNER JOIN curso_asesores ca ON ca.id_personal = p.id_personal
                INNER JOIN cursos c ON c.id_curso = ca.id_curso
                INNER JOIN gestiones g ON g.id_gestion = ca.id_gestion
                WHERE u.id_usuario = :user_id
                  AND ca.id_gestion = :id_gestion
                  AND u.estado = 'activo'
                  AND u.deleted_at IS NULL
                  AND p.estado = 1
                  AND p.deleted_at IS NULL
                  AND c.estado = 1
                LIMIT 1";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'id_gestion' => $idGestion,
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function findActiveAdvisoryForUser(int $userId): ?array
    {
        $activeGestion = self::activeGestion();
        if (!$activeGestion) {
            return null;
        }
        return self::findByUser($userId, (int) $activeGestion['id_gestion']);
    }
}
