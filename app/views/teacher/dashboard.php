<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Mis Cursos Asignados</h1>
        <p class="page-subtitle">Listado de asignaturas y paralelos asignados para el registro de calificaciones.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if (!empty($advisory)): ?>
            <a href="<?= e(base_url('/docente/finanzas')) ?>" class="btn btn-primary-gradient btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                <span>Asesoría: <?= e($advisory['nivel'] . ' ' . $advisory['grado'] . '° ' . $advisory['paralelo']) ?> · Finanzas</span>
            </a>
        <?php endif; ?>
        <span class="badge badge-subtle-primary fs-6 px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            <span>Docente: <?= e($_SESSION['user_name'] ?? 'Usuario') ?></span>
        </span>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <?= e($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($announcements)): ?>
    <div class="mb-4 d-flex flex-column gap-2" id="teacherAnnouncementsList">
        <?php foreach ($announcements as $anuncio): ?>
            <?php
            $tipoStyle = match($anuncio['tipo']) {
                'warning' => 'background: #fffbeb; border-color: rgba(245, 158, 11, 0.35) !important; color: #b45309;',
                'danger' => 'background: #fef2f2; border-color: rgba(239, 68, 68, 0.35) !important; color: #b91c1c;',
                'success' => 'background: #f0fdf4; border-color: rgba(16, 185, 129, 0.35) !important; color: #15803d;',
                default => 'background: #e0f2fe; border-color: rgba(56, 140, 255, 0.3) !important; color: #0369a1;'
            };
            $badgeNivel = match($anuncio['nivel_destinatario']) {
                'Inicial' => 'badge-subtle-info',
                'Primaria' => 'badge-subtle-primary',
                'Secundaria' => 'badge-subtle-purple',
                default => 'badge-subtle-secondary'
            };
            $annId = (int)$anuncio['id_anuncio'];
            ?>
            <div class="alert alert-dismissible fade show shadow-sm py-2 px-3 d-flex align-items-center justify-content-between rounded-3 border mb-0 announcement-banner"
                 role="alert"
                 id="announcement-banner-<?= $annId ?>"
                 style="<?= $tipoStyle ?>">
                <div class="d-flex align-items-center gap-2 flex-grow-1 me-3">
                    <?php if ($anuncio['nivel_destinatario'] !== 'Todos'): ?>
                        <span class="badge <?= $badgeNivel ?> flex-shrink-0" style="font-size: 0.725rem;">
                            Nivel <?= e($anuncio['nivel_destinatario']) ?>
                        </span>
                    <?php endif; ?>
                    <span class="small fw-medium">
                        <?= e($anuncio['contenido']) ?>
                    </span>
                </div>
                <button type="button" class="btn-close position-static p-2" data-bs-dismiss="alert" aria-label="Cerrar"
                        onclick="sessionStorage.setItem('dismissed_announcement_<?= $annId ?>', '1')"
                        style="font-size: 0.75rem;"></button>
            </div>
            <script>
            (function() {
                if (sessionStorage.getItem('dismissed_announcement_<?= $annId ?>') === '1') {
                    var el = document.getElementById('announcement-banner-<?= $annId ?>');
                    if (el) el.style.display = 'none';
                }
            })();
            </script>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card-standard overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nivel</th>
                    <th>Curso</th>
                    <th>Materia Asignada</th>
                    <th>Gestión</th>
                    <th>Estudiantes</th>
                    <th>Estado de Carga</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($courses)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="mb-2 fs-3">📚</div>
                            <div class="fw-medium">No tiene cursos asignados actualmente</div>
                            <small>Comuníquese con administración o dirección para la asignación de materias.</small>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td>
                            <span class="badge badge-subtle-primary fw-semibold"><?= e($course['nivel']) ?></span>
                        </td>
                        <td><strong><?= e($course['grado'] . '° ' . $course['paralelo']) ?></strong></td>
                        <td>
                            <strong class="text-dark-emphasis"><?= e($course['materia']) ?></strong>
                            <?php if (!empty($course['abreviatura'])): ?>
                                <span class="badge badge-subtle-secondary ms-1 font-monospace"><?= e($course['abreviatura']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-subtle-secondary"><?= e($course['gestion'] . ' - ' . $course['anio']) ?></span></td>
                        <td><span class="fw-semibold"><?= e($course['total_estudiantes']) ?></span> alumnos</td>
                        <td>
                            <span class="badge <?= $course['estado_carga'] === 'CARGADO' ? 'badge-subtle-success' : 'badge-subtle-warning' ?> rounded-pill">
                                <?= $course['estado_carga'] === 'CARGADO' ? '✓ Notas Registradas' : 'Pendiente de Carga' ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="<?= e(base_url('/docente/notas?asignacion=' . $course['id_asignacion'])) ?>"
                               class="btn-primary-gradient py-1 px-3" style="font-size: 0.8125rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                <span>Cargar Notas</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
