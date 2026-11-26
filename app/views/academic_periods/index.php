<div class="page-header">
    <div>
        <h1 class="main-title mb-1">Control de Trimestres</h1>
        <p class="page-subtitle">Habilita uno o más trimestres para la carga de notas y ajusta sus fechas de inicio y cierre.</p>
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
        <form method="GET" action="<?= e(base_url('/trimestres')) ?>" class="row g-2 align-items-center">
            <div class="col-md-9 col-lg-10">
                <div class="input-group">
                    <span class="input-group-text bg-transparent text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </span>
                    <select name="gestion" class="form-select border-start-0">
                        <?php foreach ($gestiones as $gestion): ?>
                            <option value="<?= e($gestion['id_gestion']) ?>" <?= (int) $gestion['id_gestion'] === (int) $idGestion ? 'selected' : '' ?>>
                                Gestión <?= e($gestion['nombre']) ?> - Año <?= e($gestion['anio']) ?> (<?= e($gestion['estado']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-lg-2 d-grid">
                <button type="submit" class="btn-search-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <span>Consultar</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card-standard overflow-hidden">
    <div class="card-body p-0">
        <?php if (empty($trimestres)): ?>
            <div class="text-center py-5 text-muted">
                <div class="mb-2 fs-3">📅</div>
                <div class="fw-medium">No hay trimestres configurados para esta gestión</div>
            </div>
        <?php else: ?>
            <form method="POST" action="<?= e(base_url('/trimestres/update')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id_gestion" value="<?= e($idGestion) ?>">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Trimestre Académico</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Estado para Carga</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trimestres as $trimestre): ?>
                                <tr>
                                    <td>
                                        <strong class="text-dark-emphasis"><?= e($trimestre['nombre']) ?></strong>
                                        <br><small class="text-muted">Período evaluativo N° <?= e($trimestre['numero']) ?></small>
                                    </td>
                                    <td>
                                        <input type="date" class="form-control form-control-sm rounded-2" name="trimestres[<?= e($trimestre['id_trimestre']) ?>][fecha_inicio]" value="<?= e($trimestre['fecha_inicio'] ?? '') ?>" style="max-width: 170px;">
                                    </td>
                                    <td>
                                        <input type="date" class="form-control form-control-sm rounded-2" name="trimestres[<?= e($trimestre['id_trimestre']) ?>][fecha_fin]" value="<?= e($trimestre['fecha_fin'] ?? '') ?>" style="max-width: 170px;">
                                    </td>
                                    <td>
                                        <span class="badge <?= (int)$trimestre['esta_activo'] === 1 ? 'badge-subtle-success' : 'badge-subtle-secondary' ?> rounded-pill">
                                            <?= (int)$trimestre['esta_activo'] === 1 ? '✓ Habilitado para Docentes' : '✕ Bloqueado' ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="action-btn-group">
                                            <?php if ((int)$trimestre['esta_activo'] === 1): ?>
                                                <button type="submit" name="toggle_id" value="<?= e($trimestre['id_trimestre']) ?>" class="btn-action-danger btn-action-icon" title="Inactivar trimestre" data-bs-toggle="tooltip">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" name="toggle_id" value="<?= e($trimestre['id_trimestre']) ?>" class="btn-action-success btn-action-icon" title="Activar trimestre" data-bs-toggle="tooltip">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-transparent border-top p-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        <span>Guardar Fechas de Trimestres</span>
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
