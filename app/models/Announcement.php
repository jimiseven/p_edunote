<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Announcement
{
    public static function all(array $filters = []): array
    {
        $sql = "SELECT a.*, u.username AS creador_username,
                       CONCAT(p.nombres, ' ', p.apellidos) AS creador_nombre
                FROM anuncios a
                LEFT JOIN usuarios u ON u.id_usuario = a.id_usuario_creador
                LEFT JOIN personal p ON p.id_personal = u.id_personal
                WHERE 1 = 1";

        $params = [];
        if (!empty($filters['nivel']) && in_array($filters['nivel'], ['Todos', 'Inicial', 'Primaria', 'Secundaria'], true)) {
            $sql .= " AND a.nivel_destinatario = :nivel";
            $params['nivel'] = $filters['nivel'];
        }
        if (!empty($filters['estado']) && in_array($filters['estado'], ['publicado', 'borrador', 'archivado'], true)) {
            $sql .= " AND a.estado = :estado";
            $params['estado'] = $filters['estado'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (a.titulo LIKE :search OR a.contenido LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY a.id_anuncio DESC";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare("SELECT * FROM anuncios WHERE id_anuncio = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $sql = "INSERT INTO anuncios (titulo, contenido, nivel_destinatario, tipo, fecha_inicio, fecha_fin, id_usuario_creador, estado)
                VALUES (:titulo, :contenido, :nivel_destinatario, :tipo, :fecha_inicio, :fecha_fin, :id_usuario_creador, :estado)";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            'titulo' => $data['titulo'],
            'contenido' => $data['contenido'],
            'nivel_destinatario' => $data['nivel_destinatario'] ?? 'Todos',
            'tipo' => $data['tipo'] ?? 'info',
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
            'id_usuario_creador' => $data['id_usuario_creador'] ?? null,
            'estado' => $data['estado'] ?? 'publicado',
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $sql = "UPDATE anuncios
                SET titulo = :titulo,
                    contenido = :contenido,
                    nivel_destinatario = :nivel_destinatario,
                    tipo = :tipo,
                    fecha_inicio = :fecha_inicio,
                    fecha_fin = :fecha_fin,
                    estado = :estado
                WHERE id_anuncio = :id";
        $stmt = Database::connection()->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'titulo' => $data['titulo'],
            'contenido' => $data['contenido'],
            'nivel_destinatario' => $data['nivel_destinatario'] ?? 'Todos',
            'tipo' => $data['tipo'] ?? 'info',
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
            'estado' => $data['estado'] ?? 'publicado',
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare("DELETE FROM anuncios WHERE id_anuncio = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function toggleStatus(int $id, string $status): bool
    {
        $stmt = Database::connection()->prepare("UPDATE anuncios SET estado = :estado WHERE id_anuncio = :id");
        return $stmt->execute(['id' => $id, 'estado' => $status]);
    }

    /**
     * Get active announcements for a teacher based on their assigned levels and the current date.
     */
    public static function activeForTeacher(int $userId): array
    {
        $courses = TeacherDashboard::assignedCourses($userId);
        $levels = array_values(array_unique(array_filter(array_column($courses, 'nivel'))));

        $sql = "SELECT * FROM anuncios
                WHERE estado = 'publicado'
                  AND CURDATE() >= fecha_inicio
                  AND CURDATE() <= fecha_fin";

        $params = [];
        if (!empty($levels)) {
            $placeholders = [];
            foreach ($levels as $i => $lvl) {
                $p = ":lvl_$i";
                $placeholders[] = $p;
                $params["lvl_$i"] = $lvl;
            }
            $sql .= " AND (nivel_destinatario = 'Todos' OR nivel_destinatario IN (" . implode(',', $placeholders) . "))";
        } else {
            $sql .= " AND nivel_destinatario = 'Todos'";
        }

        $sql .= " ORDER BY id_anuncio DESC";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
