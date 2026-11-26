<?php
$isEdit = !empty($assignment);
$action = $isEdit ? base_url('/docentes-asignaciones/update') : base_url('/docentes-asignaciones/store');
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<?php if (empty($teachers)): ?>
    <div class="alert alert-warning">No hay docentes activos. Cree un usuario con rol Docente antes de asignar.</div>
<?php endif; ?>

<?php if (empty($courseSubjects)): ?>
    <div class="alert alert-warning">No hay materias asignadas a cursos. Complete primero el modulo Materias por Curso.</div>
<?php endif; ?>

<form method="POST" action="<?= e($action) ?>" class="card card-standard">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_asignacion" value="<?= e($assignment['id_asignacion']) ?>">
    <?php endif; ?>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-medium text-secondary">Docente <span class="text-danger">*</span></label>
                <select name="id_personal" class="form-select" required>
                    <option value="">Seleccionar docente</option>
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= e($teacher['id_personal']) ?>" <?= (int)($assignment['id_personal'] ?? 0) === (int)$teacher['id_personal'] ? 'selected' : '' ?>>
                            <?= e($teacher['apellidos'] . ', ' . $teacher['nombres'] . ' - CI ' . $teacher['ci']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-medium text-secondary">Curso - Materia <span class="text-danger">*</span></label>
                <select name="id_curso_materia" class="form-select" required>
                    <option value="">Seleccionar curso y materia</option>
                    <?php foreach ($courseSubjects as $courseSubject): ?>
                        <option value="<?= e($courseSubject['id_curso_materia']) ?>" <?= (int)($assignment['id_curso_materia'] ?? 0) === (int)$courseSubject['id_curso_materia'] ? 'selected' : '' ?>>
                            <?= e($courseSubject['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-medium text-secondary">Gestión <span class="text-danger">*</span></label>
                <select name="id_gestion" class="form-select" required>
                    <option value="">Seleccionar gestión</option>
                    <?php foreach ($gestiones as $gestion): ?>
                        <option value="<?= e($gestion['id_gestion']) ?>" <?= (int)($assignment['id_gestion'] ?? 0) === (int)$gestion['id_gestion'] ? 'selected' : '' ?>>
                            <?= e($gestion['nombre'] . ' - ' . $gestion['anio']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-medium text-secondary">Estado</label>
                <select name="estado" class="form-select">
                    <option value="activo" <?= ($assignment['estado'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactivo" <?= ($assignment['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-medium text-secondary">Estado de carga</label>
                <select name="estado_carga" class="form-select">
                    <option value="FALTA" <?= ($assignment['estado_carga'] ?? 'FALTA') === 'FALTA' ? 'selected' : '' ?>>FALTA</option>
                    <option value="CARGADO" <?= ($assignment['estado_carga'] ?? '') === 'CARGADO' ? 'selected' : '' ?>>CARGADO</option>
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/docentes-asignaciones')) ?>" class="btn btn-outline-secondary px-4 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Cancelar</span>
        </a>
        <button type="submit" class="btn btn-primary-gradient px-4" <?= empty($teachers) || empty($courseSubjects) || empty($gestiones) ? 'disabled' : '' ?>>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>Guardar</span>
        </button>
    </div>
</form>
