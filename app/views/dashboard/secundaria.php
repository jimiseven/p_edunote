<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Nivel Secundaria</h1>
        <p class="page-subtitle"><?= $totalCursos ?> cursos activos · <?= $totalEstudiantes ?> estudiantes matriculados</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="level-switcher-nav me-1">
            <a href="<?= e(base_url('/dashboard/inicial')) ?>" class="level-pill">Inicial</a>
            <a href="<?= e(base_url('/dashboard/primaria')) ?>" class="level-pill">Primaria</a>
            <a href="<?= e(base_url('/dashboard/secundaria')) ?>" class="level-pill active">Secundaria</a>
        </div>
        <a href="<?= e(base_url('/dashboard')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Volver al Panel</span>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            </div>
            <div>
                <div class="text-muted small">Cursos Activos</div>
                <div class="fs-4 fw-bold"><?= e($totalCursos) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-2 bg-success-subtle text-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <div class="text-muted small">Total Estudiantes</div>
                <div class="fs-4 fw-bold"><?= e($totalEstudiantes) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-2 bg-info-subtle text-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
            </div>
            <div>
                <div class="text-muted small">Género (H / M)</div>
                <div class="fs-4 fw-bold"><?= e($totalHombres) ?> / <?= e($totalMujeres) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card-standard overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Curso / Grado</th>
                    <th class="text-center">Total Estudiantes</th>
                    <th class="text-center">Hombres</th>
                    <th class="text-center">Mujeres</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cursos)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No hay cursos registrados para este nivel.</td>
                    </tr>
                <?php else: $n = 1; foreach ($cursos as $curso): ?>
                    <tr>
                        <td class="text-muted fw-medium"><?= $n++ ?></td>
                        <td>
                            <strong class="text-dark-emphasis fs-6"><?= e($curso['grado'] . '° ' . $curso['paralelo']) ?></strong>
                        </td>
                        <td class="text-center fw-bold fs-6">
                            <?= e($curso['total_estudiantes']) ?>
                            <small class="text-muted fw-normal d-block" style="font-size: 0.72rem;">alumnos</small>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-subtle-primary px-2 py-1 fw-semibold"><?= (int)$curso['hombres'] ?> H</span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-subtle-info px-2 py-1 fw-semibold"><?= (int)$curso['mujeres'] ?> M</span>
                        </td>
                        <td class="text-end">
                            <div class="action-btn-group">
                                <a href="<?= e(base_url('/ver-curso?curso=' . $curso['id_curso'])) ?>" class="btn-view-centralizador" title="Ver centralizador de notas de <?= e($curso['grado'] . '° ' . $curso['paralelo']) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                    <span>Ver Centralizador</span>
                                </a>
                                <a href="<?= e(base_url('/boletin?id_curso=' . $curso['id_curso'])) ?>" class="btn-view-boletin" title="Ver boletín de calificaciones de <?= e($curso['grado'] . '° ' . $curso['paralelo']) ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                    <span>Boletín</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
