<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CourseAdvisor;
use App\Models\Finance;

class TeacherFinanceController extends Controller
{
    private function requireAdvisoryCourse(bool $isHttpRaw = false): array
    {
        require_role('Docente');

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $advisory = CourseAdvisor::findActiveAdvisoryForUser($userId);

        if (!$advisory) {
            if ($isHttpRaw) {
                http_response_code(403);
                exit('Acceso restringido: solo los profesores asesores de curso pueden acceder a Finanzas.');
            }
            flash('error', 'Acceso restringido: el módulo de Finanzas está habilitado únicamente para profesores asesores de curso.');
            $this->redirect('/docente/dashboard');
        }

        return $advisory;
    }

    public function index(): void
    {
        $advisory = $this->requireAdvisoryCourse();
        $idGestion = (int) $advisory['id_gestion'];
        $idCurso = (int) $advisory['id_curso'];

        $items = Finance::teacherAdvisoryActivities($idCurso, $idGestion);

        $totalRecaudado = 0.0;
        $informesEnviados = 0;
        $informesAprobados = 0;
        foreach ($items as $it) {
            $totalRecaudado += (float) $it['stats']['monto_recaudado'];
            if (!empty($it['informe'])) {
                if ($it['informe']['estado_revision'] === 'enviado') {
                    $informesEnviados++;
                } elseif ($it['informe']['estado_revision'] === 'aprobado') {
                    $informesAprobados++;
                }
            }
        }

        $this->view('teacher/finanzas', [
            'title' => 'Finanzas de Asesoría — ' . $advisory['nivel'] . ' ' . $advisory['grado'] . '° ' . $advisory['paralelo'],
            'gestion' => [
                'id_gestion' => $idGestion,
                'nombre' => $advisory['gestion_nombre'],
                'anio' => $advisory['anio'],
            ],
            'advisory' => $advisory,
            'items' => $items,
            'summary' => [
                'total_actividades' => count($items),
                'total_recaudado' => $totalRecaudado,
                'informes_enviados' => $informesEnviados,
                'informes_aprobados' => $informesAprobados,
            ],
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function create(): void
    {
        $advisory = $this->requireAdvisoryCourse();

        $this->view('teacher/finanzas_create', [
            'title' => 'Nueva Actividad de Cobro (' . $advisory['grado'] . '° ' . $advisory['paralelo'] . ')',
            'gestion' => [
                'id_gestion' => (int) $advisory['id_gestion'],
                'nombre' => $advisory['gestion_nombre'],
                'anio' => $advisory['anio'],
            ],
            'advisory' => $advisory,
            'error' => flash('error'),
        ]);
    }

    public function store(): void
    {
        $advisory = $this->requireAdvisoryCourse();
        verify_csrf();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $idGestion = (int) $advisory['id_gestion'];
        $idCurso = (int) $advisory['id_curso'];

        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $montoRaw = str_replace(',', '.', trim((string) ($_POST['monto_unitario'] ?? '0')));
        $fechaAct = trim($_POST['fecha_actividad'] ?? '');
        $fechaLim = trim($_POST['fecha_limite'] ?? '');

        if ($titulo === '') {
            flash('error', 'Ingrese el título de la actividad.');
            $this->redirect('/docente/finanzas/create');
        }
        if (!is_numeric($montoRaw) || (float) $montoRaw < 0) {
            flash('error', 'El monto debe ser un número válido mayor o igual a 0.');
            $this->redirect('/docente/finanzas/create');
        }

        $idActividad = Finance::createActivity([
            'id_gestion' => $idGestion,
            'alcance' => 'curso',
            'id_curso' => $idCurso,
            'cursos_ids' => [$idCurso],
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'monto_unitario' => round((float) $montoRaw, 2),
            'fecha_actividad' => $fechaAct,
            'fecha_limite' => $fechaLim,
            'estado' => 'activa',
            'id_usuario_creador' => $userId,
        ]);

        flash('success', 'Actividad creada para su curso asesorado. Ahora puede registrar los cobros.');
        $this->redirect('/docente/finanzas/cobros?actividad=' . $idActividad . '&curso=' . $idCurso);
    }

    public function payments(): void
    {
        $advisory = $this->requireAdvisoryCourse();
        $idActividad = (int) ($_GET['actividad'] ?? 0);
        $idCurso = (int) ($_GET['curso'] ?? (int) $advisory['id_curso']);

        $activity = Finance::findActivity($idActividad);
        if (!$activity) {
            flash('error', 'Actividad no encontrada.');
            $this->redirect('/docente/finanzas');
        }

        if ($idCurso !== (int) $advisory['id_curso'] || (int) $activity['id_gestion'] !== (int) $advisory['id_gestion']) {
            flash('error', 'Solo puede gestionar cobros de su curso asesorado.');
            $this->redirect('/docente/finanzas');
        }

        $scopeIds = Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        if ($scopeIds !== null && !in_array($idCurso, $scopeIds, true)) {
            flash('error', 'Esta actividad no corresponde a su curso asesorado.');
            $this->redirect('/docente/finanzas');
        }

        $courseInfo = Finance::findCourse($idCurso);
        $payments = Finance::coursePayments($idActividad, $idCurso);
        $stats = Finance::activityStats($idActividad, (int) $activity['id_gestion'], $idCurso, (float) $activity['monto_unitario']);
        $courseReport = Finance::findCourseReport($idActividad, $idCurso);

        $isLocked = ($activity['estado'] !== 'activa') || ($courseReport && $courseReport['estado_revision'] === 'aprobado');

        $this->view('teacher/finanzas_cobros', [
            'title' => 'Cobros: ' . $activity['titulo'],
            'activity' => $activity,
            'courseInfo' => $courseInfo,
            'payments' => $payments,
            'stats' => $stats,
            'courseReport' => $courseReport,
            'isLocked' => $isLocked,
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function savePayments(): void
    {
        $advisory = $this->requireAdvisoryCourse();
        verify_csrf();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $idActividad = (int) ($_POST['id_actividad'] ?? 0);
        $idCurso = (int) ($_POST['id_curso'] ?? 0);

        $activity = Finance::findActivity($idActividad);
        if (!$activity || $idCurso !== (int) $advisory['id_curso'] || (int) $activity['id_gestion'] !== (int) $advisory['id_gestion']) {
            flash('error', 'Acceso no autorizado.');
            $this->redirect('/docente/finanzas');
        }

        $scopeIds = Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        if ($scopeIds !== null && !in_array($idCurso, $scopeIds, true)) {
            flash('error', 'Esta actividad no corresponde a su curso asesorado.');
            $this->redirect('/docente/finanzas');
        }

        $courseReport = Finance::findCourseReport($idActividad, $idCurso);
        if ($activity['estado'] !== 'activa' || ($courseReport && $courseReport['estado_revision'] === 'aprobado')) {
            flash('error', 'No se pueden editar cobros porque la actividad está cerrada o el informe ya fue aprobado.');
            $this->redirect('/docente/finanzas/cobros?actividad=' . $idActividad . '&curso=' . $idCurso);
        }

        try {
            Finance::saveCoursePayments($idActividad, $idCurso, $userId, $_POST['cobros'] ?? []);
            flash('success', 'Cobros guardados correctamente.');
        } catch (\Throwable $e) {
            flash('error', 'Error al guardar: ' . $e->getMessage());
        }

        $this->redirect('/docente/finanzas/cobros?actividad=' . $idActividad . '&curso=' . $idCurso);
    }

    public function submitReport(): void
    {
        $advisory = $this->requireAdvisoryCourse();
        verify_csrf();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $idActividad = (int) ($_POST['id_actividad'] ?? 0);
        $idCurso = (int) ($_POST['id_curso'] ?? 0);
        $detalle = trim($_POST['detalle_docente'] ?? '');

        $activity = Finance::findActivity($idActividad);
        if (!$activity || $idCurso !== (int) $advisory['id_curso'] || (int) $activity['id_gestion'] !== (int) $advisory['id_gestion']) {
            flash('error', 'Acceso no autorizado.');
            $this->redirect('/docente/finanzas');
        }

        $scopeIds = Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        if ($scopeIds !== null && !in_array($idCurso, $scopeIds, true)) {
            flash('error', 'Esta actividad no corresponde a su curso asesorado.');
            $this->redirect('/docente/finanzas');
        }

        try {
            Finance::submitTeacherReport($idActividad, $idCurso, $userId, $detalle);
            flash('success', 'Informe presentado a Administración para su revisión.');
        } catch (\Throwable $e) {
            flash('error', 'No se pudo enviar el informe: ' . $e->getMessage());
        }

        $this->redirect('/docente/finanzas/cobros?actividad=' . $idActividad . '&curso=' . $idCurso);
    }

    public function pdf(): void
    {
        $advisory = $this->requireAdvisoryCourse(true);

        $idActividad = (int) ($_GET['actividad'] ?? 0);
        $idCurso = (int) ($_GET['curso'] ?? (int) $advisory['id_curso']);

        $activity = Finance::findActivity($idActividad);
        if (!$activity || $idCurso !== (int) $advisory['id_curso'] || (int) $activity['id_gestion'] !== (int) $advisory['id_gestion']) {
            http_response_code(403);
            exit('Acceso no autorizado.');
        }

        $scopeIds = Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        if ($scopeIds !== null && !in_array($idCurso, $scopeIds, true)) {
            http_response_code(403);
            exit('Esta actividad no corresponde a su curso asesorado.');
        }

        $courseInfo = Finance::findCourse($idCurso);
        $payments = Finance::coursePayments($idActividad, $idCurso);
        $stats = Finance::activityStats($idActividad, (int) $activity['id_gestion'], $idCurso, (float) $activity['monto_unitario']);
        $courseReport = Finance::findCourseReport($idActividad, $idCurso);
        $breakdown = [];

        FinanceController::streamPdf($activity, $stats, $breakdown, $courseInfo, $payments, $courseReport);
    }
}
