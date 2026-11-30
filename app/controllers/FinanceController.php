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
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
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
        $paymentsByCourse = (!$courseInfo) ? Finance::allCoursesPayments($id) : [];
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

        self::streamPdf($activity, $stats, $breakdown, $courseInfo, $payments, $courseReport, $paymentsByCourse);
    }

    public static function streamPdf(
        array $activity,
        array $stats,
        array $breakdown,
        ?array $courseInfo,
        array $payments,
        ?array $courseReport,
        array $paymentsByCourse = []
    ): void {
        extract([
            'activity' => $activity,
            'stats' => $stats,
            'breakdown' => $breakdown,
            'courseInfo' => $courseInfo,
            'payments' => $payments,
            'courseReport' => $courseReport,
            'paymentsByCourse' => $paymentsByCourse,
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

        $courseInfo = $idCurso > 0 ? Finance::findCourse($idCurso) : null;
        $spreadsheet = self::buildFinanceSpreadsheet($activity, $courseInfo);

        $safeTitle = preg_replace('/[^A-Za-z0-9_-]+/', '_', $activity['titulo']);
        $suffix = $courseInfo
            ? ('_' . $courseInfo['nivel'] . '_' . $courseInfo['grado'] . $courseInfo['paralelo'])
            : '_General';
        $filename = 'Finanzas_' . $safeTitle . $suffix . '_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Builds a Letter-print-ready Excel workbook with course summary and Pagaron/Faltan student breakdowns.
     */
    public static function buildFinanceSpreadsheet(array $activity, ?array $courseInfo = null): Spreadsheet
    {
        $idActividad = (int) $activity['id_actividad'];
        $montoUnitario = (float) $activity['monto_unitario'];

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9.5);

        $alcanceLabel = 'Todos los cursos';
        if ($courseInfo) {
            $alcanceLabel = $courseInfo['nivel'] . ' ' . $courseInfo['grado'] . '° ' . $courseInfo['paralelo'];
        } elseif (($activity['alcance'] ?? 'todos') === 'curso' && !empty($activity['cursos'])) {
            $c0 = $activity['cursos'][0];
            $alcanceLabel = $c0['nivel'] . ' ' . $c0['grado'] . '° ' . $c0['paralelo'];
        } elseif (($activity['alcance'] ?? 'todos') === 'varios') {
            $alcanceLabel = count($activity['cursos'] ?? []) . ' cursos seleccionados';
        }

        if ($courseInfo) {
            $sheet = $spreadsheet->getActiveSheet();
            $sheetTitle = mb_substr($courseInfo['nivel'] . ' ' . $courseInfo['grado'] . '° ' . $courseInfo['paralelo'], 0, 31);
            $sheet->setTitle(preg_replace('/[\\\\\\/\\?\\*\\[\\]:]/', '', $sheetTitle) ?: 'Cobros Curso');
            self::configureLetterPage($sheet, PageSetup::ORIENTATION_PORTRAIT);

            $payments = Finance::coursePayments($idActividad, (int) $courseInfo['id_curso']);
            $courseReport = Finance::findCourseReport($idActividad, (int) $courseInfo['id_curso']);
            $partition = Finance::partitionCoursePayments($payments, $montoUnitario);
            $sum = $partition['summary'];

            $row = self::writeExcelBanner(
                $sheet,
                7,
                'REPORTE DE COBROS POR CURSO — ' . mb_strtoupper((string) $activity['titulo']),
                $activity,
                'Curso: ' . $alcanceLabel
            );

            $pm = $sum['por_metodo'];
            $methodText = 'Arqueo por método:  Efectivo Bs. ' . number_format($pm['efectivo'], 2)
                . '  |  QR Bs. ' . number_format($pm['qr'], 2)
                . '  |  Transf. Bs. ' . number_format($pm['transferencia'], 2)
                . '  |  Otro Bs. ' . number_format($pm['otro'], 2);
            $sheet->setCellValue("A{$row}", $methodText);
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'font' => ['size' => 8.5, 'bold' => true, 'color' => ['rgb' => '1E40AF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
                'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BFDBFE']]],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(19);
            $row += 2;

            $row = self::writeCourseBreakdownBlock(
                $sheet,
                $row,
                $courseInfo,
                $partition,
                $courseReport
            );

            $row++;
            self::writeSignatureRows($sheet, $row, 7);
            self::applyBreakdownWidths($sheet);
            $sheet->getPageSetup()->setPrintArea("A1:G" . ($row + 2));

            return $spreadsheet;
        }

        // --- GENERAL MODE: Sheet 1 (Resumen por Curso) + Sheet 2 (Desglose Pagaron y Faltan) ---
        $breakdown = Finance::activityCourseBreakdown($idActividad);
        $paymentsByCourse = Finance::allCoursesPayments($idActividad);
        $scopeIds = Finance::resolveScopeCourseIds($activity, $activity['cursos'] ?? []);
        $stats = Finance::activityStats($idActividad, (int) $activity['id_gestion'], $scopeIds, $montoUnitario);

        // Compute global payment method totals across all scoped courses
        $globalMethods = ['efectivo' => 0.0, 'qr' => 0.0, 'transferencia' => 0.0, 'otro' => 0.0];
        $partitionsByCourse = [];
        foreach ($breakdown as $b) {
            $cid = (int) $b['id_curso'];
            $part = Finance::partitionCoursePayments($paymentsByCourse[$cid] ?? [], $montoUnitario);
            $partitionsByCourse[$cid] = $part;
            foreach ($globalMethods as $mk => $mv) {
                $globalMethods[$mk] += $part['summary']['por_metodo'][$mk];
            }
        }

        // Sheet 1: Resumen por Curso (Landscape Letter)
        $summarySheet = $spreadsheet->getActiveSheet();
        $summarySheet->setTitle('Resumen por Curso');
        self::configureLetterPage($summarySheet, PageSetup::ORIENTATION_LANDSCAPE);

        $row = self::writeExcelBanner(
            $summarySheet,
            13,
            'REPORTE GENERAL DE COBROS — ' . mb_strtoupper((string) $activity['titulo']),
            $activity,
            'Alcance: ' . $alcanceLabel
        );

        $saldoGlobal = max(0.0, round((float) $stats['monto_esperado'] - (float) $stats['monto_recaudado'], 2));
        $faltanGlobal = (int) $stats['pendientes'] + (int) $stats['parciales'];
        $kpiText = 'Cursos: ' . count($breakdown)
            . '   |   Estudiantes: ' . (int) $stats['total_estudiantes']
            . '   |   Pagaron: ' . (int) $stats['pagados']
            . '   |   Faltan: ' . $faltanGlobal . ' (' . (int) $stats['parciales'] . ' parc., ' . (int) $stats['pendientes'] . ' pend.)'
            . '   |   Exentos: ' . (int) $stats['exentos']
            . '   |   Recaudado: Bs. ' . number_format((float) $stats['monto_recaudado'], 2)
            . '   |   Saldo: Bs. ' . number_format($saldoGlobal, 2)
            . '   |   Avance: ' . $stats['porcentaje'] . '%';
        $summarySheet->setCellValue("A{$row}", $kpiText);
        $summarySheet->mergeCells("A{$row}:M{$row}");
        $summarySheet->getStyle("A{$row}:M{$row}")->applyFromArray([
            'font' => ['size' => 8.8, 'bold' => true, 'color' => ['rgb' => '1E40AF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $summarySheet->getRowDimension($row)->setRowHeight(20);
        $row++;

        $methodGlobalText = 'Arqueo por método:   Efectivo: Bs. ' . number_format($globalMethods['efectivo'], 2)
            . '   |   QR: Bs. ' . number_format($globalMethods['qr'], 2)
            . '   |   Transferencia: Bs. ' . number_format($globalMethods['transferencia'], 2)
            . '   |   Otro: Bs. ' . number_format($globalMethods['otro'], 2);
        $summarySheet->setCellValue("A{$row}", $methodGlobalText);
        $summarySheet->mergeCells("A{$row}:M{$row}");
        $summarySheet->getStyle("A{$row}:M{$row}")->applyFromArray([
            'font' => ['size' => 8.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $summarySheet->getRowDimension($row)->setRowHeight(18);
        $row += 2;

        $headerRow = $row;
        $headers = ['#', 'Nivel', 'Curso', 'Estud.', 'Pagaron', 'Parcial', 'Exentos', 'Faltan', '% Avance', 'Esperado (Bs.)', 'Recaudado (Bs.)', 'Saldo (Bs.)', 'Informe Docente'];
        $c = static fn(int $col, int $r): string => Coordinate::stringFromColumnIndex($col) . $r;
        foreach ($headers as $i => $h) {
            $summarySheet->setCellValue($c($i + 1, $headerRow), $h);
        }
        $summarySheet->getStyle("A{$headerRow}:M{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $summarySheet->getRowDimension($headerRow)->setRowHeight(26);

        $sumEst = 0;
        $sumPag = 0;
        $sumPar = 0;
        $sumExe = 0;
        $sumFal = 0;
        $sumEsp = 0.0;
        $sumRec = 0.0;
        $sumSal = 0.0;

        foreach ($breakdown as $idx => $b) {
            $row++;
            $est = (int) $b['total_estudiantes'];
            $pag = (int) $b['pagados'];
            $par = (int) $b['parciales'];
            $exe = (int) $b['exentos'];
            $fal = (int) $b['pendientes'] + $par;
            $esp = (float) $b['monto_esperado'];
            $rec = (float) $b['monto_recaudado'];
            $sal = max(0.0, round($esp - $rec, 2));
            $pct = (float) $b['porcentaje'];

            $sumEst += $est;
            $sumPag += $pag;
            $sumPar += $par;
            $sumExe += $exe;
            $sumFal += $fal;
            $sumEsp += $esp;
            $sumRec += $rec;
            $sumSal += $sal;

            $infEstado = $b['informe'] ? ucfirst((string) $b['informe']['estado_revision']) : 'Sin enviar';
            $bg = ($idx % 2 === 1) ? 'F8FAFC' : 'FFFFFF';

            $summarySheet->setCellValue($c(1, $row), $idx + 1);
            $summarySheet->setCellValue($c(2, $row), $b['nivel']);
            $summarySheet->setCellValue($c(3, $row), $b['grado'] . '° ' . $b['paralelo']);
            $summarySheet->setCellValue($c(4, $row), $est);
            $summarySheet->setCellValue($c(5, $row), $pag);
            $summarySheet->setCellValue($c(6, $row), $par);
            $summarySheet->setCellValue($c(7, $row), $exe);
            $summarySheet->setCellValue($c(8, $row), $fal);
            $summarySheet->setCellValue($c(9, $row), $pct / 100);
            $summarySheet->setCellValue($c(10, $row), $esp);
            $summarySheet->setCellValue($c(11, $row), $rec);
            $summarySheet->setCellValue($c(12, $row), $sal);
            $summarySheet->setCellValue($c(13, $row), $infEstado);

            $summarySheet->getStyle("A{$row}:M{$row}")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $summarySheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $summarySheet->getStyle("B{$row}:H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $summarySheet->getStyle("I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $summarySheet->getStyle("I{$row}")->getNumberFormat()->setFormatCode('0.0%');
            $summarySheet->getStyle("J{$row}:L{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $summarySheet->getStyle("J{$row}:L{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $summarySheet->getStyle("M{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $summarySheet->getStyle("E{$row}")->getFont()->setBold(true)->setColor(new Color('FF15803D'));
            if ($fal > 0) {
                $summarySheet->getStyle("H{$row}")->getFont()->setBold(true)->setColor(new Color('FFB91C1C'));
                $summarySheet->getStyle("L{$row}")->getFont()->setBold(true)->setColor(new Color('FFB91C1C'));
            }
            $summarySheet->getRowDimension($row)->setRowHeight(19);
        }

        $row++;
        $totalPct = $sumEsp > 0 ? round($sumRec / $sumEsp, 4) : 0.0;
        $summarySheet->setCellValue($c(1, $row), 'TOTALES GENERALES');
        $summarySheet->mergeCells("A{$row}:C{$row}");
        $summarySheet->setCellValue($c(4, $row), $sumEst);
        $summarySheet->setCellValue($c(5, $row), $sumPag);
        $summarySheet->setCellValue($c(6, $row), $sumPar);
        $summarySheet->setCellValue($c(7, $row), $sumExe);
        $summarySheet->setCellValue($c(8, $row), $sumFal);
        $summarySheet->setCellValue($c(9, $row), $totalPct);
        $summarySheet->setCellValue($c(10, $row), $sumEsp);
        $summarySheet->setCellValue($c(11, $row), $sumRec);
        $summarySheet->setCellValue($c(12, $row), $sumSal);
        $summarySheet->setCellValue($c(13, $row), '');

        $summarySheet->getStyle("A{$row}:M{$row}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $summarySheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $summarySheet->getStyle("I{$row}")->getNumberFormat()->setFormatCode('0.0%');
        $summarySheet->getStyle("J{$row}:L{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $summarySheet->getStyle("J{$row}:L{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        $summarySheet->getRowDimension($row)->setRowHeight(22);

        $summarySheet->getStyle("A{$headerRow}:M{$row}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('FFCBD5E1'));

        $sigStart = $row + 2;
        self::writeSignatureRows($summarySheet, $sigStart, 13);

        $summaryWidths = ['A' => 5, 'B' => 12, 'C' => 10, 'D' => 8, 'E' => 9, 'F' => 8, 'G' => 8, 'H' => 8, 'I' => 9, 'J' => 13, 'K' => 13, 'L' => 12, 'M' => 15];
        foreach ($summaryWidths as $colLetter => $w) {
            $summarySheet->getColumnDimension($colLetter)->setWidth($w);
        }
        $summarySheet->freezePane('A' . ($headerRow + 1));
        $summarySheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);
        $summarySheet->getPageSetup()->setPrintArea("A1:M" . ($sigStart + 2));

        // Sheet 2: Desglose Pagaron y Faltan por cada Curso (Portrait Letter, 1 curso por página al imprimir)
        $detailSheet = $spreadsheet->createSheet();
        $detailSheet->setTitle('Desglose Pagaron y Faltan');
        self::configureLetterPage($detailSheet, PageSetup::ORIENTATION_PORTRAIT);

        $dRow = self::writeExcelBanner(
            $detailSheet,
            7,
            'DESGLOSE POR CURSO (PAGARON / FALTAN) — ' . mb_strtoupper((string) $activity['titulo']),
            $activity,
            'Alcance: ' . $alcanceLabel
        );
        $dRow++;

        $totalCourses = count($breakdown);
        foreach ($breakdown as $idx => $b) {
            $cid = (int) $b['id_curso'];
            $dRow = self::writeCourseBreakdownBlock(
                $detailSheet,
                $dRow,
                $b,
                $partitionsByCourse[$cid] ?? Finance::partitionCoursePayments([], $montoUnitario),
                $b['informe'] ?? null
            );

            if ($idx < $totalCourses - 1) {
                $detailSheet->setBreak('A' . ($dRow - 1), Worksheet::BREAK_ROW);
                $dRow++;
            }
        }

        if ($totalCourses === 0) {
            $detailSheet->setCellValue("A{$dRow}", 'No existen cursos participantes registrados para esta actividad.');
            $detailSheet->mergeCells("A{$dRow}:G{$dRow}");
            $dRow++;
        }

        self::applyBreakdownWidths($detailSheet);
        $detailSheet->getPageSetup()->setPrintArea("A1:G" . max($dRow, 6));
        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private static function configureLetterPage(Worksheet $sheet, string $orientation): void
    {
        $sheet->getPageSetup()
            ->setOrientation($orientation)
            ->setPaperSize(PageSetup::PAPERSIZE_LETTER)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getPageMargins()
            ->setTop(0.45)
            ->setBottom(0.45)
            ->setLeft(0.4)
            ->setRight(0.4)
            ->setHeader(0.2)
            ->setFooter(0.2);
    }

    private static function writeExcelBanner(Worksheet $sheet, int $lastCol, string $title, array $activity, string $scopeText): int
    {
        $endCol = Coordinate::stringFromColumnIndex($lastCol);
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells("A1:{$endCol}1");
        $sheet->getStyle("A1:{$endCol}1")->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $meta = 'Gestión: ' . $activity['gestion_nombre'] . ' (' . $activity['anio'] . ')'
            . '  |  Monto Unitario: Bs. ' . number_format((float) $activity['monto_unitario'], 2)
            . '  |  ' . $scopeText
            . (!empty($activity['fecha_limite']) ? '  |  Límite: ' . $activity['fecha_limite'] : '')
            . '  |  Emitido: ' . date('d/m/Y H:i');
        $sheet->setCellValue('A2', $meta);
        $sheet->mergeCells("A2:{$endCol}2");
        $sheet->getStyle("A2:{$endCol}2")->applyFromArray([
            'font' => ['italic' => true, 'size' => 8.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(19);

        return 3;
    }

    private static function writeCourseBreakdownBlock(
        Worksheet $sheet,
        int $row,
        array $course,
        array $partition,
        ?array $courseReport = null
    ): int {
        $sum = $partition['summary'];
        $cursoLabel = mb_strtoupper($course['nivel'] . ' ' . $course['grado'] . '° ' . $course['paralelo']);
        $headerLine = $cursoLabel
            . '   —   Estud.: ' . $sum['total_estudiantes']
            . '   |   Pagaron: ' . $sum['pagados_count']
            . '   |   Faltan: ' . $sum['faltan_count'] . ' (' . $sum['parciales_count'] . ' parc., ' . $sum['pendientes_count'] . ' pend.)'
            . ($sum['exentos_count'] > 0 ? '   |   Exentos: ' . $sum['exentos_count'] : '')
            . '   |   Recaudado: Bs. ' . number_format($sum['monto_recaudado'], 2)
            . '   |   Saldo: Bs. ' . number_format($sum['saldo_pendiente'], 2)
            . '   |   Avance: ' . $sum['porcentaje'] . '%';

        $sheet->setCellValue("A{$row}", $headerLine);
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F172A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1, 'wrapText' => true],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(23);
        $row++;

        if ($courseReport) {
            $docName = $courseReport['docente_nombre'] ?: ($courseReport['docente_username'] ?? '');
            $repLine = 'Informe Docente: ' . ($docName ?: 'Docente')
                . '  |  Estado: ' . ucfirst((string) $courseReport['estado_revision'])
                . (!empty($courseReport['observacion_admin']) ? '  |  Obs.: ' . $courseReport['observacion_admin'] : '');
            $sheet->setCellValue("A{$row}", $repLine);
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'font' => ['size' => 8.5, 'italic' => true, 'color' => ['rgb' => '334155']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(18);
            $row++;
        }

        // --- Lista 1: Quienes Pagaron ---
        $pagados = $partition['pagados'];
        $sheet->setCellValue("A{$row}", 'ESTUDIANTES QUE PAGARON (' . count($pagados) . ')');
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '15803D']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(20);
        $row++;

        $pagHeaders = ['#', 'Estudiante', 'CI', 'Estado', 'Pagado (Bs.)', 'Método / Recibo', 'Fecha / Observación'];
        $pagStart = $row;
        foreach ($pagHeaders as $i => $h) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($i + 1) . $row, $h);
        }
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '14532D']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(19);
        $row++;

        $subPagado = 0.0;
        if (empty($pagados)) {
            $sheet->setCellValue("A{$row}", 'Ningún estudiante ha completado el pago aún.');
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'font' => ['italic' => true, 'size' => 8.5, 'color' => ['rgb' => '64748B']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(18);
            $row++;
        } else {
            foreach ($pagados as $i => $p) {
                $monto = (float) ($p['monto_pagado'] ?? 0);
                $subPagado += $monto;
                $nombre = trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres']);
                $metRec = ucfirst((string) ($p['metodo_pago'] ?? 'efectivo'));
                if (!empty($p['numero_recibo'])) {
                    $metRec .= ' · #' . $p['numero_recibo'];
                }
                $fechaObsParts = [];
                if (!empty($p['fecha_pago'])) {
                    $fechaObsParts[] = date('d/m/Y', strtotime((string) $p['fecha_pago']));
                }
                if (!empty($p['observacion'])) {
                    $fechaObsParts[] = (string) $p['observacion'];
                }

                $bg = ($i % 2 === 1) ? 'F0FDF4' : 'FFFFFF';
                $sheet->setCellValue("A{$row}", $i + 1);
                $sheet->setCellValue("B{$row}", $nombre);
                $sheet->setCellValue("C{$row}", $p['ci'] ?: '—');
                $sheet->setCellValue("D{$row}", 'Pagado');
                $sheet->setCellValue("E{$row}", $monto);
                $sheet->setCellValue("F{$row}", $metRec);
                $sheet->setCellValue("G{$row}", !empty($fechaObsParts) ? implode(' · ', $fechaObsParts) : '—');

                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'font' => ['size' => 8.5],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$row}:D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$row}")->getFont()->setBold(true)->setColor(new Color('FF15803D'));
                $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight(18);
                $row++;
            }
        }

        $sheet->setCellValue("A{$row}", 'SUBTOTAL PAGADOS (' . count($pagados) . ')');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", $subPagado);
        $sheet->mergeCells("F{$row}:G{$row}");
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '14532D']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getRowDimension($row)->setRowHeight(19);
        $sheet->getStyle("A{$pagStart}:G{$row}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('FFCBD5E1'));
        $row += 2;

        // --- Lista 2: Quienes Faltan por Pagar (Pendientes / Parciales) ---
        $faltan = $partition['faltan'];
        $sheet->setCellValue("A{$row}", 'ESTUDIANTES QUE FALTAN POR PAGAR (' . count($faltan) . ')');
        $sheet->mergeCells("A{$row}:G{$row}");
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'B91C1C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(20);
        $row++;

        $falHeaders = ['#', 'Estudiante', 'CI', 'Estado', 'Abonado (Bs.)', 'Saldo (Bs.)', 'Observación'];
        $falStart = $row;
        foreach ($falHeaders as $i => $h) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($i + 1) . $row, $h);
        }
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '7F1D1D']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(19);
        $row++;

        $subAbonado = 0.0;
        $subSaldo = 0.0;
        if (empty($faltan)) {
            $sheet->setCellValue("A{$row}", '¡Todos los estudiantes del curso están al día en sus pagos!');
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '15803D']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDF4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(19);
            $row++;
        } else {
            foreach ($faltan as $i => $p) {
                $abonado = (float) ($p['monto_pagado'] ?? 0);
                $saldo = (float) ($p['saldo_pendiente'] ?? 0);
                $subAbonado += $abonado;
                $subSaldo += $saldo;
                $isParcial = ($p['estado_normalizado'] ?? 'pendiente') === 'parcial';
                $nombre = trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres']);
                $bg = $isParcial ? 'FFFBEB' : (($i % 2 === 1) ? 'FEF2F2' : 'FFFFFF');

                $sheet->setCellValue("A{$row}", $i + 1);
                $sheet->setCellValue("B{$row}", $nombre);
                $sheet->setCellValue("C{$row}", $p['ci'] ?: '—');
                $sheet->setCellValue("D{$row}", $isParcial ? 'Parcial' : 'Pendiente');
                $sheet->setCellValue("E{$row}", $abonado);
                $sheet->setCellValue("F{$row}", $saldo);
                $sheet->setCellValue("G{$row}", !empty($p['observacion']) ? (string) $p['observacion'] : '—');

                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'font' => ['size' => 8.5],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$row}:D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$row}")->getFont()->setBold(true)->setColor(new Color($isParcial ? 'FFB45309' : 'FFB91C1C'));
                $sheet->getStyle("E{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("E{$row}:F{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle("F{$row}")->getFont()->setBold(true)->setColor(new Color('FFB91C1C'));
                $sheet->getRowDimension($row)->setRowHeight(18);
                $row++;
            }
        }

        $sheet->setCellValue("A{$row}", 'TOTAL POR COBRAR (' . count($faltan) . ')');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", $subAbonado);
        $sheet->setCellValue("F{$row}", $subSaldo);
        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '7F1D1D']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("E{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("E{$row}:F{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getRowDimension($row)->setRowHeight(19);
        $sheet->getStyle("A{$falStart}:G{$row}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('FFCBD5E1'));
        $row++;

        // --- Lista 3 (opcional): Exentos ---
        $exentos = $partition['exentos'];
        if (!empty($exentos)) {
            $row++;
            $sheet->setCellValue("A{$row}", 'ESTUDIANTES EXENTOS (' . count($exentos) . ')');
            $sheet->mergeCells("A{$row}:G{$row}");
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '475569']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(18);
            $row++;

            $exStart = $row;
            foreach ($exentos as $i => $p) {
                $nombre = trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres']);
                $sheet->setCellValue("A{$row}", $i + 1);
                $sheet->setCellValue("B{$row}", $nombre);
                $sheet->setCellValue("C{$row}", $p['ci'] ?: '—');
                $sheet->setCellValue("D{$row}", 'Exento');
                $sheet->setCellValue("E{$row}", !empty($p['observacion']) ? (string) $p['observacion'] : 'Exento del pago');
                $sheet->mergeCells("E{$row}:G{$row}");
                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'font' => ['size' => 8.5, 'color' => ['rgb' => '475569']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$row}:D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getRowDimension($row)->setRowHeight(18);
                $row++;
            }
            $sheet->getStyle("A{$exStart}:G" . ($row - 1))->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->setColor(new Color('FFCBD5E1'));
        }

        return $row + 1;
    }

    private static function writeSignatureRows(Worksheet $sheet, int $row, int $lastCol): void
    {
        $c = static fn(int $col, int $r): string => Coordinate::stringFromColumnIndex($col) . $r;
        $sigRow = $row + 2;

        if ($lastCol <= 7) {
            $ranges = [
                [$c(1, $sigRow), $c(2, $sigRow), 'Docente / Asesor de Curso'],
                [$c(3, $sigRow), $c(5, $sigRow), 'Administración / Secretaría'],
                [$c(6, $sigRow), $c(7, $sigRow), 'Director(a)'],
            ];
        } else {
            $ranges = [
                [$c(1, $sigRow), $c(4, $sigRow), 'Docente / Responsable'],
                [$c(5, $sigRow), $c(9, $sigRow), 'Administración / Secretaría'],
                [$c(10, $sigRow), $c($lastCol, $sigRow), 'Director(a)'],
            ];
        }

        foreach ($ranges as [$start, $end, $label]) {
            $sheet->setCellValue($start, $label);
            $sheet->mergeCells("{$start}:{$end}");
            $sheet->getStyle("{$start}:{$end}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '334155']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '475569']]],
            ]);
        }
        $sheet->getRowDimension($sigRow)->setRowHeight(18);
    }

    private static function applyBreakdownWidths(Worksheet $sheet): void
    {
        $widths = ['A' => 5, 'B' => 30, 'C' => 12, 'D' => 12, 'E' => 13, 'F' => 16, 'G' => 20];
        foreach ($widths as $colLetter => $w) {
            $sheet->getColumnDimension($colLetter)->setWidth($w);
        }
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
