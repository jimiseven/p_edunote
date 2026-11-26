<?php
$isEdit = isset($course);
$action = $isEdit ? base_url('/cursos/update') : base_url('/cursos/store');
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= e($action) ?>" class="card card-standard">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_curso" value="<?= e($course['id_curso']) ?>">
    <?php endif; ?>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-medium text-secondary">Nivel <span class="text-danger">*</span></label>
                <select name="nivel" class="form-select" required>
                    <option value="">Seleccionar</option>
                    <?php foreach (['Inicial', 'Primaria', 'Secundaria'] as $nivel): ?>
                        <option value="<?= e($nivel) ?>" <?= ($course['nivel'] ?? '') === $nivel ? 'selected' : '' ?>><?= e($nivel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Grado <span class="text-danger">*</span></label>
                <input type="number" name="grado" class="form-control" min="1" max="6" value="<?= e($course['grado'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Paralelo <span class="text-danger">*</span></label>
                <input type="text" name="paralelo" class="form-control" maxlength="5" value="<?= e($course['paralelo'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Turno</label>
                <select name="turno" class="form-select">
                    <option value="">Sin turno</option>
                    <?php foreach (['manana' => 'Mañana', 'tarde' => 'Tarde', 'noche' => 'Noche'] as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= ($course['turno'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Estado</label>
                <select name="estado" class="form-select">
                    <option value="1" <?= (int)($course['estado'] ?? 1) === 1 ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= (int)($course['estado'] ?? 1) === 0 ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/cursos')) ?>" class="btn btn-outline-secondary px-4 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Cancelar</span>
        </a>
        <button type="submit" class="btn btn-primary-gradient px-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>Guardar</span>
        </button>
    </div>
</form>
