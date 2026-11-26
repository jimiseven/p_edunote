<?php
$cursoAsesorLabel = !empty($advisory)
    ? ($advisory['nivel'] . ' ' . $advisory['grado'] . '° ' . $advisory['paralelo'])
    : '';
?>
<div class="page-header flex-wrap gap-2">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h1 class="main-title mb-0">Finanzas de Asesoría</h1>
            <?php if ($cursoAsesorLabel !== ''): ?>
                <span class="badge badge-subtle-primary fs-6 px-3 py-1"><?= e($cursoAsesorLabel) ?></span>
            <?php endif; ?>
        </div>
        <p class="page-subtitle">
            Como profesor asesor, controle los cobros de su curso asesorado y presente los informes a Administración.
            <?php if (!empty($gestion)): ?>
                — Gestión <?= e($gestion['nombre'] . ' (' . $gestion['anio'] . ')') ?>
            <?php endif; ?>
        </p>
    </div>
    <a href="<?= e(base_url('/docente/finanzas/create')) ?>" class="btn-primary-gradient">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Nueva Actividad de Curso</span>
    </a>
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

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Curso Asesorado</div>
            <div class="fs-5 fw-bold"><?= e($cursoAsesorLabel ?: '—') ?></div>
            <small class="text-muted"><?= (int) ($advisory['total_estudiantes'] ?? 0) ?> estudiantes activos</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Actividades de Cobro</div>
            <div class="fs-4 fw-bold"><?= (int) $summary['total_actividades'] ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Total Recaudado</div>
            <div class="fs-4 fw-bold text-success">Bs. <?= e(number_format((float) $summary['total_recaudado'], 2)) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Informes a Administración</div>
            <div class="fs-6 fw-bold mt-1">
                <span class="badge badge-subtle-warning"><?= (int) $summary['informes_enviados'] ?> enviados</span>
                <span class="badge badge-subtle-success ms-1"><?= (int) $summary['informes_aprobados'] ?> aprobados</span>
            </div>
        </div>
    </div>
</div>

<div class="card-standard overflow-hidden">
    <?php if (empty($items)): ?>
        <div class="text-center py-5 text-muted">
            <div class="mb-2 fs-2">💰</div>
            <div class="fw-medium">No hay actividades de cobro registradas para sus cursos</div>
            <small>Puede crear una actividad propia para su curso con el botón "Nueva Actividad de Curso" o esperar una actividad institucional de Administración.</small>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Actividad</th>
                        <th>Curso</th>
                        <th class="text-end">Monto Unit.</th>
                        <th>Avance</th>
                        <th class="text-end">Recaudado</th>
                        <th>Informe a Admin.</th>
                        <th class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                        <?php
                        $act = $it['actividad'];
                        $cur = $it['curso'];
                        $st = $it['stats'];
                        $inf = $it['informe'];
                        $actBadge = match ($act['estado']) {
                            'activa' => 'badge-subtle-success',
                            'cerrada' => 'badge-subtle-secondary',
                            default => 'badge-subtle-danger',
                        };
                        ?>
                        <tr>
                            <td>
                                <strong class="text-dark-emphasis"><?= e($act['titulo']) ?></strong>
                                <span class="badge <?= $actBadge ?> ms-1 rounded-pill" style="font-size:0.7rem;"><?= e(ucfirst((string) $act['estado'])) ?></span>
                                <?php if (!empty($act['fecha_limite'])): ?>
                                    <br><small class="text-muted">Límite: <?= e($act['fecha_limite']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-subtle-primary"><?= e($cur['nivel'] . ' ' . $cur['grado'] . '° ' . $cur['paralelo']) ?></span>
                            </td>
                            <td class="text-end fw-semibold">Bs. <?= e(number_format((float) $act['monto_unitario'], 2)) ?></td>
                            <td style="min-width: 150px;">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span><?= (int) $st['pagados'] ?>/<?= (int) $st['total_estudiantes'] ?> pag.</span>
                                    <span><?= e($st['porcentaje']) ?>%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: <?= e($st['porcentaje']) ?>%"></div>
                                </div>
                            </td>
                            <td class="text-end">
                                <strong class="text-success">Bs. <?= e(number_format((float) $st['monto_recaudado'], 2)) ?></strong>
                                <br><small class="text-muted">de Bs. <?= e(number_format((float) $st['monto_esperado'], 2)) ?></small>
                            </td>
                            <td>
                                <?php if (!$inf): ?>
                                    <span class="badge badge-subtle-secondary rounded-pill">Sin presentar</span>
                                <?php else: ?>
                                    <?php
                                    $ib = match ($inf['estado_revision']) {
                                        'aprobado' => 'badge-subtle-success',
                                        'observado' => 'badge-subtle-danger',
                                        default => 'badge-subtle-warning',
                                    };
                                    ?>
                                    <span class="badge <?= $ib ?> rounded-pill"><?= e(ucfirst((string) $inf['estado_revision'])) ?></span>
                                    <?php if (!empty($inf['observacion_admin'])): ?>
                                        <br><small class="text-muted"><?= e(mb_strimwidth((string) $inf['observacion_admin'], 0, 45, '...')) ?></small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= e(base_url('/docente/finanzas/cobros?actividad=' . $act['id_actividad'] . '&curso=' . $cur['id_curso'])) ?>"
                                   class="btn-primary-gradient py-1 px-3" style="font-size: 0.8125rem;">
                                    <span>Gestionar Cobros</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
