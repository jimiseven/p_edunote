<div class="page-header flex-wrap gap-2">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h1 class="main-title mb-0"><?= e($activity['titulo']) ?></h1>
            <?php
            $actBadge = match ($activity['estado']) {
                'activa' => 'badge-subtle-success',
                'cerrada' => 'badge-subtle-secondary',
                default => 'badge-subtle-danger',
            };
            $alcanceAct = $activity['alcance'] ?? ($activity['id_curso'] !== null ? 'curso' : 'todos');
            $actCursos = $activity['cursos'] ?? [];
            ?>
            <span class="badge <?= $actBadge ?> rounded-pill"><?= e(ucfirst((string) $activity['estado'])) ?></span>
            <?php if ($alcanceAct === 'todos'): ?>
                <span class="badge badge-subtle-info rounded-pill">Todos los cursos</span>
            <?php elseif (count($actCursos) === 1): ?>
                <?php $c0 = $actCursos[0]; ?>
                <span class="badge badge-subtle-primary rounded-pill"><?= e($c0['nivel'] . ' ' . $c0['grado'] . '° ' . $c0['paralelo']) ?></span>
            <?php else: ?>
                <span class="badge badge-subtle-primary rounded-pill"><?= count($actCursos) ?> cursos habilitados</span>
            <?php endif; ?>
        </div>
        <p class="page-subtitle mb-0">
            Gestión <?= e($activity['gestion_nombre']) ?> (<?= e($activity['anio']) ?>)
            · Monto unitario: <strong>Bs. <?= e(number_format((float) $activity['monto_unitario'], 2)) ?></strong>
            <?php if (!empty($activity['fecha_limite'])): ?>
                · Límite: <?= e($activity['fecha_limite']) ?>
            <?php endif; ?>
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if ($canManage): ?>
            <a href="<?= e(base_url('/finanzas/edit?id=' . $activity['id_actividad'])) ?>" class="btn btn-primary-gradient btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                <span>Editar Actividad</span>
            </a>
        <?php endif; ?>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3 rounded-3 dropdown-toggle d-inline-flex align-items-center gap-1" data-bs-toggle="dropdown" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                <span>Reporte</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                <li>
                    <a href="<?= e(base_url('/finanzas/pdf?id=' . $activity['id_actividad'])) ?>" target="_blank" class="dropdown-item">
                        Reporte PDF General
                    </a>
                </li>
                <li>
                    <a href="<?= e(base_url('/finanzas/excel?id=' . $activity['id_actividad'])) ?>" class="dropdown-item">
                        Exportar Excel General
                    </a>
                </li>
            </ul>
        </div>
        <a href="<?= e(base_url('/finanzas')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3">Volver</a>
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

<?php if (!empty($activity['descripcion'])): ?>
    <div class="alert alert-light border shadow-sm rounded-3 mb-4 small">
        <strong>Descripción:</strong> <?= e($activity['descripcion']) ?>
    </div>
<?php endif; ?>

<!-- Resumen global de la actividad -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Total Estudiantes</div>
            <div class="fs-4 fw-bold"><?= (int) $stats['total_estudiantes'] ?></div>
            <small class="text-muted"><?= (int) $stats['pagados'] ?> pagados · <?= (int) $stats['parciales'] ?> parciales · <?= (int) $stats['exentos'] ?> exentos</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Monto Esperado</div>
            <div class="fs-4 fw-bold">Bs. <?= e(number_format((float) $stats['monto_esperado'], 2)) ?></div>
            <small class="text-muted">Pendientes: <?= (int) $stats['pendientes'] ?> alumnos</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Total Recaudado</div>
            <div class="fs-4 fw-bold text-success">Bs. <?= e(number_format((float) $stats['monto_recaudado'], 2)) ?></div>
            <small class="text-muted">Avance: <?= e($stats['porcentaje']) ?>%</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Informes Docentes</div>
            <div class="fs-4 fw-bold"><?= (int) $stats['total_informes'] ?></div>
            <small class="text-muted"><?= (int) $stats['informes_aprobados'] ?> aprob. · <?= (int) $stats['informes_enviados'] ?> por revisar</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Columna izquierda: desglose por cursos -->
    <div class="col-lg-4">
        <div class="card-standard overflow-hidden h-100">
            <div class="card-header py-3 px-3 fw-bold">Cursos Participantes (<?= count($breakdown) ?>)</div>
            <div class="list-group list-group-flush" style="max-height: 540px; overflow-y: auto;">
                <?php foreach ($breakdown as $b): ?>
                    <?php
                    $isSelected = (int) $b['id_curso'] === (int) $selectedCurso;
                    $inf = $b['informe'];
                    ?>
                    <a href="<?= e(base_url('/finanzas/actividad?id=' . $activity['id_actividad'] . '&curso=' . $b['id_curso'])) ?>"
                       class="list-group-item list-group-item-action <?= $isSelected ? 'active' : '' ?> py-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong><?= e($b['nivel'] . ' ' . $b['grado'] . '° ' . $b['paralelo']) ?></strong>
                            <span class="fw-semibold small">Bs. <?= e(number_format((float) $b['monto_recaudado'], 2)) ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span><?= (int) $b['pagados'] ?>/<?= (int) $b['total_estudiantes'] ?> pagados</span>
                            <?php if ($inf): ?>
                                <?php
                                $ib = match ($inf['estado_revision']) {
                                    'aprobado' => 'bg-success',
                                    'observado' => 'bg-danger',
                                    default => 'bg-warning text-dark',
                                };
                                ?>
                                <span class="badge <?= $ib ?>">Informe: <?= e(ucfirst((string) $inf['estado_revision'])) ?></span>
                            <?php else: ?>
                                <span class="opacity-75">Sin informe</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Columna derecha: detalle de cobros del curso + revisión informe docente -->
    <div class="col-lg-8">
        <?php if (!$courseInfo): ?>
            <div class="card-standard p-5 text-center text-muted">Seleccione un curso para ver o registrar sus cobros.</div>
        <?php else: ?>
            <!-- Revisión de Informe del Docente -->
            <?php if ($courseReport): ?>
                <?php
                $repBadge = match ($courseReport['estado_revision']) {
                    'aprobado' => 'badge-subtle-success',
                    'observado' => 'badge-subtle-danger',
                    default => 'badge-subtle-warning',
                };
                ?>
                <div class="card-standard mb-3 border-start border-4 <?= $courseReport['estado_revision'] === 'aprobado' ? 'border-success' : ($courseReport['estado_revision'] === 'observado' ? 'border-danger' : 'border-warning') ?>">
                    <div class="card-body p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div>
                                <span class="fw-bold">Informe Presentado por Docente:</span>
                                <span><?= e($courseReport['docente_nombre'] ?: $courseReport['docente_username']) ?></span>
                            </div>
                            <span class="badge <?= $repBadge ?> rounded-pill px-3 py-1">
                                Estado: <?= e(ucfirst((string) $courseReport['estado_revision'])) ?>
                            </span>
                        </div>
                        <div class="small text-muted mb-2">
                            Reportó <strong><?= (int) $courseReport['estudiantes_pagados'] ?>/<?= (int) $courseReport['total_estudiantes'] ?></strong> pagados
                            · Total rendido: <strong>Bs. <?= e(number_format((float) $courseReport['total_recaudado'], 2)) ?></strong>
                            · Enviado: <?= e($courseReport['fecha_envio'] ?? '-') ?>
                        </div>
                        <?php if (!empty($courseReport['detalle_docente'])): ?>
                            <div class="p-2 rounded bg-body-tertiary small mb-2">
                                <strong>Nota del docente:</strong> <?= e($courseReport['detalle_docente']) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($courseReport['observacion_admin'])): ?>
                            <div class="p-2 rounded bg-body-tertiary small mb-2">
                                <strong>Observación de Administración:</strong> <?= e($courseReport['observacion_admin']) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($canManage): ?>
                            <form method="POST" action="<?= e(base_url('/finanzas/informe/revisar')) ?>" class="row g-2 align-items-center mt-2">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id_informe" value="<?= e($courseReport['id_informe']) ?>">
                                <input type="hidden" name="id_actividad" value="<?= e($activity['id_actividad']) ?>">
                                <input type="hidden" name="id_curso" value="<?= e($courseInfo['id_curso']) ?>">
                                <div class="col-md-7">
                                    <input type="text" name="observacion_admin" class="form-control form-control-sm"
                                           value="<?= e($courseReport['observacion_admin'] ?? '') ?>"
                                           placeholder="Comentario u observación para el docente (opcional)...">
                                </div>
                                <div class="col-md-5 d-flex gap-2 justify-content-end">
                                    <button type="submit" name="estado_revision" value="aprobado" class="btn btn-success btn-sm px-3">
                                        ✓ Aprobar Informe
                                    </button>
                                    <button type="submit" name="estado_revision" value="observado" class="btn btn-outline-danger btn-sm px-3">
                                        Observar
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tabla de Cobros por Estudiante -->
            <div class="card-standard overflow-hidden">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-3">
                    <div>
                        <strong>Cobros: <?= e($courseInfo['nivel'] . ' ' . $courseInfo['grado'] . '° ' . $courseInfo['paralelo']) ?></strong>
                        <small class="text-muted ms-2"><?= count($payments) ?> estudiantes</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= e(base_url('/finanzas/pdf?id=' . $activity['id_actividad'] . '&curso=' . $courseInfo['id_curso'])) ?>" target="_blank" class="btn btn-outline-danger btn-sm">PDF Curso</a>
                        <a href="<?= e(base_url('/finanzas/excel?id=' . $activity['id_actividad'] . '&curso=' . $courseInfo['id_curso'])) ?>" class="btn btn-outline-success btn-sm">Excel Curso</a>
                    </div>
                </div>

                <?php if (empty($payments)): ?>
                    <div class="card-body text-center py-4 text-muted">No hay estudiantes matriculados en este curso.</div>
                <?php else: ?>
                    <form method="POST" action="<?= e(base_url('/finanzas/cobros/store')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_actividad" value="<?= e($activity['id_actividad']) ?>">
                        <input type="hidden" name="id_curso" value="<?= e($courseInfo['id_curso']) ?>">

                        <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0 table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Estudiante</th>
                                        <th style="width: 120px;">Estado</th>
                                        <th style="width: 115px;">Monto (Bs.)</th>
                                        <th style="width: 120px;">Método</th>
                                        <th style="width: 95px;">Recibo</th>
                                        <th>Observación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $montoDef = number_format((float) $activity['monto_unitario'], 2, '.', ''); ?>
                                    <?php foreach ($payments as $idx => $p): ?>
                                        <?php
                                        $idMat = (int) $p['id_matricula'];
                                        $est = $p['pago_estado'] ?? 'pendiente';
                                        $montoVal = $p['monto_pagado'] !== null ? number_format((float) $p['monto_pagado'], 2, '.', '') : '0.00';
                                        ?>
                                        <tr>
                                            <td class="text-muted"><?= $idx + 1 ?></td>
                                            <td>
                                                <span class="fw-medium"><?= e(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres'])) ?></span>
                                                <?php if (!empty($p['registrado_por'])): ?>
                                                    <br><small class="text-muted">Reg.: <?= e($p['registrado_por']) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <select name="cobros[<?= $idMat ?>][estado]" class="form-select form-select-sm fin-estado"
                                                        data-target="monto-<?= $idMat ?>" data-default="<?= e($montoDef) ?>" <?= $canManage ? '' : 'disabled' ?>>
                                                    <option value="pendiente" <?= $est === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                                    <option value="parcial" <?= $est === 'parcial' ? 'selected' : '' ?>>Parcial</option>
                                                    <option value="pagado" <?= $est === 'pagado' ? 'selected' : '' ?>>Pagado</option>
                                                    <option value="exento" <?= $est === 'exento' ? 'selected' : '' ?>>Exento</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0" id="monto-<?= $idMat ?>"
                                                       name="cobros[<?= $idMat ?>][monto_pagado]"
                                                       class="form-control form-control-sm text-end"
                                                       value="<?= e($montoVal) ?>" <?= $canManage ? '' : 'readonly' ?>>
                                            </td>
                                            <td>
                                                <select name="cobros[<?= $idMat ?>][metodo_pago]" class="form-select form-select-sm" <?= $canManage ? '' : 'disabled' ?>>
                                                    <?php foreach (['efectivo' => 'Efectivo', 'qr' => 'QR', 'transferencia' => 'Transf.', 'otro' => 'Otro'] as $mv => $ml): ?>
                                                        <option value="<?= e($mv) ?>" <?= ($p['metodo_pago'] ?? 'efectivo') === $mv ? 'selected' : '' ?>><?= e($ml) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="cobros[<?= $idMat ?>][numero_recibo]" maxlength="40"
                                                       class="form-control form-control-sm"
                                                       value="<?= e($p['numero_recibo'] ?? '') ?>" placeholder="N°" <?= $canManage ? '' : 'readonly' ?>>
                                            </td>
                                            <td>
                                                <input type="text" name="cobros[<?= $idMat ?>][observacion]" maxlength="255"
                                                       class="form-control form-control-sm"
                                                       value="<?= e($p['observacion'] ?? '') ?>" placeholder="Nota..." <?= $canManage ? '' : 'readonly' ?>>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($canManage): ?>
                            <div class="card-footer d-flex justify-content-end p-3">
                                <button type="submit" class="btn btn-primary-gradient px-4">
                                    <span>Guardar Cobros del Curso</span>
                                </button>
                            </div>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('.fin-estado').forEach(function (sel) {
    sel.addEventListener('change', function () {
        var input = document.getElementById(sel.dataset.target);
        if (!input) return;
        if (sel.value === 'pagado') {
            input.value = sel.dataset.default;
        } else if (sel.value === 'pendiente' || sel.value === 'exento') {
            input.value = '0.00';
        }
    });
});
</script>
