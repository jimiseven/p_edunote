<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Student;
use PDOException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StudentController extends Controller
{
    public function index(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $search = trim($_GET['search'] ?? '');
        $this->view('students/index', [
            'title' => 'Listado de Estudiantes',
            'students' => Student::all($search),
            'search' => $search,
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function create(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $this->view('students/create', [
            'title' => 'Registro de Estudiante',
            'courses' => Course::allActive(),
            'error' => flash('error'),
        ]);
    }

    public function store(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $data = $this->validatedData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/estudiantes/create');
        }

        try {
            Student::create($data);
            flash('success', 'Estudiante y responsable registrados correctamente.');
            $this->redirect('/estudiantes');
        } catch (PDOException $exception) {
            flash('error', 'No se pudo registrar. Verifique RUDE, CI de responsable o datos duplicados.');
            $this->redirect('/estudiantes/create');
        }
    }

    public function show(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        $student = Student::find($id);
        if (!$student) {
            flash('error', 'Estudiante no encontrado.');
            $this->redirect('/estudiantes');
        }

        $activeTab = ($_GET['tab'] ?? '') === 'historial' ? 'historial' : 'personal';

        $this->view('students/show', [
            'title' => 'Detalle de Estudiante',
            'student' => $student,
            'academicHistory' => Student::academicHistory($id),
            'activeTab' => $activeTab,
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function historialPdf(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        $gestionFilter = (int) ($_GET['gestion'] ?? 0);

        $student = Student::find($id);
        if (!$student) {
            http_response_code(404);
            exit('Estudiante no encontrado.');
        }

        $academicHistory = Student::academicHistory($id);
        if ($gestionFilter > 0) {
            $academicHistory = array_values(array_filter(
                $academicHistory,
                static fn(array $item) => (int) $item['matricula']['id_gestion'] === $gestionFilter
            ));
        }

        if (empty($academicHistory)) {
            exit('El estudiante no tiene historial académico registrado para generar el PDF.');
        }

        extract([
            'student' => $student,
            'academicHistory' => $academicHistory,
        ], EXTR_SKIP);

        $viewFile = BASE_PATH . '/app/views/students/historial_pdf.php';
        if (!is_file($viewFile)) {
            exit('Vista PDF no encontrada.');
        }

        ob_start();
        require $viewFile;
        $html = ob_get_clean();

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        // Media carta horizontal: 21.6 cm ancho x 14 cm alto (612.28 pt x 396.85 pt)
        $dompdf->setPaper([0, 0, 396.85, 612.28], 'landscape');
        $dompdf->render();

        $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim($student['apellido_paterno'] . '_' . $student['nombres']));
        $filename = 'Historial_Academico_' . ($safeName ?: $id) . '.pdf';
        $dompdf->stream($filename, ['Attachment' => false]);
        exit;
    }

    public function updateDificultades(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_estudiante'] ?? 0);
        if ($id <= 0) {
            flash('error', 'Estudiante no válido.');
            $this->redirect('/estudiantes');
        }

        try {
            Student::updateDificultades($id, $_POST);
            flash('success', 'Información de discapacidad y dificultades actualizada correctamente.');
        } catch (\Throwable $exception) {
            flash('error', 'Error al actualizar la información de discapacidad: ' . $exception->getMessage());
        }

        $this->redirect('/estudiantes/show?id=' . $id);
    }

    public function edit(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        $student = Student::find($id);
        if (!$student) {
            flash('error', 'Estudiante no encontrado.');
            $this->redirect('/estudiantes');
        }

        $this->view('students/edit', [
            'title' => 'Editar Estudiante',
            'student' => $student,
            'courses' => Course::allActive(),
            'error' => flash('error'),
        ]);
    }

    public function update(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_estudiante'] ?? 0);
        $data = $this->validatedData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/estudiantes/edit?id=' . $id);
        }

        try {
            Student::update($id, $data);
            flash('success', 'Estudiante actualizado correctamente.');
            $this->redirect('/estudiantes');
        } catch (PDOException $exception) {
            flash('error', 'No se pudo actualizar. Verifique RUDE, CI de responsable o datos duplicados.');
            $this->redirect('/estudiantes/edit?id=' . $id);
        }
    }

    public function delete(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_estudiante'] ?? 0);
        Student::softDelete($id);
        flash('success', 'Estudiante retirado correctamente.');
        $this->redirect('/estudiantes');
    }

    public function importForm(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $resultJson = flash('import_result');
        $importResult = null;
        if ($resultJson !== null) {
            $decoded = json_decode($resultJson, true);
            if (is_array($decoded)) {
                $importResult = $decoded;
            }
        }

        $selectedMode = flash('old_import_mode') ?: 'por_curso';
        $selectedCourseId = (int) (flash('old_import_curso') ?: 0);
        $selectedDuplicatePolicy = flash('old_import_dup') ?: 'skip';

        $this->view('students/import', [
            'title' => 'Importación Masiva de Estudiantes',
            'courses' => Course::allActive(),
            'selectedMode' => $selectedMode,
            'selectedCourseId' => $selectedCourseId,
            'selectedDuplicatePolicy' => $selectedDuplicatePolicy,
            'importResult' => $importResult,
            'error' => flash('error'),
            'success' => flash('success'),
        ]);
    }

    public function importStore(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $mode = ($_POST['modo_importacion'] ?? 'por_curso') === 'colegio' ? 'colegio' : 'por_curso';
        $courseId = (int) ($_POST['id_curso'] ?? 0);
        $duplicatePolicy = ($_POST['duplicados'] ?? 'skip') === 'update' ? 'update' : 'skip';

        $preserve = static function () use ($mode, $courseId, $duplicatePolicy): void {
            flash('old_import_mode', $mode);
            flash('old_import_curso', (string) $courseId);
            flash('old_import_dup', $duplicatePolicy);
        };

        if ($mode === 'por_curso' && $courseId <= 0) {
            $preserve();
            flash('error', 'Seleccione el curso de destino o cambie al modo Todo el Colegio.');
            $this->redirect('/estudiantes/importar');
        }

        $file = $_FILES['archivo'] ?? null;
        if (!$file || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $preserve();
            flash('error', 'Seleccione un archivo Excel (.xlsx, .xls) o CSV (.csv) válido para importar.');
            $this->redirect('/estudiantes/importar');
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            $preserve();
            flash('error', 'Formato no compatible. Suba un archivo .xlsx, .xls o .csv.');
            $this->redirect('/estudiantes/importar');
        }

        try {
            $parsed = self::parseUploadedSpreadsheet((string) $file['tmp_name'], $ext);
            if (is_string($parsed)) {
                $preserve();
                flash('error', $parsed);
                $this->redirect('/estudiantes/importar');
            }

            if (empty($parsed)) {
                $preserve();
                flash('error', 'El archivo no contiene filas de estudiantes para importar.');
                $this->redirect('/estudiantes/importar');
            }

            $result = Student::importBatch($parsed, $courseId, $mode, $duplicatePolicy);
            $preserve();
            flash('import_result', (string) json_encode($result, JSON_UNESCAPED_UNICODE));

            if ($result['created'] > 0 || $result['updated'] > 0) {
                $parts = [];
                if ($result['created'] > 0) {
                    $parts[] = $result['created'] . ' registrados';
                }
                if ($result['updated'] > 0) {
                    $parts[] = $result['updated'] . ' actualizados';
                }
                if ($result['skipped'] > 0) {
                    $parts[] = $result['skipped'] . ' omitidos';
                }
                if (!empty($result['errors'])) {
                    $parts[] = count($result['errors']) . ' con observaciones';
                }
                flash('success', 'Importación procesada: ' . implode(', ', $parts) . '.');
            } elseif (!empty($result['errors'])) {
                flash('error', 'No se importaron registros. Revise los errores detectados por fila.');
            } else {
                flash('success', 'Proceso completado: todos los registros ya existían (' . $result['skipped'] . ' omitidos).');
            }
        } catch (\Throwable $e) {
            $preserve();
            flash('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }

        $this->redirect('/estudiantes/importar');
    }

    public function downloadTemplate(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $formato = ($_GET['formato'] ?? 'xlsx') === 'csv' ? 'csv' : 'xlsx';
        $modo = ($_GET['modo'] ?? 'colegio') === 'por_curso' ? 'por_curso' : 'colegio';
        $courses = Course::allActive();

        $headers = [
            'rude',
            'nombres',
            'apellido_paterno',
            'apellido_materno',
            'genero',
            'ci',
            'fecha_nacimiento',
        ];
        if ($modo === 'colegio') {
            $headers[] = 'curso';
        }
        $headers = array_merge($headers, [
            'pais',
            'provincia_departamento',
            'resp_nombres',
            'resp_apellido_paterno',
            'resp_apellido_materno',
            'resp_ci',
            'resp_parentesco',
            'resp_celular',
        ]);

        $c1 = $courses[0]['nombre'] ?? 'Inicial 1° A';
        $c2 = $courses[min(4, max(0, count($courses) - 1))]['nombre'] ?? 'Primaria 1° A';

        $sample1 = ['RUDE20260001', 'Ana Lucia', 'Mamani', 'Quispe', 'Femenino', '9012345 LP', '15/03/2015'];
        $sample2 = ['RUDE20260002', 'Mateo', 'Condori', 'Vargas', 'Masculino', '9012346 LP', '22/08/2013'];
        if ($modo === 'colegio') {
            $sample1[] = $c1;
            $sample2[] = $c2;
        }
        $sample1 = array_merge($sample1, ['Bolivia', 'La Paz', 'Rosa', 'Quispe', 'Lima', '4512345 LP', 'Madre', '71234567']);
        $sample2 = array_merge($sample2, ['Bolivia', 'Cochabamba', 'Luis', 'Condori', 'Pari', '4512346 CB', 'Padre', '72345678']);

        if ($formato === 'csv') {
            $filename = 'Plantilla_Estudiantes_' . ($modo === 'colegio' ? 'Colegio' : 'Curso') . '.csv';
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            fputcsv($out, $sample1);
            fputcsv($out, $sample2);
            fclose($out);
            exit;
        }

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Estudiantes');

        $c = static fn(int $col, int $row): string => Coordinate::stringFromColumnIndex($col) . $row;
        $requiredKeys = ['rude', 'nombres', 'apellido_paterno', 'curso'];

        foreach ($headers as $idx => $h) {
            $coord = $c($idx + 1, 1);
            $sheet->setCellValue($coord, $h);
            $isReq = in_array($h, $requiredKeys, true);
            $sheet->getStyle($coord)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $isReq ? '1E3A8A' : '334155']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($idx + 1))->setWidth(max(16, strlen($h) + 5));
        }
        $sheet->getRowDimension(1)->setRowHeight(24);

        foreach ([$sample1, $sample2] as $rIdx => $rowData) {
            $rowNum = $rIdx + 2;
            foreach ($rowData as $cIdx => $val) {
                $sheet->setCellValueExplicit($c($cIdx + 1, $rowNum), (string) $val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
            $sheet->getRowDimension($rowNum)->setRowHeight(19);
        }

        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle("A1:{$lastCol}3")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Sheet 2: Cursos Disponibles
        $refSheet = $spreadsheet->createSheet();
        $refSheet->setTitle('Cursos Disponibles');
        $refHeaders = ['Nivel', 'Grado', 'Paralelo', 'Texto exacto para columna curso'];
        foreach ($refHeaders as $idx => $h) {
            $coord = $c($idx + 1, 1);
            $refSheet->setCellValue($coord, $h);
            $refSheet->getStyle($coord)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        foreach ($courses as $idx => $course) {
            $r = $idx + 2;
            $refSheet->setCellValue("A{$r}", $course['nivel']);
            $refSheet->setCellValue("B{$r}", (int) $course['grado']);
            $refSheet->setCellValue("C{$r}", $course['paralelo']);
            $refSheet->setCellValue("D{$r}", $course['nombre']);
        }
        foreach (['A' => 14, 'B' => 10, 'C' => 12, 'D' => 28] as $col => $w) {
            $refSheet->getColumnDimension($col)->setWidth($w);
        }

        $spreadsheet->setActiveSheetIndex(0);
        $filename = 'Plantilla_Estudiantes_' . ($modo === 'colegio' ? 'Colegio' : 'Curso') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Parses an uploaded CSV/XLSX/XLS file into normalized row dictionaries with Excel row numbers.
     *
     * @return array<int, array{row_num: int, data: array<string, string>}>|string
     */
    public static function parseUploadedSpreadsheet(string $filePath, string $extension): array|string
    {
        if (!is_file($filePath)) {
            return 'No se pudo leer el archivo subido.';
        }

        if ($extension === 'csv') {
            $rawRows = self::readCsvRows($filePath);
        } else {
            $spreadsheet = IOFactory::load($filePath);
            $rawRows = $spreadsheet->getActiveSheet()->toArray(null, true, false, false);
        }

        if (empty($rawRows)) {
            return 'El archivo está vacío.';
        }

        // Locate header row (first non-empty row)
        $headerRowIndex = null;
        $rawHeaders = [];
        foreach ($rawRows as $idx => $row) {
            $nonEmpty = array_filter($row, static fn($v): bool => trim((string) ($v ?? '')) !== '');
            if (!empty($nonEmpty)) {
                $headerRowIndex = $idx;
                $rawHeaders = $row;
                break;
            }
        }

        if ($headerRowIndex === null) {
            return 'No se encontró una fila de encabezados válida en el archivo.';
        }

        $colMap = [];
        foreach ($rawHeaders as $colIdx => $headerText) {
            $canonical = self::mapImportHeader((string) ($headerText ?? ''));
            if ($canonical !== null) {
                $colMap[$colIdx] = $canonical;
            }
        }

        if (!in_array('rude', $colMap, true) || !in_array('nombres', $colMap, true)) {
            return 'El archivo debe incluir al menos las columnas "rude" y "nombres" (descargue la plantilla para ver el formato recomendado).';
        }

        $rows = [];
        foreach ($rawRows as $idx => $rawRow) {
            if ($idx <= $headerRowIndex) {
                continue;
            }

            $assoc = [];
            $hasAnyData = false;
            foreach ($colMap as $colIdx => $fieldKey) {
                $val = trim((string) ($rawRow[$colIdx] ?? ''));
                if ($val !== '') {
                    $hasAnyData = true;
                }
                if (!isset($assoc[$fieldKey]) || $assoc[$fieldKey] === '') {
                    $assoc[$fieldKey] = $val;
                }
            }

            if (!$hasAnyData) {
                continue;
            }

            $rows[] = [
                'row_num' => (int) $idx + 1,
                'data' => $assoc,
            ];
        }

        return $rows;
    }

    /**
     * @return array<int, array<int, string>>
     */
    private static function readCsvRows(string $filePath): array
    {
        $content = (string) file_get_contents($filePath);
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }
        if (!mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252,ISO-8859-1');
        }

        $firstLine = strtok($content, "\r\n") ?: '';
        $commaCount = substr_count($firstLine, ',');
        $semiCount = substr_count($firstLine, ';');
        $tabCount = substr_count($firstLine, "\t");

        $delimiter = ',';
        if ($semiCount > $commaCount && $semiCount >= $tabCount) {
            $delimiter = ';';
        } elseif ($tabCount > $commaCount && $tabCount > $semiCount) {
            $delimiter = "\t";
        }

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $rows = [];
        while (($data = fgetcsv($stream, 0, $delimiter)) !== false) {
            $rows[] = $data;
        }
        fclose($stream);

        return $rows;
    }

    private static function mapImportHeader(string $header): ?string
    {
        $norm = mb_strtolower(trim($header), 'UTF-8');
        $norm = strtr($norm, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ü' => 'u', 'ñ' => 'n', '°' => '', 'º' => '',
        ]);
        $norm = preg_replace('/[^a-z0-9]+/', '_', $norm) ?? '';
        $norm = trim($norm, '_');

        $aliases = [
            'rude' => 'rude',
            'codigo_rude' => 'rude',
            'cod_rude' => 'rude',
            'nombres' => 'nombres',
            'nombre' => 'nombres',
            'nombre_estudiante' => 'nombres',
            'nombres_estudiante' => 'nombres',
            'apellido_paterno' => 'apellido_paterno',
            'paterno' => 'apellido_paterno',
            'primer_apellido' => 'apellido_paterno',
            'ap_paterno' => 'apellido_paterno',
            'apellido_materno' => 'apellido_materno',
            'materno' => 'apellido_materno',
            'segundo_apellido' => 'apellido_materno',
            'ap_materno' => 'apellido_materno',
            'apellidos' => 'apellidos',
            'genero' => 'genero',
            'sexo' => 'genero',
            'ci' => 'ci',
            'cedula' => 'ci',
            'carnet' => 'ci',
            'ci_estudiante' => 'ci',
            'fecha_nacimiento' => 'fecha_nacimiento',
            'fecha_nac' => 'fecha_nacimiento',
            'nacimiento' => 'fecha_nacimiento',
            'f_nacimiento' => 'fecha_nacimiento',
            'pais' => 'pais',
            'provincia_departamento' => 'provincia_departamento',
            'lugar_nacimiento' => 'provincia_departamento',
            'procedencia' => 'provincia_departamento',
            'curso' => 'curso',
            'grado_paralelo' => 'curso',
            'curso_asignado' => 'curso',
            'nivel' => 'nivel',
            'nivel_educativo' => 'nivel',
            'grado' => 'grado',
            'anio_escolaridad' => 'grado',
            'paralelo' => 'paralelo',
            'seccion' => 'paralelo',
            'resp_nombres' => 'resp_nombres',
            'tutor_nombres' => 'resp_nombres',
            'apoderado_nombres' => 'resp_nombres',
            'nombre_tutor' => 'resp_nombres',
            'nombres_tutor' => 'resp_nombres',
            'nombre_responsable' => 'resp_nombres',
            'responsable_nombres' => 'resp_nombres',
            'resp_apellido_paterno' => 'resp_apellido_paterno',
            'tutor_paterno' => 'resp_apellido_paterno',
            'apoderado_paterno' => 'resp_apellido_paterno',
            'responsable_paterno' => 'resp_apellido_paterno',
            'paterno_tutor' => 'resp_apellido_paterno',
            'resp_apellido_materno' => 'resp_apellido_materno',
            'tutor_materno' => 'resp_apellido_materno',
            'apoderado_materno' => 'resp_apellido_materno',
            'responsable_materno' => 'resp_apellido_materno',
            'materno_tutor' => 'resp_apellido_materno',
            'resp_ci' => 'resp_ci',
            'ci_tutor' => 'resp_ci',
            'ci_responsable' => 'resp_ci',
            'tutor_ci' => 'resp_ci',
            'responsable_ci' => 'resp_ci',
            'apoderado_ci' => 'resp_ci',
            'resp_parentesco' => 'resp_parentesco',
            'parentesco' => 'resp_parentesco',
            'parentesco_tutor' => 'resp_parentesco',
            'resp_celular' => 'resp_celular',
            'celular_tutor' => 'resp_celular',
            'telefono_tutor' => 'resp_celular',
            'celular_responsable' => 'resp_celular',
            'celular' => 'resp_celular',
            'resp_direccion' => 'resp_direccion',
            'direccion' => 'resp_direccion',
            'direccion_tutor' => 'resp_direccion',
            'domicilio' => 'resp_direccion',
            'dir_zona' => 'dir_zona',
            'zona' => 'dir_zona',
            'dir_departamento' => 'dir_departamento',
            'departamento' => 'dir_departamento',
            'dir_municipio' => 'dir_municipio',
            'municipio' => 'dir_municipio',
            'dir_celular' => 'dir_celular',
        ];

        return $aliases[$norm] ?? null;
    }

    private function validatedData(): array|string
    {
        $data = [
            'nombres' => trim($_POST['nombres'] ?? ''),
            'apellido_paterno' => trim($_POST['apellido_paterno'] ?? ''),
            'apellido_materno' => trim($_POST['apellido_materno'] ?? ''),
            'genero' => trim($_POST['genero'] ?? ''),
            'rude' => trim($_POST['rude'] ?? ''),
            'ci' => trim($_POST['ci'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
            'pais' => trim($_POST['pais'] ?? 'Bolivia'),
            'provincia_departamento' => trim($_POST['provincia_departamento'] ?? ''),
            'id_curso' => (int) ($_POST['id_curso'] ?? 0),

            'resp_nombres' => trim($_POST['resp_nombres'] ?? ''),
            'resp_apellido_paterno' => trim($_POST['resp_apellido_paterno'] ?? ''),
            'resp_apellido_materno' => trim($_POST['resp_apellido_materno'] ?? ''),
            'resp_ci' => trim($_POST['resp_ci'] ?? ''),
            'resp_fecha_nacimiento' => trim($_POST['resp_fecha_nacimiento'] ?? ''),
            'resp_parentesco' => trim($_POST['resp_parentesco'] ?? ''),
            'resp_grado_instruccion' => trim($_POST['resp_grado_instruccion'] ?? ''),
            'resp_idioma_frecuente' => trim($_POST['resp_idioma_frecuente'] ?? ''),
            'resp_ocupacion' => trim($_POST['resp_ocupacion'] ?? ''),
            'resp_celular' => trim($_POST['resp_celular'] ?? ''),
            'resp_direccion' => trim($_POST['resp_direccion'] ?? ''),
            'resp_vive_con_estudiante' => isset($_POST['resp_vive_con_estudiante']) ? 1 : 0,
            'resp_autorizado_recoger' => isset($_POST['resp_autorizado_recoger']) ? 1 : 0,

            'dir_departamento' => trim($_POST['dir_departamento'] ?? ''),
            'dir_provincia' => trim($_POST['dir_provincia'] ?? ''),
            'dir_municipio' => trim($_POST['dir_municipio'] ?? ''),
            'dir_localidad' => trim($_POST['dir_localidad'] ?? ''),
            'dir_comunidad' => trim($_POST['dir_comunidad'] ?? ''),
            'dir_zona' => trim($_POST['dir_zona'] ?? ''),
            'dir_numero_vivienda' => trim($_POST['dir_numero_vivienda'] ?? ''),
            'dir_telefono' => trim($_POST['dir_telefono'] ?? ''),
            'dir_celular' => trim($_POST['dir_celular'] ?? ''),

            'sal_tiene_seguro' => isset($_POST['sal_tiene_seguro']) ? 1 : 0,
            'sal_acceso_posta' => isset($_POST['sal_acceso_posta']) ? 1 : 0,
            'sal_acceso_centro_salud' => isset($_POST['sal_acceso_centro_salud']) ? 1 : 0,
            'sal_acceso_hospital' => isset($_POST['sal_acceso_hospital']) ? 1 : 0,
            'sal_observacion' => trim($_POST['sal_observacion'] ?? ''),

            'idi_idioma' => trim($_POST['idi_idioma'] ?? ''),
            'idi_cultura' => trim($_POST['idi_cultura'] ?? ''),

            'trans_medio' => trim($_POST['trans_medio'] ?? ''),
            'trans_tiempo_llegada' => trim($_POST['trans_tiempo_llegada'] ?? ''),

            'serv_agua_caneria' => isset($_POST['serv_agua_caneria']) ? 1 : 0,
            'serv_bano' => isset($_POST['serv_bano']) ? 1 : 0,
            'serv_alcantarillado' => isset($_POST['serv_alcantarillado']) ? 1 : 0,
            'serv_internet' => isset($_POST['serv_internet']) ? 1 : 0,
            'serv_energia' => isset($_POST['serv_energia']) ? 1 : 0,
            'serv_recojo_basura' => isset($_POST['serv_recojo_basura']) ? 1 : 0,
            'serv_tipo_vivienda' => trim($_POST['serv_tipo_vivienda'] ?? ''),

            'lab_trabajo' => isset($_POST['lab_trabajo']) ? 1 : 0,
            'lab_meses_trabajo' => isset($_POST['lab_meses_trabajo']) && is_array($_POST['lab_meses_trabajo']) ? implode(',', $_POST['lab_meses_trabajo']) : '',
            'lab_actividad' => trim($_POST['lab_actividad'] ?? ''),
            'lab_turno_manana' => isset($_POST['lab_turno_manana']) ? 1 : 0,
            'lab_turno_tarde' => isset($_POST['lab_turno_tarde']) ? 1 : 0,
            'lab_turno_noche' => isset($_POST['lab_turno_noche']) ? 1 : 0,
            'lab_frecuencia' => trim($_POST['lab_frecuencia'] ?? ''),

            'dif_tiene_dificultad' => isset($_POST['dif_tiene_dificultad']) ? 1 : 0,
            'dif_auditiva' => trim($_POST['dif_auditiva'] ?? 'ninguna'),
            'dif_visual' => trim($_POST['dif_visual'] ?? 'ninguna'),
            'dif_intelectual' => trim($_POST['dif_intelectual'] ?? 'ninguna'),
            'dif_fisico_motora' => trim($_POST['dif_fisico_motora'] ?? 'ninguna'),
            'dif_psiquica_mental' => trim($_POST['dif_psiquica_mental'] ?? 'ninguna'),
            'dif_autista' => trim($_POST['dif_autista'] ?? 'ninguna'),

            'aba_abandono' => isset($_POST['aba_abandono']) ? 1 : 0,
            'aba_motivo' => trim($_POST['aba_motivo'] ?? ''),
            'aba_observacion' => trim($_POST['aba_observacion'] ?? ''),
        ];

        if ($data['nombres'] === '' || $data['apellido_paterno'] === '' || $data['rude'] === '' || $data['ci'] === '' || $data['fecha_nacimiento'] === '' || $data['genero'] === '' || $data['id_curso'] <= 0) {
            return 'Complete todos los campos obligatorios del estudiante.';
        }

        if ($data['resp_nombres'] === '' || $data['resp_apellido_paterno'] === '' || $data['resp_ci'] === '' || $data['resp_parentesco'] === '') {
            return 'Complete todos los campos obligatorios del responsable.';
        }

        return $data;
    }
}
