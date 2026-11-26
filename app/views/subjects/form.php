<?php
$isEdit = isset($subject);
$action = $isEdit ? base_url('/materias/update') : base_url('/materias/store');
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= e($action) ?>" class="card card-standard">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?>
        <input type="hidden" name="id_materia" value="<?= e($subject['id_materia']) ?>">
    <?php endif; ?>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label small fw-medium text-secondary">Nombre de Materia <span class="text-danger">*</span></label>
                <input type="text" name="nombre" class="form-control" maxlength="150" value="<?= e($subject['nombre'] ?? '') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Abreviatura</label>
                <input type="text" name="abreviatura" class="form-control" maxlength="30" value="<?= e($subject['abreviatura'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium text-secondary">Materia Padre</label>
                <select name="id_materia_padre" class="form-select">
                    <option value="">Sin materia padre</option>
                    <?php foreach ($parents as $parent): ?>
                        <option value="<?= e($parent['id_materia']) ?>" <?= (int)($subject['id_materia_padre'] ?? 0) === (int)$parent['id_materia'] ? 'selected' : '' ?>>
                            <?= e($parent['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted" style="font-size: 0.75rem;">Solo se usa si marca submateria.</small>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-medium text-secondary">Estado</label>
                <select name="estado" class="form-select">
                    <option value="1" <?= (int)($subject['estado'] ?? 1) === 1 ? 'selected' : '' ?>>Activa</option>
                    <option value="0" <?= (int)($subject['estado'] ?? 1) === 0 ? 'selected' : '' ?>>Inactiva</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label small fw-medium text-secondary">Descripción</label>
                <input type="text" name="descripcion" class="form-control" maxlength="255" value="<?= e($subject['descripcion'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="es_submateria" id="es_submateria" <?= (int)($subject['es_submateria'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label fw-medium" for="es_submateria">Es submateria</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="es_extra" id="es_extra" <?= (int)($subject['es_extra'] ?? 0) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label fw-medium" for="es_extra">Materia extra</label>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/materias')) ?>" class="btn btn-outline-secondary px-4 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Cancelar</span>
        </a>
        <button type="submit" class="btn btn-primary-gradient px-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>Guardar</span>
        </button>
    </div>
</form>
