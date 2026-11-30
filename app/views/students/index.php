<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Listado de Estudiantes</h1>
        <p class="page-subtitle">Gestión integral de estudiantes, responsables y matrículas activas.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= e(base_url('/estudiantes/importar')) ?>"
           class="btn btn-outline-success px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2 shadow-sm"
           data-shortcut-import="Alt+I"
           data-bs-toggle="tooltip"
           data-bs-trigger="hover"
           title="Importar estudiantes desde Excel o CSV (Atajo: Alt+I)">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
            <span>Importar Excel / CSV</span>
        </a>
        <a href="<?= e(base_url('/estudiantes/create')) ?>"
           class="btn-primary-gradient"
           data-shortcut-new="Alt+N"
           data-bs-toggle="tooltip"
           data-bs-trigger="hover"
           title="Registrar nuevo estudiante (Atajo: Alt+N)">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Nuevo Estudiante</span>
        </a>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-success flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span class="flex-grow-1"><?= e($success) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="search-filter-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(base_url('/estudiantes')) ?>" class="row g-2 align-items-center">
            <div class="col-md-8 col-lg-9">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </span>
                    <input type="text"
                           name="search"
                           class="form-control border-start-0 border-end-0 ps-0"
                           data-shortcut-search="/ o Alt+B"
                           data-bs-toggle="tooltip"
                           data-bs-trigger="hover"
                           title="Buscar por nombre y apellidos combinados, CI, RUDE, curso o tutor (Atajo: / o Alt+B)"
                           placeholder="Buscar por nombre y apellidos (ej: martinez lopez), CI, RUDE, curso o tutor..."
                           value="<?= e($search) ?>">
                    <span class="input-group-text bg-transparent border-start-0 text-muted py-0"
                          data-bs-toggle="tooltip"
                          data-bs-trigger="hover"
                          title="Presiona / o Alt+B para enfocar la búsqueda">
                        <kbd class="bg-light text-secondary border px-2 py-1 small">/</kbd>
                    </span>
                </div>
            </div>
            <div class="col-md-4 col-lg-3 d-flex gap-2">
                <button type="submit"
                        class="btn-search-primary flex-grow-1"
                        data-bs-toggle="tooltip"
                        data-bs-trigger="hover"
                        title="Ejecutar búsqueda (Atajo: Enter)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <span>Buscar</span>
                </button>
                <?php if (!empty($search)): ?>
                    <a href="<?= e(base_url('/estudiantes')) ?>"
                       class="btn-search-reset"
                       data-shortcut-clear="Alt+L / Esc"
                       data-bs-toggle="tooltip"
                       data-bs-trigger="hover"
                       title="Limpiar búsqueda (Atajo: Alt+L o Esc)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        <span>Limpiar</span>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card-standard overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>CI</th>
                    <th>RUDE</th>
                    <th>Curso Actual</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="mb-2 fs-3">🔍</div>
                            <div class="fw-medium">No se encontraron estudiantes registrados</div>
                            <small>Intenta con otros criterios de búsqueda o registra un nuevo estudiante.</small>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <strong class="text-dark-emphasis"><?= e(trim($student['apellido_paterno'] . ' ' . $student['apellido_materno'])) ?></strong>, <?= e($student['nombres']) ?>
                        </td>
                        <td><span class="badge badge-subtle-secondary"><?= e($student['ci'] ?: 'Sin CI') ?></span></td>
                        <td><small class="text-muted font-monospace"><?= e($student['rude'] ?: '-') ?></small></td>
                        <td>
                            <?php if (!empty($student['nivel'])): ?>
                                <span class="badge badge-subtle-primary"><?= e($student['nivel'] . ' ' . $student['grado'] . '° ' . $student['paralelo']) ?></span>
                            <?php else: ?>
                                <span class="text-muted small">Sin matrícula</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($student['resp_nombres'])): ?>
                                <div class="fw-medium small"><?= e(trim($student['resp_nombres'] . ' ' . $student['resp_apellido_paterno'] . ' ' . $student['resp_apellido_materno'])) ?></div>
                                <div class="d-flex align-items-center gap-1 mt-1">
                                    <span class="badge badge-subtle-info" style="font-size: 0.7rem;"><?= e($student['parentesco']) ?></span>
                                    <?php if (!empty($student['resp_celular'])): ?>
                                        <small class="text-muted">· <?= e($student['resp_celular']) ?></small>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small">Sin responsable</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $student['estado'] === 'activo' || $student['estado'] === 'ACTIVO' ? 'badge-subtle-success' : 'badge-subtle-secondary' ?> rounded-pill">
                                <?= e(ucfirst((string)$student['estado'])) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="action-btn-group">
                                <a href="<?= e(base_url('/estudiantes/show?id=' . $student['id_estudiante'])) ?>" class="btn-action-view btn-action-icon" title="Ver ficha completa" data-bs-toggle="tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </a>
                                <a href="<?= e(base_url('/estudiantes/show?id=' . $student['id_estudiante'] . '&tab=historial')) ?>" class="btn-action-success btn-action-icon" title="Ver historial académico" data-bs-toggle="tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                                </a>
                                <a href="<?= e(base_url('/estudiantes/edit?id=' . $student['id_estudiante'])) ?>" class="btn-action-edit btn-action-icon" title="Editar estudiante" data-bs-toggle="tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                </a>
                                <form method="POST" action="<?= e(base_url('/estudiantes/delete')) ?>" onsubmit="return confirm('¿Está seguro de retirar a este estudiante?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_estudiante" value="<?= e($student['id_estudiante']) ?>">
                                    <button type="submit" class="btn-action-danger btn-action-icon" title="Retirar estudiante" data-bs-toggle="tooltip">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="18" y1="8" x2="23" y2="13"></line><line x1="23" y1="8" x2="18" y2="13"></line></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
