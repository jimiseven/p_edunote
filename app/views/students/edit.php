<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="main-title mb-1">Editar Estudiante</h1>
        <p class="text-muted mb-0">Actualización de datos principales, responsable y curso actual.</p>
    </div>
    <a href="<?= e(base_url('/estudiantes')) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        <span>Volver</span>
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="POST" action="<?= e(base_url('/estudiantes/update')) ?>" class="card card-standard">
    <?= csrf_field() ?>
    <input type="hidden" name="id_estudiante" value="<?= e($student['id_estudiante']) ?>">
    <div class="card-body">
        <div class="step-container mb-4">
            <h5 class="text-primary mb-3">Datos del Estudiante</h5>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Nombres *</label><input type="text" name="nombres" class="form-control" value="<?= e($student['nombres']) ?>" required></div>
                <div class="col-md-4"><label class="form-label">Ap. Paterno *</label><input type="text" name="apellido_paterno" class="form-control" value="<?= e($student['apellido_paterno']) ?>" required></div>
                <div class="col-md-4"><label class="form-label">Ap. Materno</label><input type="text" name="apellido_materno" class="form-control" value="<?= e($student['apellido_materno']) ?>"></div>
                <div class="col-md-3"><label class="form-label">RUDE *</label><input type="text" name="rude" class="form-control" value="<?= e($student['rude']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">CI *</label><input type="text" name="ci" class="form-control" value="<?= e($student['ci']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">F. Nacimiento *</label><input type="date" name="fecha_nacimiento" class="form-control" value="<?= e($student['fecha_nacimiento']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">Genero *</label><select name="genero" class="form-select" required><option value="">Seleccionar</option><option value="Masculino" <?= $student['genero'] === 'Masculino' ? 'selected' : '' ?>>Masculino</option><option value="Femenino" <?= $student['genero'] === 'Femenino' ? 'selected' : '' ?>>Femenino</option></select></div>
                <div class="col-md-4"><label class="form-label">Pais</label><input type="text" name="pais" class="form-control" value="<?= e($student['pais']) ?>"></div>
                <div class="col-md-4"><label class="form-label">Provincia/Departamento</label><input type="text" name="provincia_departamento" class="form-control" value="<?= e($student['provincia_departamento']) ?>"></div>
                <div class="col-md-4"><label class="form-label">Curso *</label><select name="id_curso" class="form-select" required><option value="">Seleccionar</option><?php foreach ($courses as $course): ?><option value="<?= e($course['id_curso']) ?>" <?= (int)($student['id_curso'] ?? 0) === (int)$course['id_curso'] ? 'selected' : '' ?>><?= e($course['nombre']) ?></option><?php endforeach; ?></select></div>
            </div>
        </div>

        <div class="step-container border-success mb-4">
            <h5 class="text-success mb-3">Responsable Principal</h5>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Nombres *</label><input type="text" name="resp_nombres" class="form-control" value="<?= e($student['resp_nombres'] ?? '') ?>" required></div>
                <div class="col-md-4"><label class="form-label">Ap. Paterno *</label><input type="text" name="resp_apellido_paterno" class="form-control" value="<?= e($student['resp_apellido_paterno'] ?? '') ?>" required></div>
                <div class="col-md-4"><label class="form-label">Ap. Materno</label><input type="text" name="resp_apellido_materno" class="form-control" value="<?= e($student['resp_apellido_materno'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">CI *</label><input type="text" name="resp_ci" class="form-control" value="<?= e($student['resp_ci'] ?? '') ?>" required></div>
                <div class="col-md-3"><label class="form-label">F. Nacimiento</label><input type="date" name="resp_fecha_nacimiento" class="form-control" value="<?= e($student['resp_fecha_nacimiento'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">Parentesco *</label><select name="resp_parentesco" class="form-select" required><?php foreach (['Padre','Madre','Tutor','Otro'] as $p): ?><option value="<?= e($p) ?>" <?= ($student['resp_parentesco'] ?? '') === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-3"><label class="form-label">Celular</label><input type="text" name="resp_celular" class="form-control" value="<?= e($student['resp_celular'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Grado de Instruccion</label><input type="text" name="resp_grado_instruccion" class="form-control" value="<?= e($student['resp_grado_instruccion'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Idioma Frecuente</label><input type="text" name="resp_idioma_frecuente" class="form-control" value="<?= e($student['resp_idioma_frecuente'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Ocupacion</label><input type="text" name="resp_ocupacion" class="form-control" value="<?= e($student['resp_ocupacion'] ?? '') ?>"></div>
                <div class="col-md-8"><label class="form-label">Direccion</label><input type="text" name="resp_direccion" class="form-control" value="<?= e($student['resp_direccion'] ?? '') ?>"></div>
                <div class="col-md-4 d-flex align-items-end gap-3"><label><input type="checkbox" name="resp_vive_con_estudiante" <?= !empty($student['resp_vive_con_estudiante']) ? 'checked' : '' ?>> Vive con estudiante</label><label><input type="checkbox" name="resp_autorizado_recoger" <?= !empty($student['resp_autorizado_recoger']) ? 'checked' : '' ?>> Puede recoger</label></div>
            </div>
        </div>

        <div class="step-container border-warning mb-4">
            <h5 class="text-warning mb-3">Discapacidad y Dificultades de Aprendizaje</h5>
            <div class="row g-3">
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="dif_tiene_dificultad" id="edit_dif_switch" value="1" <?= (!empty($student['dificultades']['tiene_dificultad']) || (!empty($student['dificultades']) && ($student['dificultades']['auditiva'] !== 'ninguna' || $student['dificultades']['visual'] !== 'ninguna' || $student['dificultades']['intelectual'] !== 'ninguna' || $student['dificultades']['fisico_motora'] !== 'ninguna' || $student['dificultades']['psiquica_mental'] !== 'ninguna' || $student['dificultades']['autista'] !== 'ninguna'))) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="edit_dif_switch">¿El estudiante presenta alguna discapacidad o dificultad de aprendizaje?</label>
                    </div>
                    <small class="text-muted ms-4">Al seleccionar cualquier grado diferente de "Ninguna", el sistema marcará automáticamente la condición de discapacidad.</small>
                </div>
                <?php 
                $dif = $student['dificultades'] ?? [];
                $editAreas = [
                    'dif_auditiva' => ['key' => 'auditiva', 'label' => 'Auditiva'],
                    'dif_visual' => ['key' => 'visual', 'label' => 'Visual'],
                    'dif_intelectual' => ['key' => 'intelectual', 'label' => 'Intelectual'],
                    'dif_fisico_motora' => ['key' => 'fisico_motora', 'label' => 'Físico motora'],
                    'dif_psiquica_mental' => ['key' => 'psiquica_mental', 'label' => 'Psíquica mental'],
                    'dif_autista' => ['key' => 'autista', 'label' => 'Autista (TEA)'],
                ];
                foreach ($editAreas as $name => $meta): 
                    $val = $dif[$meta['key']] ?? 'ninguna';
                ?>
                    <div class="col-md-4">
                        <label class="form-label small text-secondary fw-semibold"><?= e($meta['label']) ?></label>
                        <select name="<?= e($name) ?>" class="form-select edit-dif-select" onchange="document.getElementById('edit_dif_switch').checked = Array.from(document.querySelectorAll('.edit-dif-select')).some(s => s.value !== 'ninguna');">
                            <option value="ninguna" <?= $val === 'ninguna' ? 'selected' : '' ?>>Ninguna</option>
                            <option value="leve" <?= $val === 'leve' ? 'selected' : '' ?>>Leve</option>
                            <option value="grave" <?= $val === 'grave' ? 'selected' : '' ?>>Grave</option>
                            <option value="muy_grave" <?= $val === 'muy_grave' ? 'selected' : '' ?>>Muy grave</option>
                            <option value="multiple" <?= $val === 'multiple' ? 'selected' : '' ?>>Múltiple</option>
                        </select>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/estudiantes')) ?>" class="btn btn-outline-secondary px-4 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Cancelar</span>
        </a>
        <button type="submit" class="btn btn-primary-gradient px-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>Guardar Cambios</span>
        </button>
    </div>
</form>
