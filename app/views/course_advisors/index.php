<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Asesores de Curso</h1>
        <p class="page-subtitle">Asigne un profesor asesor responsable para cada curso (un asesor solo puede estar asignado a un curso por gestión).</p>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <?= e($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- KPIs -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Total Cursos Activos</div>
                <div class="fs-4 fw-bold"><?= (int) $stats['total_cursos'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-success-subtle text-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Cursos con Asesor</div>
                <div class="fs-4 fw-bold text-success"><?= (int) $stats['con_asesor'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Sin Asesor Asignado</div>
                <div class="fs-4 fw-bold <?= (int) $stats['sin_asesor'] > 0 ? 'text-warning' : '' ?>"><?= (int) $stats['sin_asesor'] ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="search-filter-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(base_url('/asesores-cursos')) ?>" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="gestion" class="form-select">
                    <?php foreach ($gestiones as $g): ?>
                        <option value="<?= e($g['id_gestion']) ?>" <?= (int) $g['id_gestion'] === (int) $selectedGestion ? 'selected' : '' ?>>
                            <?= e($g['nombre']) ?> (<?= e($g['anio']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="nivel" class="form-select">
                    <option value="">Todos los niveles</option>
                    <?php foreach (['Inicial', 'Primaria', 'Secundaria'] as $niv): ?>
                        <option value="<?= e($niv) ?>" <?= ($filters['nivel'] ?? '') === $niv ? 'selected' : '' ?>><?= e($niv) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="estado_asesor" class="form-select">
                    <option value="">Todos</option>
                    <option value="asignado" <?= ($filters['estado_asesor'] ?? '') === 'asignado' ? 'selected' : '' ?>>Con asesor</option>
                    <option value="pendiente" <?= ($filters['estado_asesor'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Sin asesor</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Buscar curso o profesor..." value="<?= e($filters['search'] ?? '') ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn-search-primary">
                    <span>Filtrar</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Listado de cursos y su asesor -->
<div class="card-standard overflow-hidden">
    <?php if (empty($courses)): ?>
        <div class="text-center py-5 text-muted">
            <div class="fw-medium">No se encontraron cursos con los filtros seleccionados</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nivel</th>
                        <th>Curso</th>
                        <th class="text-center">Estudiantes</th>
                        <th>Profesor Asesor</th>
                        <th>Observación</th>
                        <?php if ($canManage): ?>
                            <th class="text-end">Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $c): ?>
                        <?php
                        $cursoLabel = $c['nivel'] . ' ' . $c['grado'] . '° ' . $c['paralelo'];
                        $hasAdvisor = !empty($c['id_personal']);
                        $advisorName = $hasAdvisor ? trim($c['asesor_apellidos'] . ', ' . $c['asesor_nombres']) : '';
                        $nivelBadge = match ($c['nivel']) {
                            'Inicial' => 'badge-subtle-info',
                            'Primaria' => 'badge-subtle-primary',
                            default => 'badge-subtle-purple',
                        };
                        ?>
                        <tr>
                            <td>
                                <span class="badge <?= $nivelBadge ?>"><?= e($c['nivel']) ?></span>
                            </td>
                            <td>
                                <strong><?= e($c['grado'] . '° ' . $c['paralelo']) ?></strong>
                                <?php if (!empty($c['turno'])): ?>
                                    <br><small class="text-muted text-capitalize">Turno: <?= e($c['turno']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-subtle-secondary rounded-pill"><?= (int) $c['total_estudiantes'] ?></span>
                            </td>
                            <td>
                                <?php if ($hasAdvisor): ?>
                                    <div class="fw-semibold text-dark-emphasis"><?= e($advisorName) ?></div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                        <?php if (!empty($c['asesor_ci'])): ?>
                                            <small class="text-muted font-monospace">CI: <?= e($c['asesor_ci']) ?></small>
                                        <?php endif; ?>
                                        <?php if ((int) $c['materias_en_curso'] > 0): ?>
                                            <span class="badge badge-subtle-success" style="font-size: 0.7rem;">Dicta <?= (int) $c['materias_en_curso'] ?> mat.</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge badge-subtle-warning rounded-pill">Sin asesor asignado</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted">
                                <?= !empty($c['observacion']) ? e($c['observacion']) : '—' ?>
                            </td>
                            <?php if ($canManage): ?>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <button type="button"
                                                class="btn btn-sm <?= $hasAdvisor ? 'btn-outline-primary' : 'btn-primary-gradient' ?> px-3 rounded-3 btn-open-asesor"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalAsignarAsesor"
                                                data-curso-id="<?= (int) $c['id_curso'] ?>"
                                                data-curso-label="<?= e($cursoLabel) ?>"
                                                data-personal-id="<?= (int) ($c['id_personal'] ?? 0) ?>"
                                                data-observacion="<?= e($c['observacion'] ?? '') ?>">
                                            <?= $hasAdvisor ? 'Cambiar' : 'Asignar Asesor' ?>
                                        </button>
                                        <?php if ($hasAdvisor): ?>
                                            <form method="POST" action="<?= e(base_url('/asesores-cursos/unassign')) ?>" class="d-inline"
                                                  onsubmit="return confirm('¿Retirar a <?= e(addslashes($advisorName)) ?> como asesor de <?= e(addslashes($cursoLabel)) ?>?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_gestion" value="<?= (int) $selectedGestion ?>">
                                                <input type="hidden" name="id_curso" value="<?= (int) $c['id_curso'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm px-2 rounded-3" title="Quitar asesor">
                                                    Quitar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if ($canManage): ?>
<!-- Modal Asignar / Cambiar Asesor -->
<div class="modal fade" id="modalAsignarAsesor" tabindex="-1" aria-labelledby="modalAsignarAsesorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= e(base_url('/asesores-cursos/assign')) ?>" class="modal-content shadow border-0">
            <?= csrf_field() ?>
            <input type="hidden" name="id_gestion" value="<?= (int) $selectedGestion ?>">
            <input type="hidden" name="id_curso" id="modalCursoId" value="">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalAsignarAsesorLabel">
                    Asesor para: <span id="modalCursoTitle" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Profesor Asesor <span class="text-danger">*</span></label>
                    <select name="id_personal" id="modalSelectPersonal" class="form-select" required>
                        <option value="">Seleccione un docente...</option>
                        <?php foreach ($teachers as $t): ?>
                            <?php
                            $tid = (int) $t['id_personal'];
                            $ocupadoEn = $t['asesor_id_curso'] ? (int) $t['asesor_id_curso'] : 0;
                            $ocupadoLabel = $ocupadoEn > 0 ? ($t['asesor_nivel'] . ' ' . $t['asesor_grado'] . '° ' . $t['asesor_paralelo']) : '';
                            ?>
                            <option value="<?= $tid ?>"
                                    data-ocupado-curso="<?= $ocupadoEn ?>"
                                    data-ocupado-label="<?= e($ocupadoLabel) ?>">
                                <?= e(trim($t['apellidos'] . ', ' . $t['nombres'])) ?> (CI: <?= e($t['ci']) ?>)<?= $ocupadoEn > 0 ? (' — [Asesor en: ' . e($ocupadoLabel) . ']') : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted d-block mt-1">
                        Los docentes que ya son asesores de otro curso en esta gestión aparecen deshabilitados.
                    </small>
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-semibold text-secondary">Observación / Nota (opcional)</label>
                    <input type="text" name="observacion" id="modalObservacion" class="form-control" maxlength="255"
                           placeholder="Ej: Designado por consejo docente">
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary-gradient px-4">Guardar Asesor</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalCursoId = document.getElementById('modalCursoId');
    var modalCursoTitle = document.getElementById('modalCursoTitle');
    var modalSelect = document.getElementById('modalSelectPersonal');
    var modalObs = document.getElementById('modalObservacion');

    document.querySelectorAll('.btn-open-asesor').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cursoId = parseInt(btn.dataset.cursoId || '0', 10);
            var cursoLabel = btn.dataset.cursoLabel || '';
            var currentPersonalId = btn.dataset.personalId || '';
            var obs = btn.dataset.observacion || '';

            modalCursoId.value = cursoId;
            modalCursoTitle.textContent = cursoLabel;
            modalObs.value = obs;

            Array.from(modalSelect.options).forEach(function (opt) {
                if (!opt.value) return;
                var occ = parseInt(opt.dataset.ocupadoCurso || '0', 10);
                opt.disabled = (occ > 0 && occ !== cursoId);
            });

            modalSelect.value = (currentPersonalId && currentPersonalId !== '0') ? currentPersonalId : '';
        });
    });
});
</script>
<?php endif; ?>
