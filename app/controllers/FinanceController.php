<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Finance;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FinanceController extends Controller
{
    public function index(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $activeGestion = Finance::activeGestion();
        $gestiones = Finance::allGestiones();
        $selectedGestion = (int) ($_GET['gestion'] ?? ($activeGestion['id_gestion'] ?? ($gestiones[0]['id_gestion'] ?? 0)));

        $filters = [
            'id_gestion' => $selectedGestion > 0 ? $selectedGestion : null,
            'estado' => trim($_GET['estado'] ?? ''),
            'id_curso' => (int) ($_GET['curso'] ?? 0),
            'search' => trim($_GET['search'] ?? ''),
        ];

        $tab = ($_GET['tab'] ?? '') === 'informes' ? 'informes' : 'actividades';

        $this->view('finanzas/index', [
            'title' => 'Finanzas y Cobros por Actividad',
            'gestiones' => $gestiones,
            'selectedGestion' => $selectedGestion,
            'courses' => Finance::allActiveCourses(),
            'filters' => $filters,
            'tab' => $tab,
            'overview' => $selectedGestion > 0 ? Finance::overviewStats($selectedGestion) : [
                'total_actividades' => 0,
                'actividades_activas' => 0,
                'total_esperado' => 0,
                'total_recaudado' => 0,
                'saldo_pendiente' => 0,
                'informes_pendientes' => 0,
            ],
            'activities' => Finance::activitiesForAdmin($filters),
            'reports' => Finance::reportsForAdmin([
                'id_gestion' => $selectedGestion > 0 ? $selectedGestion : null,
                'estado_revision' => trim($_GET['estado_revision'] ?? ''),
            ]),
            'estadoRevision' => trim($_GET['estado_revision'] ?? ''),
            'canManage' => has_role(['Administrador', 'Secretaria']),
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function create(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $activeGestion = Finance::activeGestion();
        $this->view('finanzas/create', [
            'title' => 'Nueva Actividad de Cobro',
            'gestiones' => Finance::allGestiones(),
            'activeGestionId' => (int) ($activeGestion['id_gestion'] ?? 0),
            'courses' => Finance::allActiveCourses(),
            'error' => flash('error'),
        ]);
    }

    public function store(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $data = $this->validatedActivityData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/finanzas/create');
        }

        $data['id_usuario_creador'] = (int) ($_SESSION['user_id'] ?? 0);
        $id = Finance::createActivity($data);

        flash('success', 'Actividad de cobro registrada correctamente.');
        $this->redirect('/finanzas/actividad?id=' . $id);
    }

    public function edit(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        $activity = Finance::findActivity($id);
        if (!$activity) {
            flash('error', 'Actividad no encontrada.');
            $this->redirect('/finanzas');
        }

        $this->view('finanzas/edit', [
            'title' => 'Editar Actividad de Cobro',
            'activity' => $activity,
            'gestiones' => Finance::allGestiones(),
            'courses' => Finance::allActiveCourses(),
            'error' => flash('error'),
        ]);
    }

    public function update(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_actividad'] ?? 0);
        if (!Finance::findActivity($id)) {
            flash('error', 'Actividad no encontrada.');
            $this->redirect('/finanzas');
        }

        $data = $this->validatedActivityData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/finanzas/edit?id=' . $id);
        }

        Finance::updateActivity($id, $data);
        flash('success', 'Actividad actualizada correctamente.');
        $this->redirect('/finanzas/actividad?id=' . $id);
    }

    public function status(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_actividad'] ?? 0);
        $estado = trim($_POST['estado'] ?? '');
        if ($id > 0 && in_array($estado, ['activa', 'cerrada', 'anulada'], true)) {
            Finance::setActivityStatus($id, $estado);
            flash('success', 'Estado de la actividad actualizado.');
        }

        $this->redirect('/finanzas');
    }

    public function activity(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $id = (int) ($_GET['id'] ?? 0);
        $activity = Finance::findActivity($id);
        if (!$activity) {
            flash('error', 'Actividad no encontrada.');
            $this->redirect('/finanzas');
        }

        $breakdown = Finance::activityCourseBreakdown($id);
        $selectedCurso = (int) ($_GET['curso'] ?? 0);
        if ($selectedCurso <= 0 && !empty($breakdown)) {
            $selectedCurso = (int) $breakdown[0]['id_curso'];
        }

        $courseInfo = $selectedCurso > 0 ? Finance::findCourse($selectedCurso) : null;
        $payments = ($selectedCurso > 0 && $courseInfo) ? Finance::coursePayments($id, $selectedCurso) : [];
        $courseReport = ($selectedCurso > 0 && $courseInfo) ? Finance::findCourseReport($id, $selectedCurso) : null;
        $scopeIds = Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        $stats = Finance::activityStats(
            $id,
            (int) $activity['id_gestion'],
            $scopeIds,
            (float) $activity['monto_unitario']
        );

        $this->view('finanzas/actividad', [
            'title' => 'Cobros: ' . $activity['titulo'],
            'activity' => $activity,
            'stats' => $stats,
            'breakdown' => $breakdown,
            'selectedCurso' => $selectedCurso,
            'courseInfo' => $courseInfo,
            'payments' => $payments,
            'courseReport' => $courseReport,
            'canManage' => has_role(['Administrador', 'Secretaria']),
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function savePayments(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $idActividad = (int) ($_POST['id_actividad'] ?? 0);
        $idCurso = (int) ($_POST['id_curso'] ?? 0);

        $activity = Finance::findActivity($idActividad);
        if (!$activity) {
            flash('error', 'Actividad no encontrada.');
            $this->redirect('/finanzas');
        }

        try {
            Finance::saveCoursePayments(
                $idActividad,
                $idCurso,
                (int) ($_SESSION['user_id'] ?? 0),
                $_POST['cobros'] ?? []
            );
            flash('success', 'Cobros del curso guardados correctamente.');
        } catch (\Throwable $e) {
            flash('error', 'Error al guardar cobros: ' . $e->getMessage());
        }

        $this->redirect('/finanzas/actividad?id=' . $idActividad . '&curso=' . $idCurso);
    }

    public function reviewReport(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $idInforme = (int) ($_POST['id_informe'] ?? 0);
        $idActividad = (int) ($_POST['id_actividad'] ?? 0);
        $idCurso = (int) ($_POST['id_curso'] ?? 0);
        $estado = trim($_POST['estado_revision'] ?? '');
        $obs = trim($_POST['observacion_admin'] ?? '');

        $report = Finance::findReport($idInforme);
        if (!$report) {
            flash('error', 'Informe no encontrado.');
            $this->redirect('/finanzas');
        }

        try {
            Finance::reviewReport($idInforme, (int) ($_SESSION['user_id'] ?? 0), $estado, $obs);
            flash('success', $estado === 'aprobado' ? 'Informe aprobado correctamente.' : 'Informe marcado con observaciones.');
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }

        $redirectTo = ($idActividad > 0 && $idCurso > 0)
            ? '/finanzas/actividad?id=' . $idActividad . '&curso=' . $idCurso
            : '/finanzas?tab=informes';
        $this->redirect($redirectTo);
    }

    public function pdf(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $id = (int) ($_GET['id'] ?? 0);
        $idCurso = (int) ($_GET['curso'] ?? 0);

        $activity = Finance::findActivity($id);
        if (!$activity) {
            http_response_code(404);
            exit('Actividad no encontrada.');
        }

        $breakdown = Finance::activityCourseBreakdown($id);
        $courseInfo = $idCurso > 0 ? Finance::findCourse($idCurso) : null;
        $payments = ($idCurso > 0 && $courseInfo) ? Finance::coursePayments($id, $idCurso) : [];
        $courseReport = ($idCurso > 0 && $courseInfo) ? Finance::findCourseReport($id, $idCurso) : null;
        $scopeIds = $idCurso > 0
            ? $idCurso
            : Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        $stats = Finance::activityStats(
            $id,
            (int) $activity['id_gestion'],
            $scopeIds,
            (float) $activity['monto_unitario']
        );

        self::streamPdf($activity, $stats, $breakdown, $courseInfo, $payments, $courseReport);
    }

    public static function streamPdf(
        array $activity,
        array $stats,
        array $breakdown,
        ?array $courseInfo,
        array $payments,
        ?array $courseReport
    ): void {
        extract([
            'activity' => $activity,
            'stats' => $stats,
            'breakdown' => $breakdown,
            'courseInfo' => $courseInfo,
            'payments' => $payments,
            'courseReport' => $courseReport,
        ], EXTR_SKIP);

        $viewFile = BASE_PATH . '/app/views/finanzas/pdf.php';
        if (!is_file($viewFile)) {
            exit('Vista PDF no encontrada.');
        }

        ob_start();
        require $viewFile;
        $html = ob_get_clean();

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('letter', 'portrait');
        $dompdf->render();

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]+/', '_', $activity['titulo']);
        $suffix = $courseInfo ? ('_' . $courseInfo['nivel'] . '_' . $courseInfo['grado'] . $courseInfo['paralelo']) : '_General';
        $dompdf->stream('Finanzas_' . $safeTitle . $suffix . '.pdf', ['Attachment' => false]);
        exit;
    }

    public function excel(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $id = (int) ($_GET['id'] ?? 0);
        $idCurso = (int) ($_GET['curso'] ?? 0);

        $activity = Finance::findActivity($id);
        if (!$activity) {
            http_response_code(404);
            exit('Actividad no encontrada.');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $c = static fn(int $col, int $row): string => Coordinate::stringFromColumnIndex($col) . $row;

        $courseInfo = $idCurso > 0 ? Finance::findCourse($idCurso) : null;

        $alcanceLabel = 'Todos los cursos';
        if ($courseInfo) {
            $alcanceLabel = 'Curso: ' . $courseInfo['nivel'] . ' ' . $courseInfo['grado'] . '° ' . $courseInfo['paralelo'];
        } elseif (($activity['alcance'] ?? 'todos') === 'curso' && !empty($activity['cursos'])) {
            $c0 = $activity['cursos'][0];
            $alcanceLabel = 'Curso: ' . $c0['nivel'] . ' ' . $c0['grado'] . '° ' . $c0['paralelo'];
        } elseif (($activity['alcance'] ?? 'todos') === 'varios') {
            $alcanceLabel = count($activity['cursos'] ?? []) . ' cursos seleccionados';
        }

        $sheet->setCellValue('A1', 'REPORTE DE COBROS - ' . mb_strtoupper($activity['titulo']));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E3A8A'));
        $sheet->setCellValue('A2', 'Gestión: ' . $activity['gestion_nombre'] . ' | Monto Unitario: Bs. ' . number_format((float) $activity['monto_unitario'], 2) . ' | ' . $alcanceLabel);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9.5);

        if ($courseInfo) {
            $payments = Finance::coursePayments($id, $idCurso);
            $headers = ['#', 'Estudiante', 'CI', 'RUDE', 'Estado', 'Monto Pagado (Bs.)', 'Método', 'N° Recibo', 'Observación'];
            $rowNum = 4;
            foreach ($headers as $i => $h) {
                $sheet->setCellValue($c($i + 1, $rowNum), $h);
            }
            $sheet->getStyle('A4:I4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E3A8A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $totalRecaudado = 0.0;
            foreach ($payments as $idx => $p) {
                $rowNum++;
                $monto = (float) ($p['monto_pagado'] ?? 0);
                $totalRecaudado += $monto;
                $nombre = trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres']);
                $sheet->setCellValue($c(1, $rowNum), $idx + 1);
                $sheet->setCellValue($c(2, $rowNum), $nombre);
                $sheet->setCellValue($c(3, $rowNum), $p['ci'] ?? '');
                $sheet->setCellValue($c(4, $rowNum), $p['rude'] ?? '');
                $sheet->setCellValue($c(5, $rowNum), ucfirst((string) ($p['pago_estado'] ?? 'pendiente')));
                $sheet->setCellValue($c(6, $rowNum), $monto);
                $sheet->setCellValue($c(7, $rowNum), ucfirst((string) ($p['metodo_pago'] ?? 'efectivo')));
                $sheet->setCellValue($c(8, $rowNum), $p['numero_recibo'] ?? '');
                $sheet->setCellValue($c(9, $rowNum), $p['observacion'] ?? '');
            }
            $rowNum++;
            $sheet->setCellValue($c(5, $rowNum), 'TOTAL RECAUDADO');
            $sheet->setCellValue($c(6, $rowNum), $totalRecaudado);
            $sheet->getStyle("A{$rowNum}:I{$rowNum}")->getFont()->setBold(true);
            $sheet->getStyle("A4:I{$rowNum}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            foreach (range('A', 'I') as $colLetter) {
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }
        } else {
            $breakdown = Finance::activityCourseBreakdown($id);
            $headers = ['#', 'Nivel', 'Curso', 'Estudiantes', 'Pagados', 'Parciales', 'Exentos', 'Pendientes', 'Esperado (Bs.)', 'Recaudado (Bs.)', 'Informe Docente'];
            $rowNum = 4;
            foreach ($headers as $i => $h) {
                $sheet->setCellValue($c($i + 1, $rowNum), $h);
            }
            $sheet->getStyle('A4:K4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E3A8A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $sumEsp = 0.0;
            $sumRec = 0.0;
            foreach ($breakdown as $idx => $b) {
                $rowNum++;
                $sumEsp += (float) $b['monto_esperado'];
                $sumRec += (float) $b['monto_recaudado'];
                $infEstado = $b['informe'] ? ucfirst((string) $b['informe']['estado_revision']) : 'Sin enviar';
                $sheet->setCellValue($c(1, $rowNum), $idx + 1);
                $sheet->setCellValue($c(2, $rowNum), $b['nivel']);
                $sheet->setCellValue($c(3, $rowNum), $b['grado'] . '° ' . $b['paralelo']);
                $sheet->setCellValue($c(4, $rowNum), (int) $b['total_estudiantes']);
                $sheet->setCellValue($c(5, $rowNum), (int) $b['pagados']);
                $sheet->setCellValue($c(6, $rowNum), (int) $b['parciales']);
                $sheet->setCellValue($c(7, $rowNum), (int) $b['exentos']);
                $sheet->setCellValue($c(8, $rowNum), (int) $b['pendientes']);
                $sheet->setCellValue($c(9, $rowNum), (float) $b['monto_esperado']);
                $sheet->setCellValue($c(10, $rowNum), (float) $b['monto_recaudado']);
                $sheet->setCellValue($c(11, $rowNum), $infEstado);
            }
            $rowNum++;
            $sheet->setCellValue($c(8, $rowNum), 'TOTALES');
            $sheet->setCellValue($c(9, $rowNum), $sumEsp);
            $sheet->setCellValue($c(10, $rowNum), $sumRec);
            $sheet->getStyle("A{$rowNum}:K{$rowNum}")->getFont()->setBold(true);
            $sheet->getStyle("A4:K{$rowNum}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            foreach (range('A', 'K') as $colLetter) {
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }
        }

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]+/', '_', $activity['titulo']);
        $filename = 'Finanzas_' . $safeTitle . '_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function validatedActivityData(): array|string
    {
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $idGestion = (int) ($_POST['id_gestion'] ?? 0);
        $alcance = trim($_POST['alcance'] ?? 'todos');
        $idCurso = (int) ($_POST['id_curso'] ?? 0);
        $cursosRaw = $_POST['cursos_ids'] ?? [];
        $cursosIds = is_array($cursosRaw)
            ? array_values(array_unique(array_filter(array_map('intval', $cursosRaw), static fn($v) => $v > 0)))
            : [];

        $montoRaw = str_replace(',', '.', trim((string) ($_POST['monto_unitario'] ?? '0')));
        $fechaAct = trim($_POST['fecha_actividad'] ?? '');
        $fechaLim = trim($_POST['fecha_limite'] ?? '');
        $estado = trim($_POST['estado'] ?? 'activa');

        if ($titulo === '' || $idGestion <= 0) {
            return 'Ingrese el título de la actividad y seleccione una gestión.';
        }
        if (!is_numeric($montoRaw) || (float) $montoRaw < 0) {
            return 'El monto unitario debe ser un número válido mayor o igual a 0.';
        }
        if (!in_array($alcance, ['todos', 'curso', 'varios'], true)) {
            $alcance = 'todos';
        }

        if ($alcance === 'curso') {
            if ($idCurso <= 0) {
                return 'Seleccione el curso destinatario.';
            }
            $cursosIds = [$idCurso];
        } elseif ($alcance === 'varios') {
            if (empty($cursosIds)) {
                return 'Seleccione al menos un curso en el alcance de varios cursos.';
            }
            if (count($cursosIds) === 1) {
                $alcance = 'curso';
                $idCurso = $cursosIds[0];
            } else {
                $idCurso = 0;
            }
        } else {
            $idCurso = 0;
            $cursosIds = [];
        }

        if (!in_array($estado, ['activa', 'cerrada', 'anulada'], true)) {
            $estado = 'activa';
        }

        return [
            'id_gestion' => $idGestion,
            'alcance' => $alcance,
            'id_curso' => $idCurso > 0 ? $idCurso : null,
            'cursos_ids' => $cursosIds,
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'monto_unitario' => round((float) $montoRaw, 2),
            'fecha_actividad' => $fechaAct,
            'fecha_limite' => $fechaLim,
            'estado' => $estado,
        ];
    }
}
