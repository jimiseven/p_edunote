<?php
$selectedMode = ($selectedMode ?? 'por_curso') === 'colegio' ? 'colegio' : 'por_curso';
$selectedCourseId = (int) ($selectedCourseId ?? 0);
$selectedDuplicatePolicy = ($selectedDuplicatePolicy ?? 'skip') === 'update' ? 'update' : 'skip';

$coursesByLevel = [];
foreach ($courses as $course) {
    $coursesByLevel[$course['nivel'] ?? 'Otros'][] = $course;
}
?>

<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Importación Masiva de Estudiantes</h1>
        <p class="page-subtitle">Cargue alumnos desde un archivo Excel (.xlsx, .xls) o CSV para un curso específico o todo el colegio.</p>
    </div>
    <a href="<?= e(base_url('/estudiantes')) ?>" class="btn btn-outline-secondary px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        <span>Volver al Listado</span>
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-success flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span class="flex-grow-1"><?= e($success) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($importResult)): ?>
    <div class="card-standard mb-4 overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0">Resultado de la Última Importación</h5>
            <span class="badge badge-subtle-secondary rounded-pill">Total leídas: <?= (int) $importResult['total_rows'] ?> filas</span>
        </div>
        <div class="card-body p-4">
            <div class="row g-3 mb-<?= !empty($importResult['errors']) ? '4' : '0' ?>">
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border bg-success-subtle text-success text-center">
                        <div class="fs-4 fw-bold"><?= (int) $importResult['created'] ?></div>
                        <div class="small fw-semibold">Registrados</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border bg-primary-subtle text-primary text-center">
                        <div class="fs-4 fw-bold"><?= (int) $importResult['updated'] ?></div>
                        <div class="small fw-semibold">Actualizados</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border bg-secondary-subtle text-secondary text-center">
                        <div class="fs-4 fw-bold"><?= (int) $importResult['skipped'] ?></div>
                        <div class="small fw-semibold">Omitidos</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border <?= !empty($importResult['errors']) ? 'bg-danger-subtle text-danger' : 'bg-light text-muted' ?> text-center">
                        <div class="fs-4 fw-bold"><?= count($importResult['errors'] ?? []) ?></div>
                        <div class="small fw-semibold">Con errores</div>
                    </div>
                </div>
            </div>

            <?php if (!empty($importResult['errors'])): ?>
                <div class="small fw-semibold text-danger mb-2">Detalle de filas que requieren revisión:</div>
                <div class="table-responsive" style="max-height: 260px;">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 70px;" class="text-center">Fila</th>
                                <th style="width: 150px;">RUDE</th>
                                <th>Estudiante</th>
                                <th>Observación</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($importResult['errors'] as $err): ?>
                                <tr>
                                    <td class="text-center fw-semibold">#<?= (int) $err['fila'] ?></td>
                                    <td class="font-monospace small"><?= e($err['rude'] !== '' ? $err['rude'] : '—') ?></td>
                                    <td><?= e($err['nombre'] !== '' ? $err['nombre'] : '—') ?></td>
                                    <td class="text-danger small"><?= e($err['motivo']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card-premium">
            <div class="form-card-accent-bar"></div>

            <form method="POST" action="<?= e(base_url('/estudiantes/importar')) ?>" enctype="multipart/form-data" id="studentImportForm">
                <?= csrf_field() ?>

                <div class="p-4">
                    <!-- PASO 1: ALCANCE DE CARGA -->
                    <section class="form-section-panel">
                        <div class="form-section-header">
                            <div class="form-section-icon icon-blue">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark-emphasis">1. Alcance de la Importación</h5>
                                <small class="text-muted">Elija si cargará estudiantes para un solo curso o para varios cursos del colegio.</small>
                            </div>
                        </div>

                        <div class="row g-3 pb-3">
                            <div class="col-md-6">
                                <label class="subject-choice-card h-100 <?= $selectedMode === 'por_curso' ? 'is-selected' : '' ?>" id="cardModeCurso">
                                    <input type="radio" name="modo_importacion" value="por_curso" class="form-check-input mt-1 flex-shrink-0"
                                           <?= $selectedMode === 'por_curso' ? 'checked' : '' ?>>
                                    <div>
                                        <div class="fw-semibold text-dark-emphasis">Un curso específico</div>
                                        <small class="text-muted">Seleccione el curso abajo y todos los alumnos del archivo se matricularán en él.</small>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="subject-choice-card h-100 <?= $selectedMode === 'colegio' ? 'is-selected' : '' ?>" id="cardModeColegio">
                                    <input type="radio" name="modo_importacion" value="colegio" class="form-check-input mt-1 flex-shrink-0"
                                           <?= $selectedMode === 'colegio' ? 'checked' : '' ?>>
                                    <div>
                                        <div class="fw-semibold text-dark-emphasis">Todo el colegio</div>
                                        <small class="text-muted">El archivo indica el curso de cada fila (columna <code>curso</code> o <code>nivel</code>, <code>grado</code>, <code>paralelo</code>).</small>
                                    </div>
                                </label>
                            </div>

                            <div class="col-md-7 <?= $selectedMode === 'colegio' ? 'd-none' : '' ?>" id="courseSelectGroup">
                                <label class="form-label small fw-semibold text-secondary" for="importCourseSelect">
                                    Curso de Destino <span class="text-danger">*</span>
                                </label>
                                <select name="id_curso" id="importCourseSelect" class="form-select" <?= $selectedMode === 'por_curso' ? 'required' : '' ?>>
                                    <option value="">Seleccionar curso...</option>
                                    <?php foreach ($coursesByLevel as $nivel => $levelCourses): ?>
                                        <optgroup label="<?= e($nivel) ?>">
                                            <?php foreach ($levelCourses as $course): ?>
                                                <option value="<?= (int) $course['id_curso'] ?>" <?= $selectedCourseId === (int) $course['id_curso'] ? 'selected' : '' ?>>
                                                    <?= e($course['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="<?= $selectedMode === 'colegio' ? 'col-12' : 'col-md-5' ?>" id="duplicatePolicyCol">
                                <label class="form-label small fw-semibold text-secondary" for="duplicatePolicySelect">
                                    Si el RUDE ya existe
                                </label>
                                <select name="duplicados" id="duplicatePolicySelect" class="form-select">
                                    <option value="skip" <?= $selectedDuplicatePolicy === 'skip' ? 'selected' : '' ?>>Omitir registro existente</option>
                                    <option value="update" <?= $selectedDuplicatePolicy === 'update' ? 'selected' : '' ?>>Actualizar datos y matrícula</option>
                                </select>
                            </div>
                        </div>
                    </section>

                    <!-- PASO 2: ARCHIVO EXCEL / CSV -->
                    <section class="form-section-panel mb-0">
                        <div class="form-section-header">
                            <div class="form-section-icon icon-purple">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><polyline points="9 15 12 12 15 15"></polyline></svg>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark-emphasis">2. Seleccionar Archivo Excel o CSV</h5>
                                <small class="text-muted">Formatos admitidos: <code>.xlsx</code>, <code>.xls</code> y <code>.csv</code> (separado por coma o punto y coma).</small>
                            </div>
                        </div>

                        <div class="row g-3 pb-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-secondary" for="importFileInput">
                                    Archivo de Estudiantes <span class="text-danger">*</span>
                                </label>
                                <input type="file"
                                       name="archivo"
                                       id="importFileInput"
                                       class="form-control"
                                       style="height: auto;"
                                       accept=".xlsx,.xls,.csv"
                                       required>
                                <small class="text-muted d-block mt-1">
                                    La primera fila no vacía debe contener los nombres de las columnas.
                                </small>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="form-footer-action d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= e(base_url('/estudiantes')) ?>" class="btn btn-outline-secondary px-4 py-2 rounded-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary-gradient px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        <span>Importar Estudiantes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- COLUMNA DERECHA: PLANTILLAS Y GUIA -->
    <div class="col-lg-4">
        <div class="card-standard p-4 mb-4">
            <h5 class="fw-bold mb-2">Plantillas de Carga</h5>
            <p class="text-muted small mb-3">Descargue una plantilla lista con ejemplos y la lista exacta de cursos activos del sistema.</p>

            <div class="d-grid gap-2">
                <a href="<?= e(base_url('/estudiantes/plantilla?formato=xlsx&modo=' . $selectedMode)) ?>"
                   id="btnDownloadXlsx"
                   class="btn btn-outline-success d-flex align-items-center justify-content-center gap-2 py-2 rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    <span>Descargar Plantilla Excel (.xlsx)</span>
                </a>
                <a href="<?= e(base_url('/estudiantes/plantilla?formato=csv&modo=' . $selectedMode)) ?>"
                   id="btnDownloadCsv"
                   class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2 py-2 rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    <span>Descargar Plantilla CSV (.csv)</span>
                </a>
            </div>
        </div>

        <div class="card-standard p-4">
            <h6 class="fw-bold mb-2">Columnas Reconocidas</h6>
            <div class="small text-muted mb-2">
                <strong class="text-dark-emphasis">Obligatorias:</strong>
                <code>rude</code>, <code>nombres</code>, <code>apellido_paterno</code> (o <code>apellidos</code>).
            </div>
            <div class="small text-muted mb-2">
                <strong class="text-dark-emphasis">Solo en modo Todo el Colegio:</strong>
                <code>curso</code> (ej: <code>Primaria 1° A</code>) o columnas separadas <code>nivel</code>, <code>grado</code>, <code>paralelo</code>.
            </div>
            <div class="small text-muted mb-0">
                <strong class="text-dark-emphasis">Opcionales:</strong>
                <code>apellido_materno</code>, <code>genero</code> (M/F), <code>ci</code>, <code>fecha_nacimiento</code> (DD/MM/AAAA), <code>pais</code>, <code>provincia_departamento</code>, y datos del tutor: <code>resp_nombres</code>, <code>resp_apellido_paterno</code>, <code>resp_apellido_materno</code>, <code>resp_ci</code>, <code>resp_parentesco</code>, <code>resp_celular</code>.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modeRadios = document.querySelectorAll('input[name="modo_importacion"]');
    var cardCurso = document.getElementById('cardModeCurso');
    var cardColegio = document.getElementById('cardModeColegio');
    var courseGroup = document.getElementById('courseSelectGroup');
    var courseSelect = document.getElementById('importCourseSelect');
    var dupCol = document.getElementById('duplicatePolicyCol');
    var btnXlsx = document.getElementById('btnDownloadXlsx');
    var btnCsv = document.getElementById('btnDownloadCsv');
    var baseXlsx = <?= json_encode(base_url('/estudiantes/plantilla?formato=xlsx&modo=')) ?>;
    var baseCsv = <?= json_encode(base_url('/estudiantes/plantilla?formato=csv&modo=')) ?>;

    function syncMode() {
        var checked = document.querySelector('input[name="modo_importacion"]:checked');
        var mode = checked ? checked.value : 'por_curso';
        var isCourse = (mode === 'por_curso');

        if (cardCurso) cardCurso.classList.toggle('is-selected', isCourse);
        if (cardColegio) cardColegio.classList.toggle('is-selected', !isCourse);
        if (courseGroup) courseGroup.classList.toggle('d-none', !isCourse);
        if (courseSelect) courseSelect.required = isCourse;
        if (dupCol) {
            dupCol.className = isCourse ? 'col-md-5' : 'col-12';
        }
        if (btnXlsx) btnXlsx.href = baseXlsx + mode;
        if (btnCsv) btnCsv.href = baseCsv + mode;
    }

    modeRadios.forEach(function (r) {
        r.addEventListener('change', syncMode);
    });
    syncMode();
});
</script>
