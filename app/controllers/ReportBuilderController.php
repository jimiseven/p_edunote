<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ReportBuilder;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportBuilderController extends Controller
{
    public function index(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $this->view('reportes/index', [
            'title' => 'Lista de Reportes',
            'reportes' => ReportBuilder::all(),
            'stats' => ReportBuilder::getStats(),
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function constructor(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $editId = (int) ($_GET['editar'] ?? 0);
        $reporte = null;
        $columnas = [];
        $filtros = [];

        if ($editId > 0) {
            $reporte = ReportBuilder::find($editId);
            if (!$reporte) {
                flash('error', 'Reporte no encontrado.');
                $this->redirect('/reportes');
            }
            $columnas = array_column($reporte['columnas'], 'campo');
            $filtros = $reporte['filtros'] ?? [];
        }

        $tipoBase = $reporte['tipo_base'] ?? ($_GET['tipo'] ?? 'personal');
        if ($tipoBase === 'info_estudiantil') {
            $tipoBase = 'personal';
        }

        if ($editId === 0 && empty($columnas)) {
            if ($tipoBase === 'personal') {
                $columnas = ['rude', 'nombre_completo', 'genero', 'ci', 'nivel', 'grado', 'paralelo'];
            } else {
                $columnas = ['puesto_ranking', 'nombre_completo', 'genero', 'nivel', 'grado', 'paralelo', 'promedio_general', 'estado_final'];
            }
        }

        $filterFields = ReportBuilder::getFilterableFields();
        $columnAliases = ReportBuilder::getColumnAliases();

        $resultados = null;
        $resultadosCount = 0;
        $mensaje = flash('mensaje_reporte');
        $tabActiva = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = $_POST['accion'] ?? '';
            $tabActiva = $_POST['tab_activa'] ?? null;
            if ($accion === 'generar') {
                $tabActiva = 'tab-reporte';
            }
            $nombre = trim($_POST['nombre_reporte'] ?? '');
            $descripcion = trim($_POST['descripcion_reporte'] ?? '');
            $tipoBase = $_POST['tipo_base'] ?? $tipoBase;
            $filtros = $_POST['filtros'] ?? [];
            $columnas = $_POST['columnas'] ?? [];
            $columnasOrden = $_POST['columnas_orden'] ?? [];

            // Ensure non-empty columns
            if (empty($columnas)) {
                $columnas = ['nombre_completo', 'nivel', 'grado', 'paralelo'];
            }

            // Sort columns by order
            if (!empty($columnas) && !empty($columnasOrden)) {
                $colWithOrder = [];
                foreach ($columnas as $c) {
                    $colWithOrder[$c] = (int) ($columnasOrden[$c] ?? 999);
                }
                asort($colWithOrder);
                $columnas = array_keys($colWithOrder);
            }

            if ($accion === 'guardar') {
                $result = ReportBuilder::save($nombre, $tipoBase, $descripcion, $filtros, $columnas, $columnasOrden, $editId);
                if ($result['success']) {
                    flash('success', 'Reporte ' . ($editId > 0 ? 'actualizado' : 'guardado') . ' exitosamente.');
                    $this->redirect('/reportes');
                } else {
                    $mensaje = '<div class="alert alert-danger shadow-sm">Error: ' . e($result['error']) . '</div>';
                }
            }

            // Generate results, Excel or PDF
            if ($accion === 'generar' || $accion === 'guardar' || $accion === 'excel' || $accion === 'pdf') {
                $query = ReportBuilder::buildSql($filtros, $columnas, $tipoBase);
                $resultados = ReportBuilder::executeQuery($query['sql'], $query['params']);
                $resultadosCount = count($resultados);
                if (!empty($query['columns'])) {
                    $columnas = $query['columns'];
                }
                if (!empty($query['columnAliases'])) {
                    $columnAliases = $query['columnAliases'];
                }

                $tituloReporte = !empty($nombre) ? $nombre : 'Reporte_' . ucfirst($tipoBase) . '_' . date('Ymd_His');

                if ($accion === 'excel') {
                    $this->downloadExcel(
                        $tituloReporte,
                        $descripcion,
                        $columnas,
                        $columnAliases,
                        $resultados,
                        $filtros
                    );
                    exit;
                }

                if ($accion === 'pdf') {
                    $this->downloadPdf(
                        $tituloReporte,
                        $descripcion,
                        $columnas,
                        $columnAliases,
                        $resultados,
                        $filtros
                    );
                    exit;
                }
            }
        } elseif ($editId > 0 && empty($_POST)) {
            // On edit load, generate results from saved config
            $query = ReportBuilder::buildSql($filtros, $columnas, $tipoBase);
            $resultados = ReportBuilder::executeQuery($query['sql'], $query['params']);
            $resultadosCount = count($resultados);
            if (!empty($query['columns'])) {
                $columnas = $query['columns'];
            }
            if (!empty($query['columnAliases'])) {
                $columnAliases = $query['columnAliases'];
            }
        }

        // Compute summary metrics for results if present
        $metricas = $this->computeMetrics($resultados, $columnas);

        $this->view('reportes/constructor', [
            'title' => $editId > 0 ? 'Editar Reporte' : ($tipoBase === 'personal' ? 'Reporte de Información Personal' : 'Reporte Académico'),
            'reporte' => $reporte,
            'editId' => $editId,
            'tipoBase' => $tipoBase,
            'tabActiva' => $tabActiva ?? (($resultados !== null) ? 'tab-reporte' : 'tab-academico'),
            'filterFields' => $filterFields,
            'columnAliases' => $columnAliases,
            'filtros' => $filtros,
            'columnas' => $columnas,
            'resultados' => $resultados,
            'resultadosCount' => $resultadosCount,
            'metricas' => $metricas,
            'mensaje' => $mensaje,
            'niveles' => ReportBuilder::getNiveles(),
            'cursos' => ReportBuilder::getCursos(),
            'paralelos' => ReportBuilder::getParalelos(),
            'materiasDisponibles' => ReportBuilder::getMateriasPorCursos($filtros),
        ]);
    }

    public function ver(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $id = (int) ($_GET['id'] ?? 0);
        $reporte = ReportBuilder::find($id);

        if (!$reporte) {
            flash('error', 'Reporte no encontrado.');
            $this->redirect('/reportes');
        }

        $columnas = array_column($reporte['columnas'], 'campo');
        $query = ReportBuilder::buildSql($reporte['filtros'], $columnas, $reporte['tipo_base']);
        $resultados = ReportBuilder::executeQuery($query['sql'], $query['params']);
        $columnas = $query['columns'] ?? $columnas;
        $columnAliases = $query['columnAliases'] ?? ReportBuilder::getColumnAliases();

        $metricas = $this->computeMetrics($resultados, $columnas);

        $this->view('reportes/ver', [
            'title' => 'Ver Reporte - ' . ($reporte['nombre'] ?: 'Reporte #' . $id),
            'reporte' => $reporte,
            'resultados' => $resultados,
            'columnas' => $columnas,
            'columnAliases' => $columnAliases,
            'metricas' => $metricas,
        ]);
    }

    public function excel(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $id = (int) ($_GET['id'] ?? 0);
        $reporte = ReportBuilder::find($id);

        if (!$reporte) {
            flash('error', 'Reporte no encontrado.');
            $this->redirect('/reportes');
        }

        $columnas = array_column($reporte['columnas'], 'campo');
        $query = ReportBuilder::buildSql($reporte['filtros'], $columnas, $reporte['tipo_base']);
        $resultados = ReportBuilder::executeQuery($query['sql'], $query['params']);
        $columnas = $query['columns'] ?? $columnas;
        $columnAliases = $query['columnAliases'] ?? ReportBuilder::getColumnAliases();

        $titulo = $reporte['nombre'] ?: 'Reporte #' . $id;
        $this->downloadExcel(
            $titulo,
            $reporte['descripcion'] ?? null,
            $columnas,
            $columnAliases,
            $resultados,
            $reporte['filtros'] ?? []
        );
        exit;
    }

    public function pdf(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $id = (int) ($_GET['id'] ?? 0);
        $reporte = ReportBuilder::find($id);

        if (!$reporte) {
            flash('error', 'Reporte no encontrado.');
            $this->redirect('/reportes');
        }

        $columnas = array_column($reporte['columnas'], 'campo');
        $query = ReportBuilder::buildSql($reporte['filtros'], $columnas, $reporte['tipo_base']);
        $resultados = ReportBuilder::executeQuery($query['sql'], $query['params']);
        $columnas = $query['columns'] ?? $columnas;
        $columnAliases = $query['columnAliases'] ?? ReportBuilder::getColumnAliases();

        $titulo = $reporte['nombre'] ?: 'Reporte #' . $id;
        $this->downloadPdf(
            $titulo,
            $reporte['descripcion'] ?? null,
            $columnas,
            $columnAliases,
            $resultados,
            $reporte['filtros'] ?? []
        );
        exit;
    }

    public function duplicate(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            flash('error', 'Identificador de reporte no válido.');
            $this->redirect('/reportes');
        }

        $newId = ReportBuilder::duplicate($id);
        if ($newId) {
            flash('success', 'Reporte duplicado con éxito. Ahora estás editando la nueva copia.');
            $this->redirect('/reportes/constructor?editar=' . $newId);
        } else {
            flash('error', 'No se pudo duplicar el reporte.');
            $this->redirect('/reportes');
        }
    }

    public function delete(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            ReportBuilder::delete($id);
            flash('success', 'Reporte eliminado correctamente.');
        }

        $this->redirect('/reportes');
    }

    private function computeMetrics(?array $resultados, array $columnas): array
    {
        if (empty($resultados)) {
            return [
                'total' => 0,
                'varones' => 0,
                'mujeres' => 0,
                'aprobados' => 0,
                'reprobados' => 0,
                'promedio_general' => null,
            ];
        }

        $total = count($resultados);
        $varones = 0;
        $mujeres = 0;
        $aprobados = 0;
        $reprobados = 0;
        $sumProm = 0.0;
        $countProm = 0;

        $hasGenero = in_array('genero', $columnas, true);
        $hasEstado = in_array('estado_final', $columnas, true);
        $hasPromedio = in_array('promedio_general', $columnas, true);

        foreach ($resultados as $row) {
            if (isset($row['genero'])) {
                $g = strtolower((string)$row['genero']);
                if ($g === 'masculino' || $g === 'm') $varones++;
                elseif ($g === 'femenino' || $g === 'f') $mujeres++;
            }

            if (isset($row['estado_final'])) {
                $ef = strtoupper(trim((string)$row['estado_final']));
                if ($ef === 'APROBADO' || $ef === 'APROVADO') $aprobados++;
                elseif ($ef === 'REPROBADO') $reprobados++;
            } elseif (isset($row['promedio_general']) && is_numeric($row['promedio_general'])) {
                if ((float)$row['promedio_general'] >= 51) $aprobados++;
                elseif ((float)$row['promedio_general'] > 0) $reprobados++;
            }

            if (isset($row['promedio_general']) && is_numeric($row['promedio_general'])) {
                $sumProm += (float)$row['promedio_general'];
                $countProm++;
            }
        }

        return [
            'total' => $total,
            'varones' => $varones,
            'mujeres' => $mujeres,
            'aprobados' => $aprobados,
            'reprobados' => $reprobados,
            'promedio_general' => $countProm > 0 ? round($sumProm / $countProm, 2) : null,
            'has_genero' => $hasGenero,
            'has_estado' => $hasEstado,
            'has_promedio' => $hasPromedio,
        ];
    }

    private function downloadPdf(
        string $titulo,
        ?string $descripcion,
        array $columnas,
        array $columnAliases,
        array $resultados,
        array $filtros = []
    ): void {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Build HTML for Dompdf
        ob_start();
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
            <style>
                @page { margin: 20px 25px; }
                body {
                    font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
                    font-size: 8pt;
                    color: #1e293b;
                }
                .header-table {
                    width: 100%;
                    border-bottom: 2px solid #1e3a8a;
                    padding-bottom: 8px;
                    margin-bottom: 12px;
                }
                .header-title {
                    font-size: 14pt;
                    font-weight: bold;
                    color: #1e3a8a;
                }
                .header-subtitle {
                    font-size: 10pt;
                    font-weight: bold;
                    color: #334155;
                    margin-top: 3px;
                }
                .header-meta {
                    font-size: 7.5pt;
                    color: #64748b;
                    text-align: right;
                }
                table.data-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 5px;
                }
                table.data-table th {
                    background-color: #0f172a;
                    color: #ffffff;
                    font-weight: bold;
                    font-size: 7.5pt;
                    padding: 5px 6px;
                    text-align: left;
                    border: 1px solid #334155;
                }
                table.data-table td {
                    padding: 4px 6px;
                    font-size: 7.5pt;
                    border: 1px solid #cbd5e1;
                    vertical-align: middle;
                }
                table.data-table tr:nth-child(even) {
                    background-color: #f8fafc;
                }
                .badge-aprobado {
                    color: #16a34a;
                    font-weight: bold;
                }
                .badge-reprobado {
                    color: #dc2626;
                    font-weight: bold;
                }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .footer {
                    margin-top: 15px;
                    font-size: 7pt;
                    color: #94a3b8;
                    text-align: right;
                }
            </style>
        </head>
        <body>
            <table class="header-table">
                <tr>
                    <td>
                        <div class="header-title">EDUNOTE &mdash; SISTEMA ACADÉMICO</div>
                        <div class="header-subtitle"><?= htmlspecialchars(strtoupper($titulo), ENT_QUOTES, 'UTF-8') ?></div>
                        <?php if (!empty($descripcion)): ?>
                            <div style="font-size: 8pt; color: #64748b; margin-top: 2px;"><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="header-meta">
                        <div><strong>Fecha de emisión:</strong> <?= date('d/m/Y H:i') ?></div>
                        <div><strong>Total registros:</strong> <?= count($resultados) ?></div>
                    </td>
                </tr>
            </table>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 25px;" class="text-center">#</th>
                        <?php foreach ($columnas as $col): ?>
                            <th><?= htmlspecialchars($columnAliases[$col] ?? $col, ENT_QUOTES, 'UTF-8') ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($resultados as $row): ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <?php foreach ($columnas as $col): ?>
                                <?php
                                $val = $row[$col] ?? '';
                                if ($col === 'fecha_nacimiento' && !empty($val)) {
                                    $val = date('d/m/Y', strtotime((string)$val));
                                }
                                ?>
                                <td>
                                    <?php if ($col === 'estado_final'): ?>
                                        <?php $ef = strtoupper(trim((string)$val)); ?>
                                        <?php if ($ef === 'APROBADO' || $ef === 'APROVADO'): ?>
                                            <span class="badge-aprobado">APROBADO</span>
                                        <?php elseif ($ef === 'REPROBADO'): ?>
                                            <span class="badge-reprobado">REPROBADO</span>
                                        <?php else: ?>
                                            <?= htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?= htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="footer">
                Documento generado automáticamente por Edunote el <?= date('d/m/Y \a \l\a\s H:i') ?> &bull; Página 1
            </div>
        </body>
        </html>
        <?php
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $orientation = count($columnas) > 5 ? 'landscape' : 'portrait';
        $dompdf->setPaper('letter', $orientation);
        $dompdf->render();

        $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $titulo);
        $filename = 'Reporte_' . $safeName . '_' . date('Ymd_His') . '.pdf';

        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }

    private function downloadExcel(
        string $titulo,
        ?string $descripcion,
        array $columnas,
        array $columnAliases,
        array $resultados,
        array $filtros = []
    ): void {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Reporte');

        // Page setup
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_LETTER);

        $rowNum = 1;
        $c = fn(int $col, int $row) => Coordinate::stringFromColumnIndex($col) . $row;
        $totalCols = max(count($columnas) + 1, 4);

        // Header Banner: Institution
        $sheet->setCellValue($c(1, $rowNum), 'EDUNOTE - SISTEMA DE GESTIÓN ACADÉMICA');
        $sheet->mergeCells($c(1, $rowNum) . ':' . $c($totalCols, $rowNum));
        $sheet->getStyle($c(1, $rowNum))->getFont()->setBold(true)->setSize(14)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF1E3A8A'));
        $sheet->getStyle($c(1, $rowNum))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $rowNum++;

        // Report Title
        $sheet->setCellValue($c(1, $rowNum), strtoupper($titulo));
        $sheet->mergeCells($c(1, $rowNum) . ':' . $c($totalCols, $rowNum));
        $sheet->getStyle($c(1, $rowNum))->getFont()->setBold(true)->setSize(12)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0F172A'));
        $rowNum++;

        // Metadata: Date + Description
        $metaText = 'Fecha de emisión: ' . date('d/m/Y H:i') . ' | Total de registros: ' . count($resultados);
        if (!empty($descripcion)) {
            $metaText .= ' | ' . $descripcion;
        }
        $sheet->setCellValue($c(1, $rowNum), $metaText);
        $sheet->mergeCells($c(1, $rowNum) . ':' . $c($totalCols, $rowNum));
        $sheet->getStyle($c(1, $rowNum))->getFont()->setSize(9)->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF64748B'));
        $rowNum += 2;

        // Table Header
        $tableHeaderRow = $rowNum;
        $sheet->setCellValue($c(1, $tableHeaderRow), '#');
        $sheet->getStyle($c(1, $tableHeaderRow))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $colIdx = 2;
        foreach ($columnas as $colKey) {
            $alias = $columnAliases[$colKey] ?? $colKey;
            $sheet->setCellValue($c($colIdx, $tableHeaderRow), $alias);
            $sheet->getStyle($c($colIdx, $tableHeaderRow))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $colIdx++;
        }

        // Style Table Header Row
        $headerRange = $c(1, $tableHeaderRow) . ':' . $c($totalCols, $tableHeaderRow);
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E293B'], // Dark slate
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);
        $sheet->getRowDimension($tableHeaderRow)->setRowHeight(26);

        // Data Rows
        $rowNum++;
        $startDataRow = $rowNum;
        $i = 1;

        foreach ($resultados as $row) {
            $sheet->setCellValue($c(1, $rowNum), $i);
            $sheet->getStyle($c(1, $rowNum))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $colIdx = 2;
            foreach ($columnas as $colKey) {
                $val = $row[$colKey] ?? '';

                if ($colKey === 'fecha_nacimiento' && !empty($val)) {
                    $val = date('d/m/Y', strtotime((string)$val));
                } elseif ($colKey === 'tiene_dificultad') {
                    $val = ((int)$val === 1) ? 'Sí' : 'No';
                }

                $cellCoord = $c($colIdx, $rowNum);
                $sheet->setCellValue($cellCoord, (string)$val);

                // Styling per column type
                if (in_array($colKey, ['promedio_t1', 'promedio_t2', 'promedio_t3', 'promedio_general'], true)) {
                    $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    if (is_numeric($val)) {
                        $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode('#,##0.00');
                        if ((float)$val < 51) {
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFDC2626'));
                        }
                    }
                } elseif ($colKey === 'estado_final') {
                    $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $valUpper = strtoupper(trim((string)$val));
                    if ($valUpper === 'APROBADO' || $valUpper === 'APROVADO') {
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF16A34A'));
                    } elseif ($valUpper === 'REPROBADO') {
                        $sheet->getStyle($cellCoord)->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFDC2626'));
                    }
                } elseif (in_array($colKey, ['genero', 'edad', 'nivel', 'grado', 'paralelo'], true)) {
                    $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $colIdx++;
            }

            // Alternating row background
            if ($i % 2 === 0) {
                $sheet->getStyle($c(1, $rowNum) . ':' . $c($totalCols, $rowNum))->getFill()->applyFromArray([
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F8FAFC'],
                ]);
            }

            $sheet->getRowDimension($rowNum)->setRowHeight(20);
            $rowNum++;
            $i++;
        }

        // Apply Borders to Data Table
        if ($i > 1) {
            $tableDataRange = $c(1, $tableHeaderRow) . ':' . $c($totalCols, $rowNum - 1);
            $sheet->getStyle($tableDataRange)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CBD5E1'],
                    ],
                ],
                'font' => [
                    'size' => 9,
                ],
            ]);
        }

        // Auto-fit column widths
        for ($col = 1; $col <= $totalCols; $col++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
        }

        // Output Excel Stream
        $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $titulo);
        $filename = 'Reporte_' . $safeName . '_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
