<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="main-title mb-1">Gestión de Anuncios</h1>
        <p class="page-subtitle mb-0">Publicación de comunicados y avisos temporales para el plantel docente.</p>
    </div>
    <a href="<?= e(base_url('/anuncios/create')) ?>" class="btn-primary-gradient">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span>Nuevo Anuncio</span>
    </a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-success flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span class="flex-grow-1"><?= e($success) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="search-filter-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= e(base_url('/anuncios')) ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Buscar por título o contenido..." value="<?= e($filters['search']) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="nivel" class="form-select">
                    <option value="">Todos los destinatarios</option>
                    <option value="Todos" <?= $filters['nivel'] === 'Todos' ? 'selected' : '' ?>>Solo para Todos</option>
                    <option value="Inicial" <?= $filters['nivel'] === 'Inicial' ? 'selected' : '' ?>>Nivel Inicial</option>
                    <option value="Primaria" <?= $filters['nivel'] === 'Primaria' ? 'selected' : '' ?>>Nivel Primaria</option>
                    <option value="Secundaria" <?= $filters['nivel'] === 'Secundaria' ? 'selected' : '' ?>>Nivel Secundaria</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="estado" class="form-select">
                    <option value="">Cualquier estado</option>
                    <option value="publicado" <?= $filters['estado'] === 'publicado' ? 'selected' : '' ?>>Publicados</option>
                    <option value="borrador" <?= $filters['estado'] === 'borrador' ? 'selected' : '' ?>>Borradores</option>
                    <option value="archivado" <?= $filters['estado'] === 'archivado' ? 'selected' : '' ?>>Archivados</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn-search-primary flex-grow-1">Filtrar</button>
                <?php if (!empty($filters['search']) || !empty($filters['nivel']) || !empty($filters['estado'])): ?>
                    <a href="<?= e(base_url('/anuncios')) ?>" class="btn-search-reset" title="Limpiar filtros">✕</a>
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
                    <th style="width: 48px;" class="text-center">#</th>
                    <th>Título y Contenido</th>
                    <th>Destinatarios</th>
                    <th>Vigencia / Período Activo</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($announcements)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="mb-2 fs-3">📢</div>
                            <div class="fw-medium">No se encontraron anuncios registrados</div>
                            <small>Cree un nuevo comunicado para que los docentes lo visualicen en su panel.</small>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php 
                $today = date('Y-m-d');
                $n = 1;
                foreach ($announcements as $anuncio): 
                    $isVigente = ($today >= $anuncio['fecha_inicio'] && $today <= $anuncio['fecha_fin']);
                    $isFuturo = ($today < $anuncio['fecha_inicio']);
                    $isVencido = ($today > $anuncio['fecha_fin']);

                    $tipoBadge = match($anuncio['tipo']) {
                        'warning' => 'badge-subtle-warning',
                        'danger' => 'badge-subtle-danger',
                        'success' => 'badge-subtle-success',
                        default => 'badge-subtle-info'
                    };
                    $tipoNombre = match($anuncio['tipo']) {
                        'warning' => 'Aviso',
                        'danger' => 'Urgente',
                        'success' => 'Informativo',
                        default => 'General'
                    };

                    $nivelBadge = match($anuncio['nivel_destinatario']) {
                        'Inicial' => 'badge-subtle-info',
                        'Primaria' => 'badge-subtle-primary',
                        'Secundaria' => 'badge-subtle-purple',
                        default => 'badge-subtle-secondary'
                    };
                ?>
                    <tr>
                        <td class="text-center text-muted small fw-medium"><?= $n++ ?></td>
                        <td>
                            <strong class="text-dark-emphasis d-block"><?= e($anuncio['titulo']) ?></strong>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 380px;">
                                <?= e($anuncio['contenido']) ?>
                            </small>
                        </td>
                        <td>
                            <span class="badge <?= $nivelBadge ?> fw-semibold">
                                <?= e($anuncio['nivel_destinatario'] === 'Todos' ? '👥 Todos los Niveles' : '🎓 Nivel ' . $anuncio['nivel_destinatario']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="small fw-medium">
                                <?= e(date('d/m/Y', strtotime($anuncio['fecha_inicio']))) ?> 
                                <span class="text-muted">al</span> 
                                <?= e(date('d/m/Y', strtotime($anuncio['fecha_fin']))) ?>
                            </div>
                            <?php if ($anuncio['estado'] === 'publicado'): ?>
                                <?php if ($isVigente): ?>
                                    <span class="badge badge-subtle-success" style="font-size: 0.7rem;">● Activo ahora</span>
                                <?php elseif ($isFuturo): ?>
                                    <span class="badge badge-subtle-secondary" style="font-size: 0.7rem;">⏳ Programado</span>
                                <?php else: ?>
                                    <span class="badge badge-subtle-warning" style="font-size: 0.7rem;">⌛ Expirado</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $tipoBadge ?>"><?= e($tipoNombre) ?></span>
                        </td>
                        <td>
                            <?php
                            $stClass = match($anuncio['estado']) {
                                'publicado' => 'badge-subtle-success',
                                'borrador' => 'badge-subtle-secondary',
                                'archivado' => 'badge-subtle-danger',
                                default => 'badge-subtle-secondary'
                            };
                            ?>
                            <span class="badge <?= $stClass ?> rounded-pill">
                                <?= e(ucfirst((string)$anuncio['estado'])) ?>
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="action-btn-group">
                                <!-- Editar -->
                                <a href="<?= e(base_url('/anuncios/edit?id=' . $anuncio['id_anuncio'])) ?>" class="btn-action-edit btn-action-icon" title="Editar anuncio" data-bs-toggle="tooltip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                </a>

                                <!-- Alternar Publicado/Borrador -->
                                <form method="POST" action="<?= e(base_url('/anuncios/toggle')) ?>" onsubmit="return confirm('¿Desea cambiar el estado de publicación?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_anuncio" value="<?= e($anuncio['id_anuncio']) ?>">
                                    <?php if ($anuncio['estado'] === 'publicado'): ?>
                                        <input type="hidden" name="estado" value="borrador">
                                        <button type="submit" class="btn-action-danger btn-action-icon" title="Pausar anuncio" data-bs-toggle="tooltip">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                                        </button>
                                    <?php else: ?>
                                        <input type="hidden" name="estado" value="publicado">
                                        <button type="submit" class="btn-action-success btn-action-icon" title="Publicar anuncio" data-bs-toggle="tooltip">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                        </button>
                                    <?php endif; ?>
                                </form>

                                <!-- Eliminar -->
                                <form method="POST" action="<?= e(base_url('/anuncios/delete')) ?>" onsubmit="return confirm('¿Está seguro de eliminar este anuncio?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_anuncio" value="<?= e($anuncio['id_anuncio']) ?>">
                                    <button type="submit" class="btn-action-danger btn-action-icon" title="Eliminar permanentemente" data-bs-toggle="tooltip">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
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
