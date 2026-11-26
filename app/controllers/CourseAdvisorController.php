<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CourseAdvisor;

class CourseAdvisorController extends Controller
{
    public function index(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $activeGestion = CourseAdvisor::activeGestion();
        $gestiones = CourseAdvisor::allGestiones();
        $selectedGestion = (int) ($_GET['gestion'] ?? ($activeGestion['id_gestion'] ?? ($gestiones[0]['id_gestion'] ?? 0)));

        $filters = [
            'nivel' => trim($_GET['nivel'] ?? ''),
            'estado_asesor' => trim($_GET['estado_asesor'] ?? ''),
            'search' => trim($_GET['search'] ?? ''),
        ];

        $this->view('course_advisors/index', [
            'title' => 'Asesores de Curso',
            'gestiones' => $gestiones,
            'selectedGestion' => $selectedGestion,
            'filters' => $filters,
            'stats' => $selectedGestion > 0 ? CourseAdvisor::summaryStats($selectedGestion) : ['total_cursos' => 0, 'con_asesor' => 0, 'sin_asesor' => 0],
            'courses' => $selectedGestion > 0 ? CourseAdvisor::allForGestion($selectedGestion, $filters) : [],
            'teachers' => $selectedGestion > 0 ? CourseAdvisor::teachersWithStatus($selectedGestion) : [],
            'canManage' => has_role(['Administrador', 'Secretaria']),
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function assign(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $idGestion = (int) ($_POST['id_gestion'] ?? 0);
        $idCurso = (int) ($_POST['id_curso'] ?? 0);
        $idPersonal = (int) ($_POST['id_personal'] ?? 0);
        $observacion = trim($_POST['observacion'] ?? '');

        if ($idGestion <= 0 || $idCurso <= 0 || $idPersonal <= 0) {
            flash('error', 'Seleccione la gestión, el curso y un profesor asesor válido.');
            $this->redirect('/asesores-cursos' . ($idGestion > 0 ? '?gestion=' . $idGestion : ''));
        }

        try {
            CourseAdvisor::assign(
                $idGestion,
                $idCurso,
                $idPersonal,
                $observacion,
                (int) ($_SESSION['user_id'] ?? 0)
            );
            flash('success', 'Profesor asesor asignado correctamente al curso.');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }

        $this->redirect('/asesores-cursos?gestion=' . $idGestion);
    }

    public function unassign(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $idGestion = (int) ($_POST['id_gestion'] ?? 0);
        $idCurso = (int) ($_POST['id_curso'] ?? 0);

        if ($idGestion > 0 && $idCurso > 0) {
            CourseAdvisor::unassign($idGestion, $idCurso);
            flash('success', 'Asignación de asesor retirada del curso.');
        }

        $this->redirect('/asesores-cursos' . ($idGestion > 0 ? '?gestion=' . $idGestion : ''));
    }
}
