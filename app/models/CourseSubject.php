<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class CourseSubject
{
    public static function all(array $filters = []): array
    {
        $sql = "SELECT cm.id_curso_materia, cm.estado, cm.created_at,
                       c.id_curso, c.nivel, c.grado, c.paralelo, c.turno,
                       m.id_materia, m.nombre AS materia, m.abreviatura, m.es_submateria, m.es_extra,
                       mp.nombre AS materia_padre
                FROM curso_materia cm
                INNER JOIN cursos c ON c.id_curso = cm.id_curso
                INNER JOIN materias m ON m.id_materia = cm.id_materia
                LEFT JOIN materias mp ON mp.id_materia = m.id_materia_padre
                WHERE 1 = 1";

        $params = [];
        if (!empty($filters['nivel'])) {
            $sql .= ' AND c.nivel = :nivel';
            $params['nivel'] = $filters['nivel'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (m.nombre LIKE :search OR m.abreviatura LIKE :search OR c.paralelo LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY FIELD(c.nivel, 'Inicial', 'Primaria', 'Secundaria'), c.grado, c.paralelo, m.nombre";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM curso_materia WHERE id_curso_materia = ? LIMIT 1');
        $stmt->execute([$id]);
        $assignment = $stmt->fetch();

        return $assignment ?: null;
    }

    public static function create(array $data): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO curso_materia (id_curso, id_materia, estado) VALUES (:id_curso, :id_materia, :estado)'
        );
        $stmt->execute([
            'id_curso' => $data['id_curso'],
            'id_materia' => $data['id_materia'],
            'estado' => $data['estado'],
        ]);
    }

    /**
     * Returns existing subject assignments keyed by course ID and subject ID.
     *
     * @return array<int, array<int, int>>
     */
    public static function assignedMapByCourse(): array
    {
        $rows = Database::connection()
            ->query('SELECT id_curso, id_materia, estado FROM curso_materia')
            ->fetchAll();

        $map = [];
        foreach ($rows as $row) {
            $courseId = (int) $row['id_curso'];
            $subjectId = (int) $row['id_materia'];
            $map[$courseId][$subjectId] = (int) $row['estado'];
        }

        return $map;
    }

    public static function activeCourseExists(int $courseId): bool
    {
        if ($courseId <= 0) {
            return false;
        }

        $stmt = Database::connection()->prepare('SELECT 1 FROM cursos WHERE id_curso = ? AND estado = 1 LIMIT 1');
        $stmt->execute([$courseId]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Normalizes an array of IDs to unique positive integers.
     *
     * @param array<int|string> $ids
     * @return int[]
     */
    public static function normalizeIds(array $ids): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $id): bool => $id > 0
        )));
    }

    /**
     * Filters a list of subject IDs down to unique, active subjects in the database.
     *
     * @param array<int|string> $subjectIds
     * @return int[]
     */
    public static function filterActiveSubjectIds(array $subjectIds): array
    {
        $normalized = self::normalizeIds($subjectIds);

        if (empty($normalized)) {
            return [];
        }

        $placeholders = implode(', ', array_fill(0, count($normalized), '?'));
        $stmt = Database::connection()->prepare(
            "SELECT id_materia FROM materias WHERE estado = 1 AND id_materia IN ($placeholders)"
        );
        $stmt->execute($normalized);

        $activeSet = array_flip(array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN)));

        return array_values(array_filter(
            $normalized,
            static fn (int $id): bool => isset($activeSet[$id])
        ));
    }

    /**
     * Assigns multiple subjects to a single course inside a transaction, skipping duplicates.
     *
     * @param int[] $subjectIds
     * @return array{inserted: int, skipped: int}
     */
    public static function assignMany(int $courseId, array $subjectIds, int $estado): array
    {
        $subjectIds = self::normalizeIds($subjectIds);

        if ($courseId <= 0 || empty($subjectIds)) {
            return ['inserted' => 0, 'skipped' => 0];
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $stmtExisting = $pdo->prepare('SELECT id_materia FROM curso_materia WHERE id_curso = ?');
            $stmtExisting->execute([$courseId]);
            $existingMap = array_flip(array_map('intval', $stmtExisting->fetchAll(\PDO::FETCH_COLUMN)));

            $toInsert = array_values(array_filter(
                $subjectIds,
                static fn (int $subjectId): bool => !isset($existingMap[$subjectId])
            ));

            $skipped = count($subjectIds) - count($toInsert);

            if (!empty($toInsert)) {
                $stmtInsert = $pdo->prepare(
                    'INSERT INTO curso_materia (id_curso, id_materia, estado) VALUES (:id_curso, :id_materia, :estado)'
                );
                foreach ($toInsert as $subjectId) {
                    $stmtInsert->execute([
                        'id_curso' => $courseId,
                        'id_materia' => $subjectId,
                        'estado' => $estado,
                    ]);
                }
            }

            $pdo->commit();

            return [
                'inserted' => count($toInsert),
                'skipped' => $skipped,
            ];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE curso_materia SET id_curso = :id_curso, id_materia = :id_materia, estado = :estado WHERE id_curso_materia = :id_curso_materia'
        );
        $stmt->execute([
            'id_curso' => $data['id_curso'],
            'id_materia' => $data['id_materia'],
            'estado' => $data['estado'],
            'id_curso_materia' => $id,
        ]);
    }

    public static function changeStatus(int $id, int $status): void
    {
        $stmt = Database::connection()->prepare('UPDATE curso_materia SET estado = ? WHERE id_curso_materia = ?');
        $stmt->execute([$status, $id]);
    }
}
