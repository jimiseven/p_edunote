<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CourseView;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CourseViewController extends Controller
{
    public function show(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $idCurso = (int) ($_GET['curso'] ?? 0);
        if ($idCurso <= 0) {
            flash('error', 'Curso no valido.');
            $this->redirect('/dashboard');
        }

        $gestion = CourseView::activeGestion();
        if (!$gestion) {
            flash('error', 'No hay una gestion activa.');
            $this->redirect('/dashboard');
        }

        $course = CourseView::info($idCurso);
        if (!$course) {
            flash('error', 'Curso no encontrado.');
            $this->redirect('/dashboard');
        }

        $esInicial = $course['nivel'] === 'Inicial';
        $gestionId = (int) $gestion['id_gestion'];

        $subjects = CourseView::subjects($idCurso);
        $students = CourseView::students($idCurso, $gestionId);
        $grades = CourseView::grades($idCurso, $gestionId, $esInicial);
        $trimestres = CourseView::trimestres($gestionId);
        $allCourses = CourseView::allCourses();

        // Build prev/next navigation
        $prevCurso = null;
        $nextCurso = null;
        foreach ($allCourses as $i => $c) {
            if ((int) $c['id_curso'] === $idCurso) {
                if ($i > 0) $prevCurso = $allCourses[$i - 1];
                if ($i < count($allCourses) - 1) $nextCurso = $allCourses[$i + 1];
                break;
            }
        }

        $evaluation = !$esInicial
            ? CourseView::evaluateCourseGrades($subjects, $students, $grades, $trimestres)
            : null;

        $this->view('curso/ver', [
            'title' => 'Centralizador - ' . $course['nivel'] . ' ' . $course['grado'] . '° ' . $course['paralelo'],
            'course' => $course,
            'gestion' => $gestion,
            'subjects' => $subjects,
            'students' => $students,
            'grades' => $grades,
            'trimestres' => $trimestres,
            'esInicial' => $esInicial,
            'evaluation' => $evaluation,
            'prevCurso' => $prevCurso,
            'nextCurso' => $nextCurso,
        ]);
    }

    public function excel(): void
    {
        require_any_role(['Administrador', 'Secretaria', 'Director']);

        $idCurso = (int) ($_GET['curso'] ?? 0);
        if ($idCurso <= 0) exit('Curso no valido.');

        $course = CourseView::info($idCurso);
        if (!$course) exit('Curso no encontrado.');

        $gestion = CourseView::activeGestion();
        if (!$gestion) exit('No hay gestion activa.');

        $spreadsheet = self::buildCentralizadorSpreadsheet($course, $gestion);

        $safeNivel = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string) $course['nivel']);
        $safeParalelo = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string) $course['paralelo']);
        $filename = 'Centralizador_' . $safeNivel . '_' . $course['grado'] . '_' . $safeParalelo . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Builds the styled Centralizador spreadsheet for a given course and active academic year.
     */
    public static function buildCentralizadorSpreadsheet(array $course, array $gestion): Spreadsheet
    {
        $idCurso = (int) $course['id_curso'];
        $esInicial = $course['nivel'] === 'Inicial';
        $gestionId = (int) $gestion['id_gestion'];

        $subjects = CourseView::subjects($idCurso);
        $students = CourseView::students($idCurso, $gestionId);
        $grades = CourseView::grades($idCurso, $gestionId, $esInicial);
        $trimestres = CourseView::trimestres($gestionId);
        $evaluation = !$esInicial
            ? CourseView::evaluateCourseGrades($subjects, $students, $grades, $trimestres)
            : null;

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Centralizador');
        $sheet->setShowGridlines(true);

        // Print / page setup
        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_LETTER)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0);

        $c = static fn(int $col, int $row): string => Coordinate::stringFromColumnIndex($col) . $row;

        $startCol = 1;
        $trimCount = max(count($trimestres), 1);
        $lastHeaderCol = $esInicial
            ? ($startCol + 1 + (count($subjects) * $trimCount))
            : ($startCol + 1 + (count($subjects) * 4) + 3);
        $lastHeaderCol = max($lastHeaderCol, 5);

        // --- Row 1: Main Banner ---
        $row = 1;
        $cursoNombre = strtoupper($course['nivel'] . ' ' . $course['grado'] . '° ' . $course['paralelo']);
        $sheet->setCellValue($c(1, $row), 'EDUNOTE · CENTRALIZADOR DE CALIFICACIONES — ' . $cursoNombre);
        $sheet->mergeCells($c(1, $row) . ':' . $c($lastHeaderCol, $row));
        $sheet->getStyle($c(1, $row) . ':' . $c($lastHeaderCol, $row))->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(28);
        $row++;

        // --- Row 2: Metadata ---
        $turnoText = !empty($course['turno']) ? ucfirst((string) $course['turno']) : 'Sin turno';
        $metaText = 'Gestión: ' . $gestion['nombre'] . ' (' . $gestion['anio'] . ')'
            . '  |  Turno: ' . $turnoText
            . '  |  Emitido: ' . date('d/m/Y H:i');
        if (!$esInicial) {
            $metaText .= '  |  Criterio: Reprobado con ≥ 1 materia < 51 (≤ 50)';
        }
        $sheet->setCellValue($c(1, $row), $metaText);
        $sheet->mergeCells($c(1, $row) . ':' . $c($lastHeaderCol, $row));
        $sheet->getStyle($c(1, $row) . ':' . $c($lastHeaderCol, $row))->applyFromArray([
            'font' => ['size' => 9.5, 'italic' => true, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(20);
        $row++;

        // --- Row 3: Summary KPI Bar ---
        if (!$esInicial && $evaluation !== null) {
            $kpiParts = [
                'Materias: ' . $evaluation['total_subjects'],
                'Alumnos: ' . $evaluation['total_students'],
                'Aprobados: ' . $evaluation['aprobados'] . ' (' . $evaluation['porcentaje_aprobacion'] . '%)',
                'Reprobados: ' . $evaluation['reprobados'],
            ];
            if ($evaluation['sin_notas'] > 0) {
                $kpiParts[] = 'Sin notas: ' . $evaluation['sin_notas'];
            }
            if ($evaluation['promedio_curso'] !== null) {
                $kpiParts[] = 'Promedio del Curso: ' . number_format((float) $evaluation['promedio_curso'], 2);
            }
            $kpiText = implode('    |    ', $kpiParts);
        } else {
            $kpiText = 'Campos / Materias: ' . count($subjects) . '    |    Alumnos: ' . count($students) . '    |    Evaluación cualitativa trimestral';
        }
        $sheet->setCellValue($c(1, $row), $kpiText);
        $sheet->mergeCells($c(1, $row) . ':' . $c($lastHeaderCol, $row));
        $sheet->getStyle($c(1, $row) . ':' . $c($lastHeaderCol, $row))->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '1E40AF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BFDBFE']]],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(22);
        $row++;

        // --- Row 4: Spacer ---
        $sheet->getRowDimension($row)->setRowHeight(8);
        $row++;

        // --- Rows 5 & 6: Table Headers ---
        $headerRow1 = $row;
        $headerRow2 = $row + 1;

        $sheet->setCellValue($c(1, $headerRow1), '#');
        $sheet->mergeCells($c(1, $headerRow1) . ':' . $c(1, $headerRow2));

        $sheet->setCellValue($c(2, $headerRow1), 'ESTUDIANTE');
        $sheet->mergeCells($c(2, $headerRow1) . ':' . $c(2, $headerRow2));

        $baseHeaderStyle = [
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ];
        $subHeaderStyle = [
            'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '334155']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $promHeaderStyle = [
            'font' => ['bold' => true, 'size' => 8.5, 'color' => ['rgb' => '78350F']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF3C7']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];

        $sheet->getStyle($c(1, $headerRow1) . ':' . $c(2, $headerRow2))->applyFromArray($baseHeaderStyle);

        $currentCol = 3;
        $subjectGroupEnds = [];
        if ($esInicial) {
            foreach ($subjects as $idx => $sub) {
                $mergeEnd = $currentCol + $trimCount - 1;
                $sheet->setCellValue($c($currentCol, $headerRow1), strtoupper((string) $sub['nombre']));
                if ($mergeEnd > $currentCol) {
                    $sheet->mergeCells($c($currentCol, $headerRow1) . ':' . $c($mergeEnd, $headerRow1));
                }
                $bgRgb = ($idx % 2 === 0) ? '1E293B' : '273549';
                $sheet->getStyle($c($currentCol, $headerRow1) . ':' . $c($mergeEnd, $headerRow1))->applyFromArray(
                    array_replace_recursive($baseHeaderStyle, ['fill' => ['startColor' => ['rgb' => $bgRgb]]])
                );
                foreach ($trimestres as $t) {
                    $sheet->setCellValue($c($currentCol, $headerRow2), 'T' . $t['numero']);
                    $sheet->getStyle($c($currentCol, $headerRow2))->applyFromArray($subHeaderStyle);
                    $currentCol++;
                }
                $subjectGroupEnds[] = $mergeEnd;
            }
        } else {
            foreach ($subjects as $idx => $sub) {
                $groupEnd = $currentCol + 3;
                $subTitle = strtoupper((string) $sub['nombre']);
                if (!empty($sub['es_extra'])) {
                    $subTitle .= ' (EXTRA)';
                } elseif (!empty($sub['es_submateria'])) {
                    $subTitle .= ' (SUB)';
                }
                $sheet->setCellValue($c($currentCol, $headerRow1), $subTitle);
                $sheet->mergeCells($c($currentCol, $headerRow1) . ':' . $c($groupEnd, $headerRow1));

                $bgRgb = ($idx % 2 === 0) ? '1E293B' : '273549';
                $sheet->getStyle($c($currentCol, $headerRow1) . ':' . $c($groupEnd, $headerRow1))->applyFromArray(
                    array_replace_recursive($baseHeaderStyle, ['fill' => ['startColor' => ['rgb' => $bgRgb]]])
                );

                $sheet->setCellValue($c($currentCol, $headerRow2), 'T1');
                $sheet->setCellValue($c($currentCol + 1, $headerRow2), 'T2');
                $sheet->setCellValue($c($currentCol + 2, $headerRow2), 'T3');
                $sheet->setCellValue($c($currentCol + 3, $headerRow2), 'Prom');

                $sheet->getStyle($c($currentCol, $headerRow2) . ':' . $c($currentCol + 2, $headerRow2))->applyFromArray($subHeaderStyle);
                $sheet->getStyle($c($currentCol + 3, $headerRow2))->applyFromArray($promHeaderStyle);

                $subjectGroupEnds[] = $groupEnd;
                $currentCol += 4;
            }

            $pgCol = $currentCol;
            $repCol = $currentCol + 1;
            $estCol = $currentCol + 2;

            $sheet->setCellValue($c($pgCol, $headerRow1), 'P. GENERAL');
            $sheet->mergeCells($c($pgCol, $headerRow1) . ':' . $c($pgCol, $headerRow2));
            $sheet->getStyle($c($pgCol, $headerRow1) . ':' . $c($pgCol, $headerRow2))->applyFromArray(
                array_replace_recursive($baseHeaderStyle, ['fill' => ['startColor' => ['rgb' => '1E3A8A']]])
            );

            $sheet->setCellValue($c($repCol, $headerRow1), "MAT.\nREPROBADAS");
            $sheet->mergeCells($c($repCol, $headerRow1) . ':' . $c($repCol, $headerRow2));
            $sheet->getStyle($c($repCol, $headerRow1) . ':' . $c($repCol, $headerRow2))->applyFromArray($baseHeaderStyle);

            $sheet->setCellValue($c($estCol, $headerRow1), 'ESTADO');
            $sheet->mergeCells($c($estCol, $headerRow1) . ':' . $c($estCol, $headerRow2));
            $sheet->getStyle($c($estCol, $headerRow1) . ':' . $c($estCol, $headerRow2))->applyFromArray($baseHeaderStyle);
        }

        $sheet->getRowDimension($headerRow1)->setRowHeight(30);
        $sheet->getRowDimension($headerRow2)->setRowHeight(20);
        $sheet->getStyle($c(1, $headerRow1) . ':' . $c($lastHeaderCol, $headerRow2))->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color('FF475569'));

        // --- Data Rows ---
        $dataStartRow = $headerRow2 + 1;
        $row = $dataStartRow;
        $contador = 1;
        $maxNameLen = 18;
        $colNumericBuckets = [];

        foreach ($students as $student) {
            $idMat = (int) $student['id_matricula'];
            $nombre = strtoupper(trim($student['apellido_paterno'] . ' ' . $student['apellido_materno'] . ', ' . $student['nombres']));
            $maxNameLen = max($maxNameLen, mb_strlen($nombre, 'UTF-8'));

            $isEvenRow = ($contador % 2 === 0);
            $rowBg = $isEvenRow ? 'F8FAFC' : 'FFFFFF';

            $sheet->setCellValue($c(1, $row), $contador++);
            $sheet->setCellValue($c(2, $row), $nombre);

            $sheet->getStyle($c(1, $row) . ':' . $c($lastHeaderCol, $row))->applyFromArray([
                'font' => ['size' => 9.5, 'color' => ['rgb' => '0F172A']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $rowBg]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle($c(1, $row))->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '475569']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $sheet->getStyle($c(2, $row))->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'indent' => 1],
            ]);

            $currentCol = 3;

            if ($esInicial) {
                foreach ($subjects as $sub) {
                    foreach ($trimestres as $t) {
                        $val = $grades[$idMat][$sub['id_materia']][$t['id_trimestre']] ?? '';
                        $cellCoord = $c($currentCol, $row);
                        $hasVal = trim((string) $val) !== '';
                        $sheet->setCellValue($cellCoord, $hasVal ? $val : '--');
                        $sheet->getStyle($cellCoord)->getAlignment()
                            ->setHorizontal(is_numeric($val) ? Alignment::HORIZONTAL_CENTER : Alignment::HORIZONTAL_LEFT)
                            ->setWrapText(true);
                        if (!$hasVal) {
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new Color('FF94A3B8'));
                        } elseif (is_numeric($val) && (float) $val < 51) {
                            $sheet->getStyle($cellCoord)->getFont()->setBold(true)->setColor(new Color('FFB91C1C'));
                        }
                        $currentCol++;
                    }
                }
                $sheet->getRowDimension($row)->setRowHeight(24);
            } else {
                $stEval = $evaluation['students'][$idMat] ?? null;

                foreach ($subjects as $sub) {
                    $subEval = $stEval['subjects'][(int) $sub['id_materia']] ?? null;
                    $nn = $subEval['trimestres'] ?? [1 => '', 2 => '', 3 => ''];
                    $prom = $subEval['promedio'] ?? null;

                    for ($tNum = 1; $tNum <= 3; $tNum++) {
                        $val = $nn[$tNum];
                        $cellCoord = $c($currentCol, $row);
                        $sheet->getStyle($cellCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                        if (is_numeric($val)) {
                            $numVal = (float) $val;
                            $sheet->setCellValue($cellCoord, $numVal);
                            $sheet->getStyle($cellCoord)->getNumberFormat()->setFormatCode($numVal == (int) $numVal ? '0' : '0.00');
                            $colNumericBuckets[$currentCol][] = $numVal;

                            if ($numVal < 51) {
                                $sheet->getStyle($cellCoord)->applyFromArray([
                                    'font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']],
                                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF2F2']],
                                ]);
                            }
                        } else {
                            $sheet->setCellValue($cellCoord, '--');
                            $sheet->getStyle($cellCoord)->getFont()->setColor(new Color('FF94A3B8'));
                        }
                        $currentCol++;
                    }

                    $promCoord = $c($currentCol, $row);
                    $sheet->getStyle($promCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    if ($prom !== null) {
                        $sheet->setCellValue($promCoord, $prom);
                        $sheet->getStyle($promCoord)->getNumberFormat()->setFormatCode('0.00');
                        $colNumericBuckets[$currentCol][] = $prom;

                        if ($prom < 51) {
                            $sheet->getStyle($promCoord)->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                            ]);
                        } else {
                            $sheet->getStyle($promCoord)->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '15803D']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0FDF4']],
                            ]);
                        }
                    } else {
                        $sheet->setCellValue($promCoord, '--');
                        $sheet->getStyle($promCoord)->applyFromArray([
                            'font' => ['color' => ['rgb' => '94A3B8']],
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFBEB']],
                        ]);
                    }
                    $currentCol++;
                }

                $promGeneral = $stEval['promedio_general'] ?? null;
                $reprobadas = (int) ($stEval['reprobadas'] ?? 0);
                $estado = $stEval['estado'] ?? 'SIN_NOTAS';
                $estadoLabel = match ($estado) {
                    'APROBADO' => 'APROBADO',
                    'REPROBADO' => 'REPROBADO',
                    default => 'SIN NOTAS',
                };

                $pgCoord = $c($currentCol, $row);
                $sheet->getStyle($pgCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                if ($promGeneral !== null) {
                    $sheet->setCellValue($pgCoord, $promGeneral);
                    $sheet->getStyle($pgCoord)->getNumberFormat()->setFormatCode('0.00');
                    $colNumericBuckets[$currentCol][] = $promGeneral;
                    $sheet->getStyle($pgCoord)->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => $promGeneral >= 51 ? '1D4ED8' : 'B91C1C']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $promGeneral >= 51 ? 'EFF6FF' : 'FEE2E2']],
                    ]);
                } else {
                    $sheet->setCellValue($pgCoord, '--');
                    $sheet->getStyle($pgCoord)->getFont()->setColor(new Color('FF94A3B8'));
                }

                $repCoord = $c($currentCol + 1, $row);
                $sheet->setCellValue($repCoord, $estado === 'SIN_NOTAS' ? '--' : $reprobadas);
                $sheet->getStyle($repCoord)->applyFromArray([
                    'font' => ['bold' => $reprobadas > 0, 'color' => ['rgb' => $reprobadas > 0 ? 'B91C1C' : '64748B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $estadoCoord = $c($currentCol + 2, $row);
                $sheet->setCellValue($estadoCoord, $estadoLabel);
                $estadoStyle = match ($estado) {
                    'APROBADO' => ['font' => ['bold' => true, 'color' => ['rgb' => '15803D']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']]],
                    'REPROBADO' => ['font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']]],
                    default => ['font' => ['color' => ['rgb' => '64748B']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']]],
                };
                $sheet->getStyle($estadoCoord)->applyFromArray($estadoStyle);
                $sheet->getStyle($estadoCoord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getRowDimension($row)->setRowHeight(20);
            }

            $row++;
        }

        // --- Footer Row: Course Averages for Regular Courses ---
        $lastTableRow = $row - 1;
        if (!$esInicial && count($students) > 0 && $evaluation !== null) {
            $footerRow = $row;
            $sheet->setCellValue($c(1, $footerRow), 'PROMEDIO DEL CURSO');
            $sheet->mergeCells($c(1, $footerRow) . ':' . $c(2, $footerRow));
            $sheet->getStyle($c(1, $footerRow) . ':' . $c($lastHeaderCol, $footerRow))->applyFromArray([
                'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '0F172A']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle($c(1, $footerRow))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $summaryEndCol = $lastHeaderCol - 2;
            for ($colIdx = 3; $colIdx <= $summaryEndCol; $colIdx++) {
                $bucket = $colNumericBuckets[$colIdx] ?? [];
                $coord = $c($colIdx, $footerRow);
                if (!empty($bucket)) {
                    $avg = round(array_sum($bucket) / count($bucket), 2);
                    $sheet->setCellValue($coord, $avg);
                    $sheet->getStyle($coord)->getNumberFormat()->setFormatCode('0.00');
                    if ($avg < 51) {
                        $sheet->getStyle($coord)->getFont()->setColor(new Color('FFB91C1C'));
                    }
                } else {
                    $sheet->setCellValue($coord, '--');
                }
            }

            $sheet->setCellValue($c($lastHeaderCol - 1, $footerRow), $evaluation['aprobados'] . ' Aprob.');
            $sheet->getStyle($c($lastHeaderCol - 1, $footerRow))->getFont()->setColor(new Color('FF15803D'));
            $sheet->setCellValue($c($lastHeaderCol, $footerRow), $evaluation['reprobados'] . ' Repr.');
            $sheet->getStyle($c($lastHeaderCol, $footerRow))->getFont()->setColor(new Color('FFB91C1C'));
            $sheet->getRowDimension($footerRow)->setRowHeight(22);

            $lastTableRow = $footerRow;
        }

        // --- Table Grid Borders & Group Dividers ---
        if ($lastTableRow >= $headerRow1) {
            $sheet->getStyle($c(1, $headerRow1) . ':' . $c($lastHeaderCol, $lastTableRow))->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->setColor(new Color('FFCBD5E1'));

            // Re-apply dark borders on header cells
            $sheet->getStyle($c(1, $headerRow1) . ':' . $c($lastHeaderCol, $headerRow2))->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->setColor(new Color('FF64748B'));

            // Thick right divider after Estudiante and after each subject block
            $dividerCols = array_merge([2], $subjectGroupEnds);
            foreach ($dividerCols as $dCol) {
                $sheet->getStyle($c($dCol, $headerRow1) . ':' . $c($dCol, $lastTableRow))->getBorders()->getRight()
                    ->setBorderStyle(Border::BORDER_MEDIUM)
                    ->setColor(new Color('FF64748B'));
            }
        }

        // --- Column Widths ---
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth((float) max(28, min(44, $maxNameLen + 4)));

        if ($esInicial) {
            for ($colIdx = 3; $colIdx <= $lastHeaderCol; $colIdx++) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setWidth(20);
            }
        } else {
            $colIdx = 3;
            foreach ($subjects as $sub) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx++))->setWidth(6.5);
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx++))->setWidth(6.5);
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx++))->setWidth(6.5);
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx++))->setWidth(8);
            }
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx++))->setWidth(11.5);
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx++))->setWidth(13);
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setWidth(14);
        }

        // Freeze student column + headers and repeat headers when printing
        $sheet->freezePane('C' . $dataStartRow);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow1, $headerRow2);

        return $spreadsheet;
    }
}
