<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Finance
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

    public static function allActiveCourses(): array
    {
        $stmt = Database::connection()->query(
            "SELECT id_curso, nivel, grado, paralelo, turno
             FROM cursos
             WHERE estado = 1
             ORDER BY FIELD(nivel, 'Inicial', 'Primaria', 'Secundaria'), grado, paralelo"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findCourse(int $idCurso): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT id_curso, nivel, grado, paralelo, turno
             FROM cursos
             WHERE id_curso = ? AND estado = 1
             LIMIT 1"
        );
        $stmt->execute([$idCurso]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function teacherCourses(int $userId, int $idGestion): array
    {
        $sql = "SELECT DISTINCT c.id_curso, c.nivel, c.grado, c.paralelo, c.turno,
                       (SELECT COUNT(*)
                        FROM matriculas mat
                        WHERE mat.id_curso = c.id_curso
                          AND mat.id_gestion = :g1
                          AND mat.estado = 'activo'
                          AND mat.deleted_at IS NULL) AS total_estudiantes
                FROM usuarios u
                INNER JOIN personal p ON p.id_personal = u.id_personal
                INNER JOIN docente_asignaciones da ON da.id_personal = p.id_personal
                INNER JOIN curso_materia cm ON cm.id_curso_materia = da.id_curso_materia
                INNER JOIN cursos c ON c.id_curso = cm.id_curso
                WHERE u.id_usuario = :user_id
                  AND da.id_gestion = :g2
                  AND da.estado = 'activo'
                  AND cm.estado = 1
                  AND c.estado = 1
                ORDER BY FIELD(c.nivel, 'Inicial', 'Primaria', 'Secundaria'), c.grado, c.paralelo";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'g1' => $idGestion,
            'g2' => $idGestion,
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function teacherOwnsCourse(int $userId, int $idCurso, int $idGestion): bool
    {
        $sql = "SELECT COUNT(*)
                FROM usuarios u
                INNER JOIN personal p ON p.id_personal = u.id_personal
                INNER JOIN docente_asignaciones da ON da.id_personal = p.id_personal
                INNER JOIN curso_materia cm ON cm.id_curso_materia = da.id_curso_materia
                WHERE u.id_usuario = ?
                  AND cm.id_curso = ?
                  AND da.id_gestion = ?
                  AND da.estado = 'activo'
                  AND cm.estado = 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$userId, $idCurso, $idGestion]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function activityCourseMap(array $activityIds): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $activityIds), static fn($v) => $v > 0)));
        if (empty($ids)) {
            return [];
        }

        $ph = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT fac.id_actividad, c.id_curso, c.nivel, c.grado, c.paralelo, c.turno
                FROM finanzas_actividad_cursos fac
                INNER JOIN cursos c ON c.id_curso = fac.id_curso
                WHERE fac.id_actividad IN ($ph) AND c.estado = 1
                ORDER BY FIELD(c.nivel, 'Inicial', 'Primaria', 'Secundaria'), c.grado, c.paralelo";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($ids);

        $map = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $aid = (int) $row['id_actividad'];
            unset($row['id_actividad']);
            $row['id_curso'] = (int) $row['id_curso'];
            $map[$aid][] = $row;
        }
        return $map;
    }

    /**
     * Devuelve null si la actividad aplica a todos los cursos, o int[] de cursos específicos.
     */
    public static function resolveScopeCourseIds(array $act, array $pivotCourses = []): ?array
    {
        $alcance = $act['alcance'] ?? ($act['id_curso'] !== null ? 'curso' : 'todos');
        if ($alcance === 'todos') {
            return null;
        }

        $ids = array_map(static fn($c) => (int) ($c['id_curso'] ?? $c), $pivotCourses);
        if (!empty($act['id_curso'])) {
            $ids[] = (int) $act['id_curso'];
        }
        return array_values(array_unique(array_filter($ids, static fn($v) => $v > 0)));
    }

    public static function activitiesForAdmin(array $filters = []): array
    {
        $sql = "SELECT a.*,
                       g.anio, g.nombre AS gestion_nombre,
                       c.nivel, c.grado, c.paralelo,
                       u.username AS creador_username,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS creador_nombre,
                       r.nombre AS creador_rol
                FROM finanzas_actividades a
                INNER JOIN gestiones g ON g.id_gestion = a.id_gestion
                LEFT JOIN cursos c ON c.id_curso = a.id_curso
                LEFT JOIN usuarios u ON u.id_usuario = a.id_usuario_creador
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                LEFT JOIN roles r ON r.id_rol = u.id_rol
                WHERE 1 = 1";

        $params = [];
        if (!empty($filters['id_gestion'])) {
            $sql .= " AND a.id_gestion = :id_gestion";
            $params['id_gestion'] = (int) $filters['id_gestion'];
        }
        if (!empty($filters['estado']) && in_array($filters['estado'], ['activa', 'cerrada', 'anulada'], true)) {
            $sql .= " AND a.estado = :estado";
            $params['estado'] = $filters['estado'];
        }
        if (!empty($filters['id_curso'])) {
            $cidFilter = (int) $filters['id_curso'];
            $sql .= " AND (
                          a.alcance = 'todos'
                          OR a.id_curso = :id_curso_1
                          OR EXISTS (
                              SELECT 1 FROM finanzas_actividad_cursos fac
                              WHERE fac.id_actividad = a.id_actividad AND fac.id_curso = :id_curso_2
                          )
                      )";
            $params['id_curso_1'] = $cidFilter;
            $params['id_curso_2'] = $cidFilter;
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (a.titulo LIKE :s1 OR a.descripcion LIKE :s2)";
            $params['s1'] = '%' . $filters['search'] . '%';
            $params['s2'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY a.id_actividad DESC";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $courseMap = self::activityCourseMap(array_column($activities, 'id_actividad'));

        foreach ($activities as &$act) {
            $aid = (int) $act['id_actividad'];
            $pivotCourses = $courseMap[$aid] ?? [];
            if (empty($pivotCourses) && $act['id_curso'] !== null) {
                $pivotCourses = [[
                    'id_curso' => (int) $act['id_curso'],
                    'nivel' => $act['nivel'] ?? '',
                    'grado' => $act['grado'] ?? '',
                    'paralelo' => $act['paralelo'] ?? '',
                ]];
            }
            $act['alcance'] = $act['alcance'] ?? ($act['id_curso'] !== null ? 'curso' : 'todos');
            $act['cursos'] = $pivotCourses;
            $scopeIds = self::resolveScopeCourseIds($act, $pivotCourses);
            $act['stats'] = self::activityStats($aid, (int) $act['id_gestion'], $scopeIds, (float) $act['monto_unitario']);
        }
        unset($act);

        return $activities;
    }

    public static function overviewStats(int $idGestion): array
    {
        $activities = self::activitiesForAdmin(['id_gestion' => $idGestion]);

        $totalActividades = count($activities);
        $activas = 0;
        $totalEsperado = 0.0;
        $totalRecaudado = 0.0;

        foreach ($activities as $act) {
            if ($act['estado'] === 'anulada') {
                continue;
            }
            if ($act['estado'] === 'activa') {
                $activas++;
            }
            $totalEsperado += $act['stats']['monto_esperado'];
            $totalRecaudado += $act['stats']['monto_recaudado'];
        }

        $stmtInf = Database::connection()->prepare(
            "SELECT COUNT(*)
             FROM finanzas_informes i
             INNER JOIN finanzas_actividades a ON a.id_actividad = i.id_actividad
             WHERE a.id_gestion = ? AND i.estado_revision = 'enviado'"
        );
        $stmtInf->execute([$idGestion]);
        $informesPendientes = (int) $stmtInf->fetchColumn();

        return [
            'total_actividades' => $totalActividades,
            'actividades_activas' => $activas,
            'total_esperado' => $totalEsperado,
            'total_recaudado' => $totalRecaudado,
            'saldo_pendiente' => max(0.0, $totalEsperado - $totalRecaudado),
            'informes_pendientes' => $informesPendientes,
        ];
    }

    public static function activityStats(int $idActividad, int $idGestion, int|array|null $courseScope, float $montoUnitario): array
    {
        $conn = Database::connection();

        $courseIds = null;
        if (is_int($courseScope)) {
            $courseIds = $courseScope > 0 ? [$courseScope] : [];
        } elseif (is_array($courseScope)) {
            $courseIds = array_values(array_unique(array_filter(array_map('intval', $courseScope), static fn($v) => $v > 0)));
        }

        if ($courseIds !== null && empty($courseIds)) {
            $totalEstudiantes = 0;
            $pagados = 0;
            $parciales = 0;
            $exentos = 0;
            $recaudado = 0.0;
            $pendientes = 0;
            $esperado = 0.0;
        } else {
            $courseFilterSql = '';
            $courseParams = [];
            if ($courseIds !== null) {
                $ph = implode(',', array_fill(0, count($courseIds), '?'));
                $courseFilterSql = " AND m.id_curso IN ($ph)";
                $courseParams = $courseIds;
            }

            $sqlMat = "SELECT COUNT(*)
                       FROM matriculas m
                       INNER JOIN cursos c ON c.id_curso = m.id_curso
                       WHERE m.id_gestion = ?
                         AND m.estado = 'activo'
                         AND m.deleted_at IS NULL
                         AND c.estado = 1" . $courseFilterSql;
            $stmtMat = $conn->prepare($sqlMat);
            $stmtMat->execute(array_merge([$idGestion], $courseParams));
            $totalEstudiantes = (int) $stmtMat->fetchColumn();

            $sqlCob = "SELECT
                           COALESCE(SUM(fc.monto_pagado), 0) AS recaudado,
                           SUM(CASE WHEN fc.estado = 'pagado' THEN 1 ELSE 0 END) AS pagados,
                           SUM(CASE WHEN fc.estado = 'parcial' THEN 1 ELSE 0 END) AS parciales,
                           SUM(CASE WHEN fc.estado = 'exento' THEN 1 ELSE 0 END) AS exentos
                       FROM finanzas_cobros fc
                       INNER JOIN matriculas m ON m.id_matricula = fc.id_matricula
                       WHERE fc.id_actividad = ?
                         AND m.id_gestion = ?
                         AND m.estado = 'activo'
                         AND m.deleted_at IS NULL" . $courseFilterSql;
            $stmtCob = $conn->prepare($sqlCob);
            $stmtCob->execute(array_merge([$idActividad, $idGestion], $courseParams));
            $cob = $stmtCob->fetch(PDO::FETCH_ASSOC) ?: [];

            $pagados = (int) ($cob['pagados'] ?? 0);
            $parciales = (int) ($cob['parciales'] ?? 0);
            $exentos = (int) ($cob['exentos'] ?? 0);
            $recaudado = (float) ($cob['recaudado'] ?? 0);
            $pendientes = max(0, $totalEstudiantes - $pagados - $parciales - $exentos);
            $sujetosAPago = max(0, $totalEstudiantes - $exentos);
            $esperado = $sujetosAPago * $montoUnitario;
        }

        $stmtInf = $conn->prepare(
            "SELECT
                 COUNT(*) AS total_informes,
                 SUM(CASE WHEN estado_revision = 'enviado' THEN 1 ELSE 0 END) AS enviados,
                 SUM(CASE WHEN estado_revision = 'aprobado' THEN 1 ELSE 0 END) AS aprobados,
                 SUM(CASE WHEN estado_revision = 'observado' THEN 1 ELSE 0 END) AS observados
             FROM finanzas_informes
             WHERE id_actividad = ?"
        );
        $stmtInf->execute([$idActividad]);
        $inf = $stmtInf->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'total_estudiantes' => $totalEstudiantes,
            'pagados' => $pagados,
            'parciales' => $parciales,
            'exentos' => $exentos,
            'pendientes' => $pendientes,
            'monto_esperado' => $esperado,
            'monto_recaudado' => $recaudado,
            'porcentaje' => $esperado > 0 ? min(100, round(($recaudado / $esperado) * 100, 1)) : ($totalEstudiantes > 0 && $pagados === $totalEstudiantes ? 100.0 : 0.0),
            'total_informes' => (int) ($inf['total_informes'] ?? 0),
            'informes_enviados' => (int) ($inf['enviados'] ?? 0),
            'informes_aprobados' => (int) ($inf['aprobados'] ?? 0),
            'informes_observados' => (int) ($inf['observados'] ?? 0),
        ];
    }

    public static function findActivity(int $idActividad): ?array
    {
        $sql = "SELECT a.*,
                       g.anio, g.nombre AS gestion_nombre,
                       c.nivel, c.grado, c.paralelo,
                       u.username AS creador_username,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS creador_nombre
                FROM finanzas_actividades a
                INNER JOIN gestiones g ON g.id_gestion = a.id_gestion
                LEFT JOIN cursos c ON c.id_curso = a.id_curso
                LEFT JOIN usuarios u ON u.id_usuario = a.id_usuario_creador
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                WHERE a.id_actividad = ?
                LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$idActividad]);
        $act = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        if (!$act) {
            return null;
        }

        $courseMap = self::activityCourseMap([$idActividad]);
        $pivotCourses = $courseMap[$idActividad] ?? [];
        if (empty($pivotCourses) && $act['id_curso'] !== null) {
            $pivotCourses = [[
                'id_curso' => (int) $act['id_curso'],
                'nivel' => $act['nivel'] ?? '',
                'grado' => $act['grado'] ?? '',
                'paralelo' => $act['paralelo'] ?? '',
            ]];
        }
        $act['alcance'] = $act['alcance'] ?? ($act['id_curso'] !== null ? 'curso' : 'todos');
        $act['cursos'] = $pivotCourses;
        $act['cursos_ids'] = array_map(static fn($c) => (int) $c['id_curso'], $pivotCourses);
        return $act;
    }

    private static function syncActivityCourses(PDO $conn, int $idActividad, string $alcance, array $courseIds): void
    {
        $conn->prepare("DELETE FROM finanzas_actividad_cursos WHERE id_actividad = ?")->execute([$idActividad]);
        if ($alcance === 'todos' || empty($courseIds)) {
            return;
        }
        $ins = $conn->prepare("INSERT IGNORE INTO finanzas_actividad_cursos (id_actividad, id_curso) VALUES (?, ?)");
        foreach ($courseIds as $cid) {
            $ins->execute([$idActividad, (int) $cid]);
        }
    }

    public static function createActivity(array $data): int
    {
        $alcance = $data['alcance'] ?? (!empty($data['id_curso']) ? 'curso' : 'todos');
        $courseIds = array_values(array_unique(array_filter(array_map('intval', $data['cursos_ids'] ?? (!empty($data['id_curso']) ? [(int) $data['id_curso']] : [])))));
        $singleCursoId = ($alcance === 'curso' && !empty($courseIds)) ? $courseIds[0] : null;

        $conn = Database::connection();
        $conn->beginTransaction();
        try {
            $sql = "INSERT INTO finanzas_actividades
                    (id_gestion, alcance, id_curso, titulo, descripcion, monto_unitario, fecha_actividad, fecha_limite, estado, id_usuario_creador)
                    VALUES (:id_gestion, :alcance, :id_curso, :titulo, :descripcion, :monto_unitario, :fecha_actividad, :fecha_limite, :estado, :id_usuario_creador)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'id_gestion' => (int) $data['id_gestion'],
                'alcance' => $alcance,
                'id_curso' => $singleCursoId,
                'titulo' => $data['titulo'],
                'descripcion' => $data['descripcion'] ?: null,
                'monto_unitario' => (float) $data['monto_unitario'],
                'fecha_actividad' => $data['fecha_actividad'] ?: null,
                'fecha_limite' => $data['fecha_limite'] ?: null,
                'estado' => $data['estado'] ?? 'activa',
                'id_usuario_creador' => (int) $data['id_usuario_creador'],
            ]);
            $idActividad = (int) $conn->lastInsertId();
            self::syncActivityCourses($conn, $idActividad, $alcance, $courseIds);
            $conn->commit();
            return $idActividad;
        } catch (\Throwable $e) {
            $conn->rollBack();
            throw $e;
        }
    }

    public static function updateActivity(int $idActividad, array $data): void
    {
        $alcance = $data['alcance'] ?? (!empty($data['id_curso']) ? 'curso' : 'todos');
        $courseIds = array_values(array_unique(array_filter(array_map('intval', $data['cursos_ids'] ?? (!empty($data['id_curso']) ? [(int) $data['id_curso']] : [])))));
        $singleCursoId = ($alcance === 'curso' && !empty($courseIds)) ? $courseIds[0] : null;

        $conn = Database::connection();
        $conn->beginTransaction();
        try {
            $sql = "UPDATE finanzas_actividades
                    SET id_gestion = :id_gestion,
                        alcance = :alcance,
                        id_curso = :id_curso,
                        titulo = :titulo,
                        descripcion = :descripcion,
                        monto_unitario = :monto_unitario,
                        fecha_actividad = :fecha_actividad,
                        fecha_limite = :fecha_limite,
                        estado = :estado
                    WHERE id_actividad = :id_actividad";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'id_gestion' => (int) $data['id_gestion'],
                'alcance' => $alcance,
                'id_curso' => $singleCursoId,
                'titulo' => $data['titulo'],
                'descripcion' => $data['descripcion'] ?: null,
                'monto_unitario' => (float) $data['monto_unitario'],
                'fecha_actividad' => $data['fecha_actividad'] ?: null,
                'fecha_limite' => $data['fecha_limite'] ?: null,
                'estado' => $data['estado'] ?? 'activa',
                'id_actividad' => $idActividad,
            ]);
            self::syncActivityCourses($conn, $idActividad, $alcance, $courseIds);
            $conn->commit();
        } catch (\Throwable $e) {
            $conn->rollBack();
            throw $e;
        }
    }

    public static function setActivityStatus(int $idActividad, string $estado): void
    {
        if (!in_array($estado, ['activa', 'cerrada', 'anulada'], true)) {
            return;
        }
        $stmt = Database::connection()->prepare("UPDATE finanzas_actividades SET estado = ? WHERE id_actividad = ?");
        $stmt->execute([$estado, $idActividad]);
    }

    public static function activityCourseBreakdown(int $idActividad): array
    {
        $act = self::findActivity($idActividad);
        if (!$act) {
            return [];
        }

        $conn = Database::connection();
        $idGestion = (int) $act['id_gestion'];
        $montoUnitario = (float) $act['monto_unitario'];
        $scopeIds = self::resolveScopeCourseIds($act, $act['cursos'] ?? []);
        if ($scopeIds !== null && empty($scopeIds)) {
            return [];
        }

        $sql = "SELECT c.id_curso, c.nivel, c.grado, c.paralelo, c.turno,
                       COUNT(DISTINCT m.id_matricula) AS total_estudiantes
                FROM cursos c
                LEFT JOIN matriculas m ON m.id_curso = c.id_curso
                    AND m.id_gestion = ?
                    AND m.estado = 'activo'
                    AND m.deleted_at IS NULL
                WHERE c.estado = 1";
        $params = [$idGestion];
        if ($scopeIds !== null) {
            $ph = implode(',', array_fill(0, count($scopeIds), '?'));
            $sql .= " AND c.id_curso IN ($ph)";
            $params = array_merge($params, $scopeIds);
        }
        $sql .= " GROUP BY c.id_curso
                  ORDER BY FIELD(c.nivel, 'Inicial', 'Primaria', 'Secundaria'), c.grado, c.paralelo";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmtCob = $conn->prepare(
            "SELECT m.id_curso,
                    COALESCE(SUM(fc.monto_pagado), 0) AS recaudado,
                    SUM(CASE WHEN fc.estado = 'pagado' THEN 1 ELSE 0 END) AS pagados,
                    SUM(CASE WHEN fc.estado = 'parcial' THEN 1 ELSE 0 END) AS parciales,
                    SUM(CASE WHEN fc.estado = 'exento' THEN 1 ELSE 0 END) AS exentos
             FROM finanzas_cobros fc
             INNER JOIN matriculas m ON m.id_matricula = fc.id_matricula
             WHERE fc.id_actividad = ? AND m.id_gestion = ? AND m.estado = 'activo' AND m.deleted_at IS NULL
             GROUP BY m.id_curso"
        );
        $stmtCob->execute([$idActividad, $idGestion]);
        $cobByCurso = [];
        foreach ($stmtCob->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $cobByCurso[(int) $r['id_curso']] = $r;
        }

        $stmtInf = $conn->prepare(
            "SELECT i.*, u.username AS docente_username, CONCAT_WS(' ', p.nombres, p.apellidos) AS docente_nombre
             FROM finanzas_informes i
             INNER JOIN usuarios u ON u.id_usuario = i.id_usuario_docente
             LEFT JOIN personal p ON p.id_personal = u.id_personal
             WHERE i.id_actividad = ?"
        );
        $stmtInf->execute([$idActividad]);
        $infByCurso = [];
        foreach ($stmtInf->fetchAll(PDO::FETCH_ASSOC) as $inf) {
            $infByCurso[(int) $inf['id_curso']] = $inf;
        }

        foreach ($courses as &$course) {
            $cid = (int) $course['id_curso'];
            $totalEst = (int) $course['total_estudiantes'];
            $cob = $cobByCurso[$cid] ?? [];
            $pagados = (int) ($cob['pagados'] ?? 0);
            $parciales = (int) ($cob['parciales'] ?? 0);
            $exentos = (int) ($cob['exentos'] ?? 0);
            $recaudado = (float) ($cob['recaudado'] ?? 0);
            $esperado = max(0, $totalEst - $exentos) * $montoUnitario;

            $course['pagados'] = $pagados;
            $course['parciales'] = $parciales;
            $course['exentos'] = $exentos;
            $course['pendientes'] = max(0, $totalEst - $pagados - $parciales - $exentos);
            $course['monto_esperado'] = $esperado;
            $course['monto_recaudado'] = $recaudado;
            $course['porcentaje'] = $esperado > 0 ? min(100, round(($recaudado / $esperado) * 100, 1)) : 0.0;
            $course['informe'] = $infByCurso[$cid] ?? null;
        }
        unset($course);

        return $courses;
    }

    public static function coursePayments(int $idActividad, int $idCurso): array
    {
        $act = self::findActivity($idActividad);
        if (!$act) {
            return [];
        }

        $sql = "SELECT m.id_matricula, e.id_estudiante, e.nombres, e.apellido_paterno, e.apellido_materno,
                       e.ci, e.rude,
                       fc.id_cobro, fc.monto_pagado, fc.estado AS pago_estado, fc.metodo_pago,
                       fc.numero_recibo, fc.observacion, fc.fecha_pago,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS registrado_por
                FROM matriculas m
                INNER JOIN estudiantes e ON e.id_estudiante = m.id_estudiante
                LEFT JOIN finanzas_cobros fc ON fc.id_matricula = m.id_matricula AND fc.id_actividad = :id_actividad
                LEFT JOIN usuarios u ON u.id_usuario = fc.id_usuario_registro
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                WHERE m.id_curso = :id_curso
                  AND m.id_gestion = :id_gestion
                  AND m.estado = 'activo'
                  AND m.deleted_at IS NULL
                  AND e.deleted_at IS NULL
                ORDER BY e.apellido_paterno ASC, e.apellido_materno ASC, e.nombres ASC";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            'id_actividad' => $idActividad,
            'id_curso' => $idCurso,
            'id_gestion' => (int) $act['id_gestion'],
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetches student payment rows for every course in the activity scope, keyed by id_curso.
     *
     * @return array<int, array<int, array<string, mixed>>>
     */
    public static function allCoursesPayments(int $idActividad): array
    {
        $act = self::findActivity($idActividad);
        if (!$act) {
            return [];
        }

        $scopeIds = self::resolveScopeCourseIds($act, $act['cursos'] ?? []);
        if ($scopeIds !== null && empty($scopeIds)) {
            return [];
        }

        $sql = "SELECT m.id_curso, m.id_matricula, e.id_estudiante, e.nombres, e.apellido_paterno, e.apellido_materno,
                       e.ci, e.rude,
                       fc.id_cobro, fc.monto_pagado, fc.estado AS pago_estado, fc.metodo_pago,
                       fc.numero_recibo, fc.observacion, fc.fecha_pago,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS registrado_por
                FROM matriculas m
                INNER JOIN cursos c ON c.id_curso = m.id_curso AND c.estado = 1
                INNER JOIN estudiantes e ON e.id_estudiante = m.id_estudiante
                LEFT JOIN finanzas_cobros fc ON fc.id_matricula = m.id_matricula AND fc.id_actividad = ?
                LEFT JOIN usuarios u ON u.id_usuario = fc.id_usuario_registro
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                WHERE m.id_gestion = ?
                  AND m.estado = 'activo'
                  AND m.deleted_at IS NULL
                  AND e.deleted_at IS NULL";

        $params = [$idActividad, (int) $act['id_gestion']];
        if ($scopeIds !== null) {
            $ph = implode(',', array_fill(0, count($scopeIds), '?'));
            $sql .= " AND m.id_curso IN ($ph)";
            $params = array_merge($params, $scopeIds);
        }

        $sql .= " ORDER BY FIELD(c.nivel, 'Inicial', 'Primaria', 'Secundaria'), c.grado, c.paralelo,
                           e.apellido_paterno ASC, e.apellido_materno ASC, e.nombres ASC";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        $grouped = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $grouped[(int) $row['id_curso']][] = $row;
        }

        return $grouped;
    }

    /**
     * Partitions a course's student payments into Pagados, Faltan (Pendientes/Parciales), and Exentos.
     *
     * @param array<int, array<string, mixed>> $payments
     * @return array{
     *     pagados: array<int, array<string, mixed>>,
     *     faltan: array<int, array<string, mixed>>,
     *     exentos: array<int, array<string, mixed>>,
     *     summary: array{
     *         total_estudiantes: int,
     *         pagados_count: int,
     *         parciales_count: int,
     *         pendientes_count: int,
     *         faltan_count: int,
     *         exentos_count: int,
     *         monto_esperado: float,
     *         monto_recaudado: float,
     *         saldo_pendiente: float,
     *         porcentaje: float,
     *         por_metodo: array{efectivo: float, qr: float, transferencia: float, otro: float}
     *     }
     * }
     */
    public static function partitionCoursePayments(array $payments, float $montoUnitario): array
    {
        $pagados = [];
        $faltan = [];
        $exentos = [];

        $parcialesCount = 0;
        $pendientesCount = 0;
        $montoRecaudado = 0.0;
        $porMetodo = [
            'efectivo' => 0.0,
            'qr' => 0.0,
            'transferencia' => 0.0,
            'otro' => 0.0,
        ];

        foreach ($payments as $p) {
            $estado = (string) ($p['pago_estado'] ?? 'pendiente');
            $montoPagado = round((float) ($p['monto_pagado'] ?? 0), 2);
            $metodo = (string) ($p['metodo_pago'] ?? 'efectivo');

            if ($estado === 'exento') {
                $p['saldo_pendiente'] = 0.0;
                $p['estado_normalizado'] = 'exento';
                $exentos[] = $p;
                continue;
            }

            $montoRecaudado += $montoPagado;
            if ($montoPagado > 0) {
                $methodKey = array_key_exists($metodo, $porMetodo) ? $metodo : 'otro';
                $porMetodo[$methodKey] += $montoPagado;
            }

            if ($estado === 'pagado') {
                $p['saldo_pendiente'] = 0.0;
                $p['estado_normalizado'] = 'pagado';
                $pagados[] = $p;
            } else {
                $saldo = $montoUnitario > 0 ? max(0.0, round($montoUnitario - $montoPagado, 2)) : 0.0;
                $p['saldo_pendiente'] = $saldo;
                if ($estado === 'parcial' || $montoPagado > 0) {
                    $p['estado_normalizado'] = 'parcial';
                    $parcialesCount++;
                } else {
                    $p['estado_normalizado'] = 'pendiente';
                    $pendientesCount++;
                }
                $faltan[] = $p;
            }
        }

        $totalEst = count($payments);
        $exentosCount = count($exentos);
        $pagadosCount = count($pagados);
        $faltanCount = count($faltan);
        $montoEsperado = round(max(0, $totalEst - $exentosCount) * $montoUnitario, 2);
        $montoRecaudado = round($montoRecaudado, 2);
        $saldoPendiente = round(max(0.0, $montoEsperado - $montoRecaudado), 2);
        $porcentaje = $montoEsperado > 0 ? min(100.0, round(($montoRecaudado / $montoEsperado) * 100, 1)) : 0.0;

        return [
            'pagados' => $pagados,
            'faltan' => $faltan,
            'exentos' => $exentos,
            'summary' => [
                'total_estudiantes' => $totalEst,
                'pagados_count' => $pagadosCount,
                'parciales_count' => $parcialesCount,
                'pendientes_count' => $pendientesCount,
                'faltan_count' => $faltanCount,
                'exentos_count' => $exentosCount,
                'monto_esperado' => $montoEsperado,
                'monto_recaudado' => $montoRecaudado,
                'saldo_pendiente' => $saldoPendiente,
                'porcentaje' => $porcentaje,
                'por_metodo' => array_map(static fn(float $v): float => round($v, 2), $porMetodo),
            ],
        ];
    }

    public static function saveCoursePayments(int $idActividad, int $idCurso, int $userId, array $rows): void
    {
        $act = self::findActivity($idActividad);
        if (!$act) {
            throw new \RuntimeException('Actividad no encontrada.');
        }

        $idGestion = (int) $act['id_gestion'];
        $montoUnitario = (float) $act['monto_unitario'];

        $conn = Database::connection();

        $stmtValid = $conn->prepare(
            "SELECT id_matricula
             FROM matriculas
             WHERE id_curso = ? AND id_gestion = ? AND estado = 'activo' AND deleted_at IS NULL"
        );
        $stmtValid->execute([$idCurso, $idGestion]);
        $validMatriculas = array_flip(array_map('intval', $stmtValid->fetchAll(PDO::FETCH_COLUMN)));

        $conn->beginTransaction();
        try {
            $upsert = $conn->prepare(
                "INSERT INTO finanzas_cobros
                 (id_actividad, id_matricula, monto_pagado, estado, metodo_pago, numero_recibo, observacion, fecha_pago, id_usuario_registro)
                 VALUES (:id_actividad, :id_matricula, :monto_pagado, :estado, :metodo_pago, :numero_recibo, :observacion, :fecha_pago, :id_usuario_registro)
                 ON DUPLICATE KEY UPDATE
                   monto_pagado = VALUES(monto_pagado),
                   estado = VALUES(estado),
                   metodo_pago = VALUES(metodo_pago),
                   numero_recibo = VALUES(numero_recibo),
                   observacion = VALUES(observacion),
                   fecha_pago = COALESCE(VALUES(fecha_pago), fecha_pago),
                   id_usuario_registro = VALUES(id_usuario_registro)"
            );

            $validMethods = ['efectivo', 'transferencia', 'qr', 'otro'];
            $validStates = ['pendiente', 'parcial', 'pagado', 'exento'];

            foreach ($rows as $idMatRaw => $row) {
                $idMat = (int) $idMatRaw;
                if (!isset($validMatriculas[$idMat])) {
                    throw new \RuntimeException('Matrícula inválida para el curso seleccionado.');
                }

                $estadoInput = in_array($row['estado'] ?? '', $validStates, true) ? $row['estado'] : 'pendiente';
                $montoRaw = str_replace(',', '.', trim((string) ($row['monto_pagado'] ?? '0')));
                $monto = is_numeric($montoRaw) ? (float) $montoRaw : 0.0;
                if ($monto < 0) {
                    throw new \RuntimeException('El monto pagado no puede ser negativo.');
                }

                if ($estadoInput === 'exento') {
                    $monto = 0.0;
                    $estadoFinal = 'exento';
                } elseif ($estadoInput === 'pagado' && $monto == 0.0 && $montoUnitario > 0) {
                    $monto = $montoUnitario;
                    $estadoFinal = 'pagado';
                } elseif ($monto <= 0.0) {
                    $monto = 0.0;
                    $estadoFinal = 'pendiente';
                } elseif ($montoUnitario > 0 && $monto >= $montoUnitario) {
                    $estadoFinal = 'pagado';
                } elseif ($montoUnitario > 0 && $monto > 0 && $monto < $montoUnitario) {
                    $estadoFinal = 'parcial';
                } else {
                    $estadoFinal = 'pagado';
                }

                $metodo = in_array($row['metodo_pago'] ?? '', $validMethods, true) ? $row['metodo_pago'] : 'efectivo';
                $recibo = mb_substr(trim((string) ($row['numero_recibo'] ?? '')), 0, 40) ?: null;
                $obs = mb_substr(trim((string) ($row['observacion'] ?? '')), 0, 255) ?: null;
                $fechaPago = ($estadoFinal === 'pagado' || $estadoFinal === 'parcial') ? date('Y-m-d H:i:s') : null;

                $upsert->execute([
                    'id_actividad' => $idActividad,
                    'id_matricula' => $idMat,
                    'monto_pagado' => round($monto, 2),
                    'estado' => $estadoFinal,
                    'metodo_pago' => $metodo,
                    'numero_recibo' => $recibo,
                    'observacion' => $obs,
                    'fecha_pago' => $fechaPago,
                    'id_usuario_registro' => $userId,
                ]);
            }

            $conn->commit();
        } catch (\Throwable $e) {
            $conn->rollBack();
            throw $e;
        }
    }

    public static function teacherAdvisoryActivities(int $idCurso, int $idGestion): array
    {
        $course = self::findCourse($idCurso);
        if (!$course) {
            return [];
        }

        $conn = Database::connection();
        $stmtMat = $conn->prepare(
            "SELECT COUNT(*)
             FROM matriculas
             WHERE id_curso = ? AND id_gestion = ? AND estado = 'activo' AND deleted_at IS NULL"
        );
        $stmtMat->execute([$idCurso, $idGestion]);
        $course['total_estudiantes'] = (int) $stmtMat->fetchColumn();

        $sql = "SELECT a.*, g.anio, g.nombre AS gestion_nombre,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS creador_nombre,
                       r.nombre AS creador_rol
                FROM finanzas_actividades a
                INNER JOIN gestiones g ON g.id_gestion = a.id_gestion
                LEFT JOIN usuarios u ON u.id_usuario = a.id_usuario_creador
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                LEFT JOIN roles r ON r.id_rol = u.id_rol
                WHERE a.id_gestion = ?
                  AND (
                      a.alcance = 'todos'
                      OR a.id_curso = ?
                      OR EXISTS (
                          SELECT 1 FROM finanzas_actividad_cursos fac
                          WHERE fac.id_actividad = a.id_actividad AND fac.id_curso = ?
                      )
                  )
                ORDER BY a.id_actividad DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$idGestion, $idCurso, $idCurso]);
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        foreach ($activities as $act) {
            $aid = (int) $act['id_actividad'];
            $breakdown = self::activityCourseBreakdown($aid);
            $bd = null;
            foreach ($breakdown as $b) {
                if ((int) $b['id_curso'] === $idCurso) {
                    $bd = $b;
                    break;
                }
            }
            if ($bd === null) {
                $bd = [
                    'total_estudiantes' => $course['total_estudiantes'],
                    'pagados' => 0,
                    'parciales' => 0,
                    'exentos' => 0,
                    'pendientes' => $course['total_estudiantes'],
                    'monto_esperado' => $course['total_estudiantes'] * (float) $act['monto_unitario'],
                    'monto_recaudado' => 0.0,
                    'porcentaje' => 0.0,
                    'informe' => null,
                ];
            }

            $items[] = [
                'actividad' => $act,
                'curso' => $course,
                'stats' => $bd,
                'informe' => $bd['informe'] ?? null,
            ];
        }

        return $items;
    }

    public static function teacherActivities(int $userId, int $idGestion): array
    {
        $courses = self::teacherCourses($userId, $idGestion);
        if (empty($courses)) {
            return [];
        }

        $courseIds = array_map(static fn($c) => (int) $c['id_curso'], $courses);
        $courseMap = [];
        foreach ($courses as $c) {
            $courseMap[(int) $c['id_curso']] = $c;
        }

        $placeholders = implode(',', array_fill(0, count($courseIds), '?'));
        $sql = "SELECT a.*, g.anio, g.nombre AS gestion_nombre,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS creador_nombre,
                       r.nombre AS creador_rol
                FROM finanzas_actividades a
                INNER JOIN gestiones g ON g.id_gestion = a.id_gestion
                LEFT JOIN usuarios u ON u.id_usuario = a.id_usuario_creador
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                LEFT JOIN roles r ON r.id_rol = u.id_rol
                WHERE a.id_gestion = ?
                  AND (
                      a.alcance = 'todos'
                      OR a.id_curso IN ($placeholders)
                      OR EXISTS (
                          SELECT 1 FROM finanzas_actividad_cursos fac
                          WHERE fac.id_actividad = a.id_actividad AND fac.id_curso IN ($placeholders)
                      )
                  )
                ORDER BY a.id_actividad DESC";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(array_merge([$idGestion], $courseIds, $courseIds));
        $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $actCourseMap = self::activityCourseMap(array_column($activities, 'id_actividad'));

        $items = [];
        foreach ($activities as $act) {
            $aid = (int) $act['id_actividad'];
            $pivotCourses = $actCourseMap[$aid] ?? [];
            $scopeIds = self::resolveScopeCourseIds($act, $pivotCourses);

            if ($scopeIds === null) {
                $targetCourses = $courses;
            } else {
                $targetCourses = array_values(array_filter(
                    array_map(static fn($cid) => $courseMap[$cid] ?? null, $scopeIds)
                ));
            }

            $breakdown = self::activityCourseBreakdown($aid);
            $bdMap = [];
            foreach ($breakdown as $b) {
                $bdMap[(int) $b['id_curso']] = $b;
            }

            foreach ($targetCourses as $tc) {
                if (!$tc) {
                    continue;
                }
                $cid = (int) $tc['id_curso'];
                $bd = $bdMap[$cid] ?? [
                    'total_estudiantes' => (int) $tc['total_estudiantes'],
                    'pagados' => 0,
                    'parciales' => 0,
                    'exentos' => 0,
                    'pendientes' => (int) $tc['total_estudiantes'],
                    'monto_esperado' => (int) $tc['total_estudiantes'] * (float) $act['monto_unitario'],
                    'monto_recaudado' => 0.0,
                    'porcentaje' => 0.0,
                    'informe' => null,
                ];

                $items[] = [
                    'actividad' => $act,
                    'curso' => $tc,
                    'stats' => $bd,
                    'informe' => $bd['informe'] ?? null,
                ];
            }
        }

        return $items;
    }

    public static function findCourseReport(int $idActividad, int $idCurso): ?array
    {
        $sql = "SELECT i.*,
                       u.username AS docente_username,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS docente_nombre,
                       CONCAT_WS(' ', pr.nombres, pr.apellidos) AS revisor_nombre
                FROM finanzas_informes i
                INNER JOIN usuarios u ON u.id_usuario = i.id_usuario_docente
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                LEFT JOIN usuarios ur ON ur.id_usuario = i.id_usuario_revisor
                LEFT JOIN personal pr ON pr.id_personal = ur.id_personal
                WHERE i.id_actividad = ? AND i.id_curso = ?
                LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$idActividad, $idCurso]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function submitTeacherReport(int $idActividad, int $idCurso, int $userId, string $detalleDocente): void
    {
        $act = self::findActivity($idActividad);
        if (!$act) {
            throw new \RuntimeException('Actividad no encontrada.');
        }

        $existing = self::findCourseReport($idActividad, $idCurso);
        if ($existing && $existing['estado_revision'] === 'aprobado') {
            throw new \RuntimeException('Este informe ya fue aprobado por Administración.');
        }

        $stats = self::activityStats($idActividad, (int) $act['id_gestion'], $idCurso, (float) $act['monto_unitario']);

        $sql = "INSERT INTO finanzas_informes
                (id_actividad, id_curso, id_usuario_docente, total_estudiantes, estudiantes_pagados, total_recaudado, detalle_docente, estado_revision, fecha_envio)
                VALUES (:id_actividad, :id_curso, :id_usuario_docente, :total_estudiantes, :estudiantes_pagados, :total_recaudado, :detalle_docente, 'enviado', NOW())
                ON DUPLICATE KEY UPDATE
                  id_usuario_docente = VALUES(id_usuario_docente),
                  total_estudiantes = VALUES(total_estudiantes),
                  estudiantes_pagados = VALUES(estudiantes_pagados),
                  total_recaudado = VALUES(total_recaudado),
                  detalle_docente = VALUES(detalle_docente),
                  estado_revision = 'enviado',
                  fecha_envio = NOW()";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            'id_actividad' => $idActividad,
            'id_curso' => $idCurso,
            'id_usuario_docente' => $userId,
            'total_estudiantes' => $stats['total_estudiantes'],
            'estudiantes_pagados' => $stats['pagados'],
            'total_recaudado' => round($stats['monto_recaudado'], 2),
            'detalle_docente' => trim($detalleDocente) ?: null,
        ]);
    }

    public static function reportsForAdmin(array $filters = []): array
    {
        $sql = "SELECT i.*,
                       a.titulo AS actividad_titulo, a.monto_unitario, a.estado AS actividad_estado, a.id_gestion,
                       g.anio, g.nombre AS gestion_nombre,
                       c.nivel, c.grado, c.paralelo,
                       u.username AS docente_username,
                       CONCAT_WS(' ', p.nombres, p.apellidos) AS docente_nombre,
                       CONCAT_WS(' ', pr.nombres, pr.apellidos) AS revisor_nombre
                FROM finanzas_informes i
                INNER JOIN finanzas_actividades a ON a.id_actividad = i.id_actividad
                INNER JOIN gestiones g ON g.id_gestion = a.id_gestion
                INNER JOIN cursos c ON c.id_curso = i.id_curso
                INNER JOIN usuarios u ON u.id_usuario = i.id_usuario_docente
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                LEFT JOIN usuarios ur ON ur.id_usuario = i.id_usuario_revisor
                LEFT JOIN personal pr ON pr.id_personal = ur.id_personal
                WHERE 1 = 1";

        $params = [];
        if (!empty($filters['id_gestion'])) {
            $sql .= " AND a.id_gestion = :id_gestion";
            $params['id_gestion'] = (int) $filters['id_gestion'];
        }
        if (!empty($filters['estado_revision']) && in_array($filters['estado_revision'], ['enviado', 'aprobado', 'observado'], true)) {
            $sql .= " AND i.estado_revision = :estado_revision";
            $params['estado_revision'] = $filters['estado_revision'];
        }

        $sql .= " ORDER BY FIELD(i.estado_revision, 'enviado', 'observado', 'aprobado'), i.fecha_envio DESC, i.id_informe DESC";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findReport(int $idInforme): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM finanzas_informes WHERE id_informe = ? LIMIT 1"
        );
        $stmt->execute([$idInforme]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function reviewReport(int $idInforme, int $revisorUserId, string $estadoRevision, string $observacionAdmin): void
    {
        if (!in_array($estadoRevision, ['aprobado', 'observado'], true)) {
            throw new \RuntimeException('Estado de revisión no válido.');
        }

        $stmt = Database::connection()->prepare(
            "UPDATE finanzas_informes
             SET estado_revision = :estado_revision,
                 observacion_admin = :observacion_admin,
                 id_usuario_revisor = :id_usuario_revisor,
                 fecha_revision = NOW()
             WHERE id_informe = :id_informe"
        );
        $stmt->execute([
            'estado_revision' => $estadoRevision,
            'observacion_admin' => trim($observacionAdmin) ?: null,
            'id_usuario_revisor' => $revisorUserId,
            'id_informe' => $idInforme,
        ]);
    }
}
