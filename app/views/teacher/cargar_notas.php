<div class="page-header">
    <div>
        <h1 class="main-title mb-1"><?= e($assignment['materia']) ?></h1>
        <p class="page-subtitle">
            Curso: <?= e($assignment['nivel'] . ' ' . $assignment['grado'] . '° ' . $assignment['paralelo']) ?>
            &mdash; Gestión <?= e($assignment['gestion_nombre'] . ' ' . $assignment['anio']) ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= e(base_url('/docente/dashboard')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Volver a Mis Cursos</span>
        </a>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-success flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span class="flex-grow-1"><?= e($success) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($announcements)): ?>
    <div class="mb-4 d-flex flex-column gap-2" id="teacherAnnouncementsList">
        <?php foreach ($announcements as $anuncio): ?>
            <?php
            $tipoStyle = match($anuncio['tipo']) {
                'warning' => 'background: #fffbeb; border-color: rgba(245, 158, 11, 0.35) !important; color: #b45309;',
                'danger' => 'background: #fef2f2; border-color: rgba(239, 68, 68, 0.35) !important; color: #b91c1c;',
                'success' => 'background: #f0fdf4; border-color: rgba(16, 185, 129, 0.35) !important; color: #15803d;',
                default => 'background: #e0f2fe; border-color: rgba(56, 140, 255, 0.3) !important; color: #0369a1;'
            };
            $badgeNivel = match($anuncio['nivel_destinatario']) {
                'Inicial' => 'badge-subtle-info',
                'Primaria' => 'badge-subtle-primary',
                'Secundaria' => 'badge-subtle-purple',
                default => 'badge-subtle-secondary'
            };
            $annId = (int)$anuncio['id_anuncio'];
            ?>
            <div class="alert alert-dismissible fade show shadow-sm py-2 px-3 d-flex align-items-center justify-content-between rounded-3 border mb-0 announcement-banner"
                 role="alert"
                 id="announcement-banner-cn-<?= $annId ?>"
                 style="<?= $tipoStyle ?>">
                <div class="d-flex align-items-center gap-2 flex-grow-1 me-3">
                    <?php if ($anuncio['nivel_destinatario'] !== 'Todos'): ?>
                        <span class="badge <?= $badgeNivel ?> flex-shrink-0" style="font-size: 0.725rem;">
                            Nivel <?= e($anuncio['nivel_destinatario']) ?>
                        </span>
                    <?php endif; ?>
                    <span class="small fw-medium">
                        <?= e($anuncio['contenido']) ?>
                    </span>
                </div>
                <button type="button" class="btn-close position-static p-2" data-bs-dismiss="alert" aria-label="Cerrar"
                        onclick="sessionStorage.setItem('dismissed_announcement_<?= $annId ?>', '1')"
                        style="font-size: 0.75rem;"></button>
            </div>
            <script>
            (function() {
                if (sessionStorage.getItem('dismissed_announcement_<?= $annId ?>') === '1') {
                    var el = document.getElementById('announcement-banner-cn-<?= $annId ?>');
                    if (el) el.style.display = 'none';
                }
            })();
            </script>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $activeTrimestreIds = $activeTrimestreIds ?? []; ?>
<?php $activeCount = count($activeTrimestreIds); ?>

<?php if ($activeCount === 0): ?>
    <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-warning flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span>No hay trimestres habilitados para carga de notas en esta gestión. Contacte con administración o secretaría.</span>
    </div>
<?php else: ?>
    <div class="alert alert-info border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-info flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
        <span>Trimestres habilitados para carga: <strong><?= e($activeCount) ?></strong>. Solo las columnas activas permiten edición de notas.</span>
    </div>
<?php endif; ?>

<?php if (!$esInicial): ?>
    <button class="btn btn-outline-success btn-sm px-3 rounded-3 shadow-sm d-inline-flex align-items-center gap-2 mb-3" data-bs-toggle="modal" data-bs-target="#modalExcel" <?= $activeCount > 0 ? '' : 'disabled' ?>>
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
        <span>Cargar desde Plantilla Excel</span>
    </button>

    <div class="modal fade" id="modalExcel" tabindex="-1" aria-labelledby="modalExcelLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalExcelLabel">Cargar Notas desde Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?= e(base_url('/docente/notas/store')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_asignacion" value="<?= e($assignment['id_asignacion']) ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Seleccione el Trimestre:</label>
                            <select name="bimestre_excel" class="form-select mb-3" <?= $activeCount > 0 ? '' : 'disabled' ?>>
                                <?php $selectedActive = false; ?>
                                <?php foreach ($trimestres as $t): ?>
                                    <?php $isActive = (int) $t['esta_activo'] === 1; ?>
                                    <option value="<?= e($t['id_trimestre']) ?>" <?= $isActive ? '' : 'disabled' ?> <?= $isActive && !$selectedActive ? 'selected' : '' ?>>
                                        <?= e($t['nombre']) ?><?= $t['esta_activo'] ? '' : ' (no habilitado)' ?>
                                    </option>
                                    <?php if ($isActive) $selectedActive = true; ?>
                                <?php endforeach; ?>
                            </select>
                            <label class="form-label">Pegue aquí la columna de notas:</label>
                            <textarea name="datos_excel" class="form-control font-monospace" rows="6" placeholder="Pegue aquí SOLO la columna de notas desde Excel" <?= $activeCount > 0 ? '' : 'disabled' ?>></textarea>
                            <div class="form-text">Una nota por línea, en el mismo orden que aparecen los estudiantes en la tabla.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="guardar_excel" class="btn btn-primary" <?= $activeCount > 0 ? '' : 'disabled' ?>>Cargar Notas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="table-container card shadow-sm">
    <form method="POST" action="<?= e(base_url('/docente/notas/store')) ?>" id="notasForm">
        <?= csrf_field() ?>
        <input type="hidden" name="id_asignacion" value="<?= e($assignment['id_asignacion']) ?>">

        <div class="table-responsive" style="max-height: 70vh; overflow: auto;">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 10;">
                    <tr>
                        <th style="position: sticky; left: 0; background: #f8f9fa; z-index: 11;">#</th>
                        <th style="position: sticky; left: 40px; background: #f8f9fa; z-index: 11;">Estudiante</th>
                        <?php foreach ($trimestres as $t): ?>
                            <th class="text-center <?= $t['esta_activo'] ? 'bg-primary text-white' : 'bg-secondary text-white' ?>">
                                <?= e($t['nombre']) ?>
                                <?php if (!$t['esta_activo']): ?>
                                    <span class="badge bg-light text-dark ms-1">No habilitado</span>
                                <?php endif; ?>
                            </th>
                        <?php endforeach; ?>
                        <?php if (!$esInicial): ?>
                            <th>Promedio</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $contador = 1; ?>
                    <?php foreach ($students as $student): ?>
                        <?php
                        $notas = [];
                        foreach ($trimestres as $t) {
                            $notas[$t['id_trimestre']] = $existingGrades[$student['id_matricula']][$t['id_trimestre']] ?? '';
                        }
                        ?>
                        <tr>
                            <td style="position: sticky; left: 0; background: #fff; z-index: 1;"><?= $contador++ ?></td>
                            <td style="position: sticky; left: 40px; background: #fff; z-index: 1;">
                                <strong><?= e(trim($student['apellido_paterno'] . ' ' . $student['apellido_materno'] . ' ' . $student['nombres'])) ?></strong>
                            </td>
                            <?php foreach ($trimestres as $t): ?>
                                <td class="text-center">
                                    <?php if ($esInicial): ?>
                                        <textarea name="notas[<?= e($student['id_matricula']) ?>][<?= e($t['id_trimestre']) ?>]"
                                                  class="form-control form-control-sm font-monospace"
                                                  style="min-width: 140px; height: 60px; resize: vertical;"
                                                  <?= $t['esta_activo'] ? '' : 'readonly disabled' ?>
                                                  placeholder="<?= $t['esta_activo'] ? 'Comentario...' : 'No habilitado' ?>"><?= e($notas[$t['id_trimestre']]) ?></textarea>
                                    <?php else: ?>
                                        <input type="number"
                                               name="notas[<?= e($student['id_matricula']) ?>][<?= e($t['id_trimestre']) ?>]"
                                               class="form-control form-control-sm text-center nota-input"
                                               style="width: 80px;"
                                               value="<?= e($notas[$t['id_trimestre']]) ?>"
                                               step="0.01" min="0" max="100"
                                               <?= $t['esta_activo'] ? '' : 'readonly disabled' ?>
                                               oninput="highlightLowGrades(this)">
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <?php if (!$esInicial): ?>
                                <td class="text-center fw-bold promedio">
                                    <?php
                                    $valores = array_filter(array_map(fn($t) => is_numeric($notas[$t['id_trimestre']]) ? (float) $notas[$t['id_trimestre']] : null, $trimestres), fn($v) => $v !== null);
                                    echo count($valores) > 0 ? number_format(array_sum($valores) / count($valores), 2) : '--';
                                    ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between p-3 border-top">
            <a href="<?= e(base_url('/docente/dashboard')) ?>" class="btn btn-secondary">Volver</a>
            <button type="submit" class="btn btn-primary" <?= $activeCount > 0 ? '' : 'disabled' ?>>Guardar Notas</button>
        </div>
    </form>
</div>

<script>
function highlightLowGrades(input) {
    input.style.color = input.value && parseFloat(input.value) < 51 ? '#dc3545' : '';
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.nota-input').forEach(function(input) {
        if (input.value && parseFloat(input.value) < 51) {
            input.style.color = '#dc3545';
        }
    });
});
</script>
