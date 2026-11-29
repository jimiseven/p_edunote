<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Role
{
    public static function allActive(): array
    {
        return Database::connection()
            ->query('SELECT id_rol, nombre, descripcion FROM roles WHERE estado = 1 ORDER BY nombre')
            ->fetchAll();
    }

    /**
     * Maps each institutional role to the exact system areas and permission levels enforced by controllers/sidebar.
     *
     * @return array<string, array{summary: string, badgeClass: string, areas: array<int, array{area: string, access: string, badgeClass: string, detail: string}>, restricted: string[]}>
     */
    public static function accessCatalog(): array
    {
        $fullAdminAreas = [
            [
                'area' => 'Panel Principal y Niveles',
                'access' => 'Acceso total',
                'badgeClass' => 'badge-subtle-success',
                'detail' => 'Dashboard general, Inicial, Primaria, Secundaria y vista de curso.',
            ],
            [
                'area' => 'Estudiantes y Boletines',
                'access' => 'Gestión completa',
                'badgeClass' => 'badge-subtle-primary',
                'detail' => 'Registro, edición, bajas, historial PDF, dificultades y boletines.',
            ],
            [
                'area' => 'Académico',
                'access' => 'Gestión completa',
                'badgeClass' => 'badge-subtle-primary',
                'detail' => 'Cursos, Materias, Materias por Curso, Asignar Docentes, Asesores, Trimestres y Anuncios.',
            ],
            [
                'area' => 'Administración de Usuarios',
                'access' => 'Gestión completa',
                'badgeClass' => 'badge-subtle-primary',
                'detail' => 'Crear, editar, asignar roles y activar o inactivar usuarios.',
            ],
            [
                'area' => 'Reportes',
                'access' => 'Gestión completa',
                'badgeClass' => 'badge-subtle-primary',
                'detail' => 'Panel de reportes, Constructor personalizado y exportación Excel/PDF.',
            ],
            [
                'area' => 'Finanzas',
                'access' => 'Gestión completa',
                'badgeClass' => 'badge-subtle-primary',
                'detail' => 'Actividades, cobros por curso e informes financieros.',
            ],
        ];

        return [
            'Administrador' => [
                'summary' => 'Control total administrativo y académico del sistema.',
                'badgeClass' => 'badge-subtle-primary',
                'areas' => $fullAdminAreas,
                'restricted' => [
                    'Portal Docente (/docente/*): exclusivo del rol Docente para carga directa de notas.',
                ],
            ],
            'Secretaria' => [
                'summary' => 'Gestión operativa completa de estudiantes, área académica, usuarios, reportes y finanzas.',
                'badgeClass' => 'badge-subtle-info',
                'areas' => $fullAdminAreas,
                'restricted' => [
                    'Portal Docente (/docente/*): exclusivo del rol Docente para carga directa de notas.',
                ],
            ],
            'Director' => [
                'summary' => 'Supervisión institucional en modo consulta y administración de anuncios.',
                'badgeClass' => 'badge-subtle-warning',
                'areas' => [
                    [
                        'area' => 'Centralizadores y Niveles',
                        'access' => 'Solo lectura',
                        'badgeClass' => 'badge-subtle-secondary',
                        'detail' => 'Dashboard general y seguimiento de Inicial, Primaria, Secundaria y Ver Curso.',
                    ],
                    [
                        'area' => 'Boletines y Reportes',
                        'access' => 'Solo lectura',
                        'badgeClass' => 'badge-subtle-secondary',
                        'detail' => 'Visualización y exportación Excel/PDF de boletines y reportes guardados.',
                    ],
                    [
                        'area' => 'Asesores de Curso',
                        'access' => 'Solo lectura',
                        'badgeClass' => 'badge-subtle-secondary',
                        'detail' => 'Consulta de asesores asignados por curso y gestión.',
                    ],
                    [
                        'area' => 'Anuncios',
                        'access' => 'Gestión completa',
                        'badgeClass' => 'badge-subtle-primary',
                        'detail' => 'Crear, editar, activar y eliminar comunicados institucionales.',
                    ],
                    [
                        'area' => 'Finanzas',
                        'access' => 'Solo lectura',
                        'badgeClass' => 'badge-subtle-secondary',
                        'detail' => 'Consulta de actividades, recaudación e informes financieros.',
                    ],
                ],
                'restricted' => [
                    'Estudiantes (registro/edición)',
                    'Configuración Académica (Cursos, Materias, Asignaciones, Trimestres)',
                    'Usuarios',
                    'Constructor de Reportes',
                    'Portal Docente',
                ],
            ],
            'Docente' => [
                'summary' => 'Acceso a sus cursos asignados para registro de notas y finanzas si es asesor.',
                'badgeClass' => 'badge-subtle-success',
                'areas' => [
                    [
                        'area' => 'Mis Cursos (/docente/dashboard)',
                        'access' => 'Solo sus cursos',
                        'badgeClass' => 'badge-subtle-info',
                        'detail' => 'Visualización de materias asignadas, nómina de alumnos y estado de carga.',
                    ],
                    [
                        'area' => 'Cargar Notas (/docente/notas)',
                        'access' => 'Solo sus materias',
                        'badgeClass' => 'badge-subtle-success',
                        'detail' => 'Registro y guardado de calificaciones por trimestre en sus asignaciones activas.',
                    ],
                    [
                        'area' => 'Asesoría y Finanzas (/docente/finanzas)',
                        'access' => 'Condicional',
                        'badgeClass' => 'badge-subtle-warning',
                        'detail' => 'Habilitado automáticamente si se le designa como Asesor de Curso.',
                    ],
                ],
                'restricted' => [
                    'Panel Administrativo y Centralizadores',
                    'Estudiantes',
                    'Configuración Académica',
                    'Usuarios',
                    'Reportes globales',
                    'Finanzas institucionales',
                ],
            ],
        ];
    }
}
