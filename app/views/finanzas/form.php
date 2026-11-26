<?php
$isEdit = isset($activity);
$action = $isEdit ? base_url('/finanzas/update') : base_url('/finanzas/store');

$alcanceActual = $activity['alcance'] ?? (!empty($activity['id_curso']) ? 'curso' : 'todos');
$selectedCursoId = (int) ($activity['id_curso'] ?? 0);
$selectedCursosIds = array_map('intval', $activity['cursos_ids'] ?? ($selectedCursoId > 0 ? [$selectedCursoId] : []));

$coursesByLevel = [];
foreach ($courses as $c) {
    $coursesByLevel[$c['nivel']][] = $c;
}
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="POST" action="<?= e($action) ?>" class="card card-standard" id="formActividadFinanzas">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_actividad" value="<?= e($activity['id_actividad']) ?>">
    <?php endif; ?>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Título de la Actividad <span class="text-danger">*</span></label>
                <input type="text" name="titulo" class="form-control" maxlength="150" required
                       value="<?= e($activity['titulo'] ?? '') ?>"
                       placeholder="Ej: Cuota Día del Estudiante / Excursión / Material">
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Gestión <span class="text-danger">*</span></label>
                <select name="id_gestion" class="form-select" required>
                    <?php $selGest = (int) ($activity['id_gestion'] ?? ($activeGestionId ?? 0)); ?>
                    <?php foreach ($gestiones as $g): ?>
                        <option value="<?= e($g['id_gestion']) ?>" <?= (int) $g['id_gestion'] === $selGest ? 'selected' : '' ?>>
                            <?= e($g['nombre']) ?> (<?= e($g['anio']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Monto por Estudiante (Bs.) <span class="text-danger">*</span></label>
                <input type="number" name="monto_unitario" class="form-control" step="0.01" min="0" required
                       value="<?= e($activity['monto_unitario'] ?? '0.00') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Fecha de Actividad</label>
                <input type="date" name="fecha_actividad" class="form-control" value="<?= e($activity['fecha_actividad'] ?? '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Fecha Límite de Cobro</label>
                <input type="date" name="fecha_limite" class="form-control" value="<?= e($activity['fecha_limite'] ?? '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Estado</label>
                <select name="estado" class="form-select">
                    <option value="activa" <?= ($activity['estado'] ?? 'activa') === 'activa' ? 'selected' : '' ?>>Activa</option>
                    <option value="cerrada" <?= ($activity['estado'] ?? '') === 'cerrada' ? 'selected' : '' ?>>Cerrada</option>
                    <option value="anulada" <?= ($activity['estado'] ?? '') === 'anulada' ? 'selected' : '' ?>>Anulada</option>
                </select>
            </div>

            <!-- Alcance de cursos -->
            <div class="col-12">
                <label class="form-label small fw-semibold text-secondary d-block mb-2">
                    Habilitar Cobro Para <span class="text-danger">*</span>
                </label>

                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="radio" class="btn-check alcance-radio" name="alcance" id="alcanceTodos" value="todos" <?= $alcanceActual === 'todos' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-primary w-100 text-start p-3 rounded-3 h-100" for="alcanceTodos">
                            <div class="fw-bold">Todos los cursos</div>
                            <small class="opacity-75 d-block">Aplica a todos los cursos activos del colegio.</small>
                        </label>
                    </div>
                    <div class="col-md-4">
                        <input type="radio" class="btn-check alcance-radio" name="alcance" id="alcanceCurso" value="curso" <?= $alcanceActual === 'curso' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-primary w-100 text-start p-3 rounded-3 h-100" for="alcanceCurso">
                            <div class="fw-bold">Un curso específico</div>
                            <small class="opacity-75 d-block">Habilita el cobro únicamente para un curso.</small>
                        </label>
                    </div>
                    <div class="col-md-4">
                        <input type="radio" class="btn-check alcance-radio" name="alcance" id="alcanceVarios" value="varios" <?= $alcanceActual === 'varios' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-primary w-100 text-start p-3 rounded-3 h-100" for="alcanceVarios">
                            <div class="fw-bold">Varios cursos</div>
                            <small class="opacity-75 d-block">Seleccione manualmente dos o más cursos.</small>
                        </label>
                    </div>
                </div>

                <!-- Panel: Un curso -->
                <div id="panelUnCurso" class="p-3 rounded-3 border bg-body-tertiary <?= $alcanceActual === 'curso' ? '' : 'd-none' ?>">
                    <label class="form-label small fw-semibold text-secondary">Seleccione el Curso Destinatario <span class="text-danger">*</span></label>
                    <select name="id_curso" id="selectCursoUnico" class="form-select">
                        <option value="">Seleccione un curso...</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= e($c['id_curso']) ?>" <?= $selectedCursoId === (int) $c['id_curso'] ? 'selected' : '' ?>>
                                <?= e($c['nivel'] . ' ' . $c['grado'] . '° ' . $c['paralelo']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Panel: Varios cursos -->
                <div id="panelVariosCursos" class="p-3 rounded-3 border bg-body-tertiary <?= $alcanceActual === 'varios' ? '' : 'd-none' ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="small fw-semibold">
                            Seleccione los Cursos Participantes
                            <span class="badge badge-subtle-primary ms-1" id="countCursosSel"><?= count($selectedCursosIds) ?> seleccionados</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btnSelTodosCursos">Marcar todos</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="btnLimpiarCursos">Limpiar</button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <?php foreach ($coursesByLevel as $nivel => $levelCourses): ?>
                            <div class="col-md-4">
                                <div class="card border h-100">
                                    <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center bg-body-secondary">
                                        <strong class="small"><?= e($nivel) ?></strong>
                                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none btn-toggle-nivel" data-nivel="<?= e($nivel) ?>">
                                            Todos
                                        </button>
                                    </div>
                                    <div class="card-body p-2" style="max-height: 210px; overflow-y: auto;">
                                        <?php foreach ($levelCourses as $c): ?>
                                            <?php $cid = (int) $c['id_curso']; ?>
                                            <div class="form-check py-1 px-4">
                                                <input class="form-check-input check-curso-multi"
                                                       type="checkbox"
                                                       name="cursos_ids[]"
                                                       value="<?= $cid ?>"
                                                       id="chkCurso<?= $cid ?>"
                                                       data-nivel="<?= e($nivel) ?>"
                                                       <?= in_array($cid, $selectedCursosIds, true) ? 'checked' : '' ?>>
                                                <label class="form-check-label small" for="chkCurso<?= $cid ?>">
                                                    <?= e($c['grado'] . '° ' . $c['paralelo']) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold text-secondary">Descripción / Detalle</label>
                <textarea name="descripcion" class="form-control" rows="3" placeholder="Detalle del destino de los fondos o instrucciones para los docentes..."><?= e($activity['descripcion'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/finanzas')) ?>" class="btn btn-outline-secondary px-4">Cancelar</a>
        <button type="submit" class="btn btn-primary-gradient px-4">
            <span><?= $isEdit ? 'Actualizar Actividad' : 'Guardar Actividad' ?></span>
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var panelUn = document.getElementById('panelUnCurso');
    var panelVarios = document.getElementById('panelVariosCursos');
    var selectUn = document.getElementById('selectCursoUnico');
    var checks = document.querySelectorAll('.check-curso-multi');
    var countBadge = document.getElementById('countCursosSel');

    function updateCount() {
        var total = 0;
        checks.forEach(function (chk) { if (chk.checked) total++; });
        if (countBadge) countBadge.textContent = total + ' seleccionados';
    }

    function syncAlcance() {
        var checkedRadio = document.querySelector('.alcance-radio:checked');
        var val = checkedRadio ? checkedRadio.value : 'todos';
        panelUn.classList.toggle('d-none', val !== 'curso');
        panelVarios.classList.toggle('d-none', val !== 'varios');
        if (selectUn) selectUn.required = (val === 'curso');
    }

    document.querySelectorAll('.alcance-radio').forEach(function (r) {
        r.addEventListener('change', syncAlcance);
    });

    checks.forEach(function (chk) {
        chk.addEventListener('change', updateCount);
    });

    var btnTodos = document.getElementById('btnSelTodosCursos');
    if (btnTodos) {
        btnTodos.addEventListener('click', function () {
            checks.forEach(function (chk) { chk.checked = true; });
            updateCount();
        });
    }

    var btnLimpiar = document.getElementById('btnLimpiarCursos');
    if (btnLimpiar) {
        btnLimpiar.addEventListener('click', function () {
            checks.forEach(function (chk) { chk.checked = false; });
            updateCount();
        });
    }

    document.querySelectorAll('.btn-toggle-nivel').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var niv = btn.dataset.nivel;
            var nivChecks = Array.from(checks).filter(function (c) { return c.dataset.nivel === niv; });
            var allChecked = nivChecks.every(function (c) { return c.checked; });
            nivChecks.forEach(function (c) { c.checked = !allChecked; });
            updateCount();
        });
    });

    var form = document.getElementById('formActividadFinanzas');
    if (form) {
        form.addEventListener('submit', function (e) {
            var checkedRadio = document.querySelector('.alcance-radio:checked');
            var val = checkedRadio ? checkedRadio.value : 'todos';
            if (val === 'varios') {
                var selected = Array.from(checks).filter(function (c) { return c.checked; }).length;
                if (selected === 0) {
                    e.preventDefault();
                    alert('Por favor seleccione al menos un curso.');
                }
            }
        });
    }

    syncAlcance();
    updateCount();
});
</script>
