<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class CourseView
{
    public static function info(int $idCurso): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT c.id_curso, c.nivel, c.grado, c.paralelo, c.turno
             FROM cursos c
             WHERE c.id_curso = ? AND c.estado = 1"
        );
        $stmt->execute([$idCurso]);
        $info = $stmt->fetch();

        return $info ?: null;
    }

    public static function activeGestion(): ?array
    {
        $stmt = Database::connection()->query(
            "SELECT id_gestion, nombre, anio
             FROM gestiones
             WHERE estado = 'activa'
             LIMIT 1"
        );
        $gestion = $stmt->fetch();

        return $gestion ?: null;
    }

    public static function subjects(int $idCurso): array
    {
        $sql = "SELECT m.id_materia, m.nombre, m.abreviatura,
                       m.es_submateria, m.id_materia_padre, m.es_extra
                FROM curso_materia cm
                INNER JOIN materias m ON m.id_materia = cm.id_materia
                WHERE cm.id_curso = ? AND cm.estado = 1 AND m.estado = 1
                ORDER BY m.nombre";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$idCurso]);

        $all = $stmt->fetchAll();

        // Separate into padres, extras, hijas
        $padres = [];
        $extras = [];
        $hijas = [];

        foreach ($all as $m) {
            if ($m['es_extra']) {
                $extras[] = $m;
            } elseif (!$m['es_submateria']) {
                $m['hijas'] = [];
                $padres[$m['id_materia']] = $m;
            } else {
                $hijas[] = $m;
            }
        }

        // Attach hijas to their padres
        foreach ($hijas as $h) {
            if (isset($padres[$h['id_materia_padre']])) {
                $padres[$h['id_materia_padre']]['hijas'][] = $h;
            }
        }

        // Final order: padres simples -> extras -> padres con hijas -> their hijas
        $padresSimples = [];
        $padresConHijas = [];
        foreach ($padres as $p) {
            if (empty($p['hijas'])) {
                $padresSimples[] = $p;
            } else {
                $padresConHijas[] = $p;
            }
        }

        $result = array_merge($padresSimples, $extras, $padresConHijas);
        foreach ($padresConHijas as $p) {
            $result = array_merge($result, $p['hijas']);
        }

        return $result;
    }

    public static function students(int $idCurso, int $idGestion): array
    {
        $sql = "SELECT e.id_estudiante, e.nombres, e.apellido_paterno, e.apellido_materno,
                       m.id_matricula
                FROM estudiantes e
                INNER JOIN matriculas m ON m.id_estudiante = e.id_estudiante
                WHERE m.id_curso = ?
                  AND m.id_gestion = ?
                  AND m.estado = 'activo'
                  AND m.deleted_at IS NULL
                  AND e.deleted_at IS NULL
                ORDER BY e.apellido_paterno, e.apellido_materno, e.nombres";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$idCurso, $idGestion]);

        return $stmt->fetchAll();
    }

    public static function grades(int $idCurso, int $idGestion, bool $esInicial): array
    {
        $field = $esInicial ? 'c.comentario' : 'c.nota';
        $sql = "SELECT m.id_matricula, c.id_materia, c.id_trimestre, $field AS valor
                FROM calificaciones c
                INNER JOIN matriculas m ON m.id_matricula = c.id_matricula
                WHERE m.id_curso = ?
                  AND m.id_gestion = ?
                ORDER BY m.id_matricula, c.id_materia, c.id_trimestre";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$idCurso, $idGestion]);

        $grades = [];
        foreach ($stmt->fetchAll() as $row) {
            $grades[(int) $row['id_matricula']][(int) $row['id_materia']][(int) $row['id_trimestre']] = $row['valor'];
        }

        return $grades;
    }

    public static function trimestres(int $idGestion): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT id_trimestre, numero, nombre, esta_activo
             FROM trimestres
             WHERE id_gestion = ?
             ORDER BY numero"
        );
        $stmt->execute([$idGestion]);
        return $stmt->fetchAll();
    }

    public static function allCourses(): array
    {
        $stmt = Database::connection()->query(
            "SELECT id_curso, nivel, grado, paralelo
             FROM cursos
             WHERE estado = 1
             ORDER BY FIELD(nivel, 'Inicial', 'Primaria', 'Secundaria'), grado, paralelo"
        );
        return $stmt->fetchAll();
    }

    /**
     * Evaluates grades, general averages, failed subjects (< 51 / <= 50), and final status for a regular course.
     *
     * @return array{
     *     total_subjects: int,
     *     total_students: int,
     *     aprobados: int,
     *     reprobados: int,
     *     sin_notas: int,
     *     porcentaje_aprobacion: float,
     *     promedio_curso: float|null,
     *     trimestre_ids: array<int, int>,
     *     students: array<int, array{
     *         subjects: array<int, array{trimestres: array<int, mixed>, promedio: float|null, aprobada: bool|null}>,
     *         promedio_general: float|null,
     *         evaluadas: int,
     *         aprobadas: int,
     *         reprobadas: int,
     *         materias_reprobadas: array<int, array{nombre: string, abreviatura: string, promedio: float}>,
     *         estado: string
     *     }>
     * }
     */
    public static function evaluateCourseGrades(array $subjects, array $students, array $grades, array $trimestres): array
    {
        $trimIdsByNum = [1 => 1, 2 => 2, 3 => 3];
        foreach ($trimestres as $t) {
            $num = (int) ($t['numero'] ?? 0);
            if ($num >= 1 && $num <= 3) {
                $trimIdsByNum[$num] = (int) $t['id_trimestre'];
            }
        }

        $regularSubjectsCount = 0;
        foreach ($subjects as $sub) {
            if (empty($sub['es_extra']) && empty($sub['es_submateria'])) {
                $regularSubjectsCount++;
            }
        }

        $aprobados = 0;
        $reprobados = 0;
        $sinNotas = 0;
        $sumPromCurso = 0.0;
        $cntPromCurso = 0;
        $studentResults = [];

        foreach ($students as $st) {
            $idMat = (int) $st['id_matricula'];
            $subjectResults = [];
            $sumProm = 0.0;
            $cntProm = 0;
            $aprobadasCount = 0;
            $materiasReprobadas = [];

            foreach ($subjects as $sub) {
                $idSub = (int) $sub['id_materia'];
                $nn = [
                    1 => $grades[$idMat][$idSub][$trimIdsByNum[1]] ?? '',
                    2 => $grades[$idMat][$idSub][$trimIdsByNum[2]] ?? '',
                    3 => $grades[$idMat][$idSub][$trimIdsByNum[3]] ?? '',
                ];

                $valid = array_filter($nn, static fn($v): bool => is_numeric($v));
                $prom = count($valid) > 0 ? round(array_sum($valid) / count($valid), 2) : null;
                $aprobada = $prom !== null ? ($prom >= 51.0) : null;

                $subjectResults[$idSub] = [
                    'trimestres' => $nn,
                    'promedio' => $prom,
                    'aprobada' => $aprobada,
                ];

                if (empty($sub['es_extra']) && empty($sub['es_submateria']) && $prom !== null) {
                    $sumProm += $prom;
                    $cntProm++;
                    if ($prom < 51.0) {
                        $materiasReprobadas[] = [
                            'nombre' => (string) $sub['nombre'],
                            'abreviatura' => (string) ($sub['abreviatura'] ?? ''),
                            'promedio' => $prom,
                        ];
                    } else {
                        $aprobadasCount++;
                    }
                }
            }

            $promGeneral = $cntProm > 0 ? round($sumProm / $cntProm, 2) : null;
            $reprobadasCount = count($materiasReprobadas);

            if ($cntProm === 0) {
                $estado = 'SIN_NOTAS';
                $sinNotas++;
            } elseif ($reprobadasCount > 0) {
                $estado = 'REPROBADO';
                $reprobados++;
            } else {
                $estado = 'APROBADO';
                $aprobados++;
            }

            if ($promGeneral !== null) {
                $sumPromCurso += $promGeneral;
                $cntPromCurso++;
            }

            $studentResults[$idMat] = [
                'subjects' => $subjectResults,
                'promedio_general' => $promGeneral,
                'evaluadas' => $cntProm,
                'aprobadas' => $aprobadasCount,
                'reprobadas' => $reprobadasCount,
                'materias_reprobadas' => $materiasReprobadas,
                'estado' => $estado,
            ];
        }

        $totalStudents = count($students);

        return [
            'total_subjects' => $regularSubjectsCount,
            'total_students' => $totalStudents,
            'aprobados' => $aprobados,
            'reprobados' => $reprobados,
            'sin_notas' => $sinNotas,
            'porcentaje_aprobacion' => $totalStudents > 0 ? round(($aprobados / $totalStudents) * 100, 1) : 0.0,
            'promedio_curso' => $cntPromCurso > 0 ? round($sumPromCurso / $cntPromCurso, 2) : null,
            'trimestre_ids' => $trimIdsByNum,
            'students' => $studentResults,
        ];
    }
}
