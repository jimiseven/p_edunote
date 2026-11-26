<div class="page-header">
    <div>
        <h1 class="main-title mb-1">Asignación de Docentes</h1>
        <p class="page-subtitle">Relación de docentes con cursos, materias y gestión escolar activa.</p>
    </div>
    <a href="<?= e(base_url('/docentes-asignaciones/create')) ?>" class="btn-primary-gradient">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Nueva Asignación</span>
    </a>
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
        <form method="GET" action="<?= e(base_url('/docentes-asignaciones')) ?>" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="nivel" class="form-select">
                    <option value="">Todos los niveles</option>
                    <?php foreach (['Inicial', 'Primaria', 'Secundaria'] as $nivel): ?>
                        <option value="<?= e($nivel) ?>" <?= ($filters['nivel'] ?? '') === $nivel ? 'selected' : '' ?>><?= e($nivel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Buscar docente, CI o materia..." value="<?= e($filters['search'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn-search-primary flex-grow-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                    <span>Filtrar</span>
                </button>
                <?php if (!empty($filters['nivel']) || !empty($filters['search'])): ?>
                    <a href="<?= e(base_url('/docentes-asignaciones')) ?>" class="btn-search-reset" title="Limpiar filtros">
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
                    <th>Docente</th>
                    <th>Curso</th>
                    <th>Materia</th>
                    <th>Gestión</th>
                    <th>Carga</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($assignments)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="mb-2 fs-3">🔍</div>
                            <div class="fw-medium">No hay docentes asignados</div>
                            <small>Utiliza el botón superior para realizar una asignación docente.</small>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($assignments as $assignment): ?>
                    <tr>
                        <td>
                            <strong class="text-dark-emphasis"><?= e(trim($assignment['apellidos'] . ', ' . $assignment['nombres'])) ?></strong>
                            <br><small class="text-muted">CI: <?= e($assignment['ci']) ?></small>
                        </td>
                        <td>
                            <span class="badge badge-subtle-primary fw-semibold">
                                <?= e($assignment['nivel'] . ' ' . $assignment['grado'] . '° ' . $assignment['paralelo']) ?>
                            </span>
                        </td>
                        <td>
                            <strong class="text-dark-emphasis"><?= e($assignment['materia']) ?></strong>
                        </td>
                        <td><span class="badge badge-subtle-secondary"><?= e(trim(($assignment['gestion'] ?? $assignment['gestion_nombre'] ?? '') . ' ' . ($assignment['anio'] ?? ''))) ?></span></td>
                        <td>
                            <?php if (!empty($assignment['horas_semanales'])): ?>
                                <span class="badge badge-subtle-info"><?= (int)$assignment['horas_semanales'] ?> hrs</span>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= (int)$assignment['estado'] === 1 ? 'badge-subtle-success' : 'badge-subtle-secondary' ?> rounded-pill">
                                <?= (int)$assignment['estado'] === 1 ? 'Activa' : 'Inactiva' ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="action-btn-group">
                                <a href="<?= e(base_url('/docentes-asignaciones/edit?id=' . $assignment['id_asignacion'])) ?>" class="btn-action-edit btn-action-icon" title="Editar asignación" data-bs-toggle="tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                </a>
                                <form method="POST" action="<?= e(base_url('/docentes-asignaciones/status')) ?>" onsubmit="return confirm('¿Desea cambiar el estado de esta asignación docente?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_asignacion" value="<?= e($assignment['id_asignacion']) ?>">
                                    <input type="hidden" name="estado" value="<?= (int)$assignment['estado'] === 1 ? 0 : 1 ?>">
                                    <?php if ((int)$assignment['estado'] === 1): ?>
                                        <button type="submit" class="btn-action-danger btn-action-icon" title="Inactivar asignación" data-bs-toggle="tooltip">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn-action-success btn-action-icon" title="Activar asignación" data-bs-toggle="tooltip">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
