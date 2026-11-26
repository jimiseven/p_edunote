<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Finanzas y Cobros por Actividad</h1>
        <p class="page-subtitle">Vista general de recaudación, control de actividades y revisión de informes presentados por docentes.</p>
    </div>
    <?php if ($canManage): ?>
        <a href="<?= e(base_url('/finanzas/create')) ?>" class="btn-primary-gradient">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Nueva Actividad de Cobro</span>
        </a>
    <?php endif; ?>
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

<!-- KPIs Generales -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Actividades (Activas)</div>
                <div class="fs-4 fw-bold"><?= (int) $overview['total_actividades'] ?> <small class="fs-6 text-success fw-normal">(<?= (int) $overview['actividades_activas'] ?> activas)</small></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-success-subtle text-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Total Recaudado</div>
                <div class="fs-4 fw-bold text-success">Bs. <?= e(number_format((float) $overview['total_recaudado'], 2)) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-info-subtle text-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Esperado / Saldo</div>
                <div class="fs-6 fw-bold">Bs. <?= e(number_format((float) $overview['total_esperado'], 2)) ?></div>
                <small class="text-muted">Pendiente: Bs. <?= e(number_format((float) $overview['saldo_pendiente'], 2)) ?></small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3 h-100">
            <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Informes por Revisar</div>
                <div class="fs-4 fw-bold <?= (int) $overview['informes_pendientes'] > 0 ? 'text-warning' : '' ?>"><?= (int) $overview['informes_pendientes'] ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="search-filter-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(base_url('/finanzas')) ?>" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="<?= e($tab) ?>">
            <div class="col-md-3">
                <select name="gestion" class="form-select">
                    <?php foreach ($gestiones as $g): ?>
                        <option value="<?= e($g['id_gestion']) ?>" <?= (int) $g['id_gestion'] === (int) $selectedGestion ? 'selected' : '' ?>>
                            <?= e($g['nombre']) ?> (<?= e($g['anio']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="curso" class="form-select">
                    <option value="">Todos los cursos</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= e($c['id_curso']) ?>" <?= (int) ($filters['id_curso'] ?? 0) === (int) $c['id_curso'] ? 'selected' : '' ?>>
                            <?= e($c['nivel'] . ' ' . $c['grado'] . '° ' . $c['paralelo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="activa" <?= ($filters['estado'] ?? '') === 'activa' ? 'selected' : '' ?>>Activas</option>
                    <option value="cerrada" <?= ($filters['estado'] ?? '') === 'cerrada' ? 'selected' : '' ?>>Cerradas</option>
                    <option value="anulada" <?= ($filters['estado'] ?? '') === 'anulada' ? 'selected' : '' ?>>Anuladas</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="search" class="form-control" placeholder="Buscar actividad..." value="<?= e($filters['search'] ?? '') ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn-search-primary">
                    <span>Filtrar</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Pestañas: Actividades vs Informes Docentes -->
<div class="card shadow-lg" style="border: 0; border-radius: 16px; overflow: hidden; border-top: 4px solid transparent; border-image: linear-gradient(90deg, #388cff, #10b981) 1;">
    <div class="card-header p-3" style="background: var(--table-header-bg); border-bottom: 1px solid var(--bs-border-color);">
        <ul class="nav nav-pills nav-fill" role="tablist" style="gap: 0.5rem;">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab === 'actividades' ? 'active' : '' ?> fw-medium d-flex align-items-center justify-content-center"
                        data-bs-toggle="tab" data-bs-target="#tab-actividades" type="button" role="tab"
                        data-default-bg="linear-gradient(135deg, #388cff, #4abff9)"
                        style="border-radius: 10px; padding: 0.85rem 1rem;">
                    <span>Actividades de Cobro</span>
                    <span class="badge bg-light text-dark ms-2 rounded-pill"><?= count($activities) ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $tab === 'informes' ? 'active' : '' ?> fw-medium d-flex align-items-center justify-content-center"
                        data-bs-toggle="tab" data-bs-target="#tab-informes" type="button" role="tab"
                        data-default-bg="linear-gradient(135deg, #10b981, #34d399)"
                        style="border-radius: 10px; padding: 0.85rem 1rem;">
                    <span>Informes de Docentes para Revisión</span>
                    <span class="badge bg-light text-dark ms-2 rounded-pill"><?= count($reports) ?></span>
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body p-0">
        <div class="tab-content">
            <!-- TAB 1: ACTIVIDADES -->
            <div class="tab-pane fade <?= $tab === 'actividades' ? 'show active' : '' ?>" id="tab-actividades" role="tabpanel">
                <?php if (empty($activities)): ?>
                    <div class="text-center py-5 text-muted">
                        <div class="mb-2 fs-2">💰</div>
                        <div class="fw-medium">No hay actividades de cobro registradas para los filtros seleccionados</div>
                        <small>Crea una nueva actividad o espera a que un docente registre una en su curso.</small>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Actividad</th>
                                    <th>Alcance</th>
                                    <th class="text-end">Monto Unit.</th>
                                    <th>Avance de Cobro</th>
                                    <th class="text-end">Recaudado</th>
                                    <th>Informes</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activities as $act): ?>
                                    <?php
                                    $st = $act['stats'];
                                    $estadoBadge = match ($act['estado']) {
                                        'activa' => 'badge-subtle-success',
                                        'cerrada' => 'badge-subtle-secondary',
                                        default => 'badge-subtle-danger',
                                    };
                                    ?>
                                    <tr>
                                        <td>
                                            <strong class="text-dark-emphasis"><?= e($act['titulo']) ?></strong>
                                            <?php if (!empty($act['fecha_actividad'])): ?>
                                                <br><small class="text-muted">Fecha: <?= e($act['fecha_actividad']) ?></small>
                                            <?php endif; ?>
                                            <?php if (!empty($act['creador_nombre'])): ?>
                                                <br><small class="text-muted">Creado por: <?= e($act['creador_nombre']) ?> (<?= e($act['creador_rol'] ?? '') ?>)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $alcance = $act['alcance'] ?? ($act['id_curso'] !== null ? 'curso' : 'todos');
                                            $actCursos = $act['cursos'] ?? [];
                                            ?>
                                            <?php if ($alcance === 'todos'): ?>
                                                <span class="badge badge-subtle-info">Todos los cursos</span>
                                            <?php elseif (count($actCursos) === 1): ?>
                                                <?php $c0 = $actCursos[0]; ?>
                                                <span class="badge badge-subtle-primary"><?= e($c0['nivel'] . ' ' . $c0['grado'] . '° ' . $c0['paralelo']) ?></span>
                                            <?php elseif (!empty($actCursos)): ?>
                                                <span class="badge badge-subtle-primary"><?= count($actCursos) ?> cursos</span>
                                                <div class="small text-muted mt-1" style="max-width: 190px;">
                                                    <?= e(implode(', ', array_map(static fn($c) => $c['grado'] . '° ' . $c['paralelo'] . ' (' . mb_substr($c['nivel'], 0, 3) . '.)', array_slice($actCursos, 0, 3)))) ?>
                                                    <?= count($actCursos) > 3 ? (' +' . (count($actCursos) - 3)) : '' ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge badge-subtle-secondary">Sin cursos</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end fw-semibold">Bs. <?= e(number_format((float) $act['monto_unitario'], 2)) ?></td>
                                        <td style="min-width: 170px;">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span><?= (int) $st['pagados'] ?>/<?= (int) $st['total_estudiantes'] ?> pag.</span>
                                                <span class="fw-semibold"><?= e($st['porcentaje']) ?>%</span>
                                            </div>
                                            <div class="progress" style="height: 7px;">
                                                <div class="progress-bar bg-success" style="width: <?= e($st['porcentaje']) ?>%"></div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-success">Bs. <?= e(number_format((float) $st['monto_recaudado'], 2)) ?></strong>
                                            <br><small class="text-muted">de Bs. <?= e(number_format((float) $st['monto_esperado'], 2)) ?></small>
                                        </td>
                                        <td>
                                            <?php if ($st['total_informes'] === 0): ?>
                                                <span class="text-muted small">Sin envíos</span>
                                            <?php else: ?>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <?php if ($st['informes_enviados'] > 0): ?>
                                                        <span class="badge badge-subtle-warning"><?= (int) $st['informes_enviados'] ?> env.</span>
                                                    <?php endif; ?>
                                                    <?php if ($st['informes_aprobados'] > 0): ?>
                                                        <span class="badge badge-subtle-success"><?= (int) $st['informes_aprobados'] ?> aprob.</span>
                                                    <?php endif; ?>
                                                    <?php if ($st['informes_observados'] > 0): ?>
                                                        <span class="badge badge-subtle-danger"><?= (int) $st['informes_observados'] ?> obs.</span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $estadoBadge ?> rounded-pill"><?= e(ucfirst((string) $act['estado'])) ?></span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <a href="<?= e(base_url('/finanzas/actividad?id=' . $act['id_actividad'])) ?>"
                                                   class="btn btn-outline-primary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1"
                                                   title="Visualizar detalle y cobros">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                    <span>Visualizar</span>
                                                </a>
                                                <div class="btn-group">
                                                    <button type="button"
                                                            class="btn btn-outline-secondary btn-sm px-3 rounded-3 dropdown-toggle d-inline-flex align-items-center gap-1"
                                                            data-bs-toggle="dropdown"
                                                            data-bs-popper-config='{"strategy":"fixed"}'
                                                            aria-expanded="false">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                                        <span>Reporte</span>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                                                        <li>
                                                            <a class="dropdown-item d-flex align-items-center gap-2"
                                                               href="<?= e(base_url('/finanzas/pdf?id=' . $act['id_actividad'])) ?>"
                                                               target="_blank">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" class="text-danger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                                                <span>Reporte PDF</span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item d-flex align-items-center gap-2"
                                                               href="<?= e(base_url('/finanzas/excel?id=' . $act['id_actividad'])) ?>">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" class="text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                                                <span>Exportar Excel</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TAB 2: INFORMES PRESENTADOS POR DOCENTES -->
            <div class="tab-pane fade <?= $tab === 'informes' ? 'show active' : '' ?>" id="tab-informes" role="tabpanel">
                <?php if (empty($reports)): ?>
                    <div class="text-center py-5 text-muted">
                        <div class="mb-2 fs-2">📋</div>
                        <div class="fw-medium">Aún no hay informes presentados por docentes</div>
                        <small>Cuando un profesor envíe su rendición de cobros desde su panel, aparecerá aquí para revisión.</small>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Actividad</th>
                                    <th>Curso</th>
                                    <th>Docente</th>
                                    <th class="text-center">Pagados</th>
                                    <th class="text-end">Total Recaudado</th>
                                    <th>Fecha Envío</th>
                                    <th>Estado Revisión</th>
                                    <th class="text-end">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reports as $rep): ?>
                                    <?php
                                    $repBadge = match ($rep['estado_revision']) {
                                        'aprobado' => 'badge-subtle-success',
                                        'observado' => 'badge-subtle-danger',
                                        default => 'badge-subtle-warning',
                                    };
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= e($rep['actividad_titulo']) ?></strong>
                                            <?php if (!empty($rep['detalle_docente'])): ?>
                                                <br><small class="text-muted">"<?= e(mb_strimwidth((string) $rep['detalle_docente'], 0, 70, '...')) ?>"</small>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge badge-subtle-primary"><?= e($rep['nivel'] . ' ' . $rep['grado'] . '° ' . $rep['paralelo']) ?></span></td>
                                        <td><?= e($rep['docente_nombre'] ?: $rep['docente_username']) ?></td>
                                        <td class="text-center"><?= (int) $rep['estudiantes_pagados'] ?> / <?= (int) $rep['total_estudiantes'] ?></td>
                                        <td class="text-end fw-bold text-success">Bs. <?= e(number_format((float) $rep['total_recaudado'], 2)) ?></td>
                                        <td class="small text-muted"><?= e($rep['fecha_envio'] ?? '-') ?></td>
                                        <td>
                                            <span class="badge <?= $repBadge ?> rounded-pill"><?= e(ucfirst((string) $rep['estado_revision'])) ?></span>
                                            <?php if (!empty($rep['observacion_admin'])): ?>
                                                <br><small class="text-muted"><?= e(mb_strimwidth((string) $rep['observacion_admin'], 0, 50, '...')) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= e(base_url('/finanzas/actividad?id=' . $rep['id_actividad'] . '&curso=' . $rep['id_curso'])) ?>"
                                               class="btn btn-primary btn-sm px-3 rounded-3">
                                                <?= $rep['estado_revision'] === 'enviado' && $canManage ? 'Revisar' : 'Ver Detalle' ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
