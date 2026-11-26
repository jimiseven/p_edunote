<?php
$isEdit = isset($assignment);
$action = $isEdit ? base_url('/cursos-materias/update') : base_url('/cursos-materias/store');
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= e($action) ?>" class="card card-standard">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_curso_materia" value="<?= e($assignment['id_curso_materia']) ?>">
    <?php endif; ?>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label small fw-medium text-secondary">Curso <span class="text-danger">*</span></label>
                <select name="id_curso" class="form-select" required>
                    <option value="">Seleccionar curso</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= e($course['id_curso']) ?>" <?= (int)($assignment['id_curso'] ?? 0) === (int)$course['id_curso'] ? 'selected' : '' ?>>
                            <?= e($course['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-medium text-secondary">Materia <span class="text-danger">*</span></label>
                <select name="id_materia" class="form-select" required>
                    <option value="">Seleccionar materia</option>
                    <?php foreach ($subjects as $subject): ?>
                        <?php if ((int) $subject['estado'] !== 1) continue; ?>
                        <option value="<?= e($subject['id_materia']) ?>" <?= (int)($assignment['id_materia'] ?? 0) === (int)$subject['id_materia'] ? 'selected' : '' ?>>
                            <?= e($subject['nombre']) ?><?= !empty($subject['abreviatura']) ? ' (' . e($subject['abreviatura']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Estado</label>
                <select name="estado" class="form-select">
                    <option value="1" <?= (int)($assignment['estado'] ?? 1) === 1 ? 'selected' : '' ?>>Activa</option>
                    <option value="0" <?= (int)($assignment['estado'] ?? 1) === 0 ? 'selected' : '' ?>>Inactiva</option>
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/cursos-materias')) ?>" class="btn btn-outline-secondary px-4 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Cancelar</span>
        </a>
        <button type="submit" class="btn btn-primary-gradient px-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>Guardar</span>
        </button>
    </div>
</form>
