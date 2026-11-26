<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1"><?= e($activity['titulo']) ?></h1>
        <p class="page-subtitle mb-0">
            Curso: <strong><?= e($courseInfo['nivel'] . ' ' . $courseInfo['grado'] . '° ' . $courseInfo['paralelo']) ?></strong>
            · Gestión <?= e($activity['gestion_nombre']) ?>
            · Monto por alumno: <strong>Bs. <?= e(number_format((float) $activity['monto_unitario'], 2)) ?></strong>
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= e(base_url('/docente/finanzas/pdf?actividad=' . $activity['id_actividad'] . '&curso=' . $courseInfo['id_curso'])) ?>" target="_blank" class="btn btn-outline-danger btn-sm px-3 rounded-3">
            Descargar Informe PDF
        </a>
        <a href="<?= e(base_url('/docente/finanzas')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3">Volver</a>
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

<?php if ($isLocked): ?>
    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
        <?php if ($courseReport && $courseReport['estado_revision'] === 'aprobado'): ?>
            Este informe ya fue <strong>aprobado por Administración</strong>, por lo que los cobros quedan bloqueados para edición.
        <?php else: ?>
            Esta actividad se encuentra en estado <strong><?= e($activity['estado']) ?></strong> y no permite modificaciones.
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Resumen rápido del curso -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Estudiantes Pagados</div>
            <div class="fs-4 fw-bold"><?= (int) $stats['pagados'] ?> / <?= (int) $stats['total_estudiantes'] ?></div>
            <small class="text-muted"><?= (int) $stats['parciales'] ?> parciales · <?= (int) $stats['exentos'] ?> exentos</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Total Recaudado</div>
            <div class="fs-4 fw-bold text-success">Bs. <?= e(number_format((float) $stats['monto_recaudado'], 2)) ?></div>
            <small class="text-muted">Esperado: Bs. <?= e(number_format((float) $stats['monto_esperado'], 2)) ?></small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Por Cobrar</div>
            <div class="fs-4 fw-bold text-danger">Bs. <?= e(number_format(max(0, (float) $stats['monto_esperado'] - (float) $stats['monto_recaudado']), 2)) ?></div>
            <small class="text-muted"><?= (int) $stats['pendientes'] ?> pendientes</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 h-100">
            <div class="text-muted small">Estado de Informe</div>
            <div class="mt-1">
                <?php if (!$courseReport): ?>
                    <span class="badge badge-subtle-secondary rounded-pill px-3 py-2">Sin presentar</span>
                <?php else: ?>
                    <?php
                    $rb = match ($courseReport['estado_revision']) {
                        'aprobado' => 'badge-subtle-success',
                        'observado' => 'badge-subtle-danger',
                        default => 'badge-subtle-warning',
                    };
                    ?>
                    <span class="badge <?= $rb ?> rounded-pill px-3 py-2"><?= e(ucfirst((string) $courseReport['estado_revision'])) ?></span>
                <?php endif; ?>
            </div>
            <?php if (!empty($courseReport['observacion_admin'])): ?>
                <small class="text-muted d-block mt-1">Admin: <?= e($courseReport['observacion_admin']) ?></small>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tabla de cobros por estudiante -->
<div class="card-standard overflow-hidden mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-3">
        <strong>Lista de Estudiantes y Registro de Pagos</strong>
        <?php if (!$isLocked && !empty($payments)): ?>
            <button type="button" id="btnMarcarTodos" class="btn btn-outline-success btn-sm">
                ✓ Marcar Pendientes como Pagados
            </button>
        <?php endif; ?>
    </div>

    <?php if (empty($payments)): ?>
        <div class="card-body text-center py-4 text-muted">No hay estudiantes matriculados en este curso.</div>
    <?php else: ?>
        <form method="POST" action="<?= e(base_url('/docente/finanzas/cobros/store')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id_actividad" value="<?= e($activity['id_actividad']) ?>">
            <input type="hidden" name="id_curso" value="<?= e($courseInfo['id_curso']) ?>">

            <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0 table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Estudiante</th>
                            <th style="width: 125px;">Estado</th>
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
                                <td class="fw-medium"><?= e(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres'])) ?></td>
                                <td>
                                    <select name="cobros[<?= $idMat ?>][estado]" class="form-select form-select-sm doc-estado"
                                            data-target="doc-monto-<?= $idMat ?>" data-default="<?= e($montoDef) ?>" <?= $isLocked ? 'disabled' : '' ?>>
                                        <option value="pendiente" <?= $est === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                        <option value="parcial" <?= $est === 'parcial' ? 'selected' : '' ?>>Parcial</option>
                                        <option value="pagado" <?= $est === 'pagado' ? 'selected' : '' ?>>Pagado</option>
                                        <option value="exento" <?= $est === 'exento' ? 'selected' : '' ?>>Exento</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" id="doc-monto-<?= $idMat ?>"
                                           name="cobros[<?= $idMat ?>][monto_pagado]"
                                           class="form-control form-control-sm text-end doc-monto-input"
                                           value="<?= e($montoVal) ?>" <?= $isLocked ? 'readonly' : '' ?>>
                                </td>
                                <td>
                                    <select name="cobros[<?= $idMat ?>][metodo_pago]" class="form-select form-select-sm" <?= $isLocked ? 'disabled' : '' ?>>
                                        <?php foreach (['efectivo' => 'Efectivo', 'qr' => 'QR', 'transferencia' => 'Transf.', 'otro' => 'Otro'] as $mv => $ml): ?>
                                            <option value="<?= e($mv) ?>" <?= ($p['metodo_pago'] ?? 'efectivo') === $mv ? 'selected' : '' ?>><?= e($ml) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="cobros[<?= $idMat ?>][numero_recibo]" maxlength="40"
                                           class="form-control form-control-sm"
                                           value="<?= e($p['numero_recibo'] ?? '') ?>" placeholder="N°" <?= $isLocked ? 'readonly' : '' ?>>
                                </td>
                                <td>
                                    <input type="text" name="cobros[<?= $idMat ?>][observacion]" maxlength="255"
                                           class="form-control form-control-sm"
                                           value="<?= e($p['observacion'] ?? '') ?>" placeholder="Nota..." <?= $isLocked ? 'readonly' : '' ?>>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!$isLocked): ?>
                <div class="card-footer d-flex justify-content-between align-items-center p-3">
                    <span class="small text-muted">Total en pantalla: <strong id="liveTotal">Bs. <?= e(number_format((float) $stats['monto_recaudado'], 2)) ?></strong></span>
                    <button type="submit" class="btn btn-primary-gradient px-4">
                        <span>Guardar Cobros</span>
                    </button>
                </div>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<!-- Presentar informe a Administración -->
<?php if (!$isLocked && !empty($payments)): ?>
    <div class="card-standard border-start border-4 border-primary">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1">Presentar Informe a Administración</h5>
            <p class="text-muted small mb-3">
                Primero guarde los cobros registrados arriba. Al enviar el informe, Administración recibirá el resumen oficial
                (<strong><?= (int) $stats['pagados'] ?>/<?= (int) $stats['total_estudiantes'] ?> pagados · Bs. <?= e(number_format((float) $stats['monto_recaudado'], 2)) ?></strong>) para su revisión y aprobación.
            </p>
            <form method="POST" action="<?= e(base_url('/docente/finanzas/enviar-informe')) ?>" class="row g-3 align-items-end">
                <?= csrf_field() ?>
                <input type="hidden" name="id_actividad" value="<?= e($activity['id_actividad']) ?>">
                <input type="hidden" name="id_curso" value="<?= e($courseInfo['id_curso']) ?>">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold text-secondary">Nota / Detalle de Rendición para Administración (opcional)</label>
                    <input type="text" name="detalle_docente" class="form-control"
                           value="<?= e($courseReport['detalle_docente'] ?? '') ?>"
                           placeholder="Ej: Se entrega monto en efectivo recaudado en el curso según lista adjunta.">
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-success py-2 fw-semibold">
                        <?= $courseReport ? 'Reenviar Informe Actualizado' : 'Presentar Informe a Administración' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<script>
function recalcLiveTotal() {
    var sum = 0;
    document.querySelectorAll('.doc-monto-input').forEach(function (inp) {
        var v = parseFloat(inp.value);
        if (!isNaN(v)) sum += v;
    });
    var el = document.getElementById('liveTotal');
    if (el) el.textContent = 'Bs. ' + sum.toFixed(2);
}

document.querySelectorAll('.doc-estado').forEach(function (sel) {
    sel.addEventListener('change', function () {
        var inp = document.getElementById(sel.dataset.target);
        if (!inp) return;
        if (sel.value === 'pagado') {
            inp.value = sel.dataset.default;
        } else if (sel.value === 'pendiente' || sel.value === 'exento') {
            inp.value = '0.00';
        }
        recalcLiveTotal();
    });
});

document.querySelectorAll('.doc-monto-input').forEach(function (inp) {
    inp.addEventListener('input', recalcLiveTotal);
});

var btnTodos = document.getElementById('btnMarcarTodos');
if (btnTodos) {
    btnTodos.addEventListener('click', function () {
        document.querySelectorAll('.doc-estado').forEach(function (sel) {
            if (sel.value === 'pendiente') {
                sel.value = 'pagado';
                var inp = document.getElementById(sel.dataset.target);
                if (inp) inp.value = sel.dataset.default;
            }
        });
        recalcLiveTotal();
    });
}
</script>
