<?php
$isEdit = isset($announcement);
$action = $isEdit ? base_url('/anuncios/update') : base_url('/anuncios/store');
$today = date('Y-m-d');
$defaultEnd = date('Y-m-d', strtotime('+7 days'));
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-3" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="form-card-premium">
            <div class="form-card-accent-bar"></div>

            <form method="POST" action="<?= e($action) ?>" id="announcementForm">
                <?= csrf_field() ?>
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id_anuncio" value="<?= e($announcement['id_anuncio']) ?>">
                <?php endif; ?>

                <div class="p-3 p-md-4">
                    <div class="row g-4">
                        <!-- COLUMNA IZQUIERDA: MENSAJE Y CONTENIDO -->
                        <div class="col-lg-6 border-lg-end pe-lg-4" style="border-color: var(--bs-border-color, rgba(0,0,0,0.08)) !important;">
                            <div class="form-section-header mb-3 pb-2">
                                <div class="form-section-icon icon-blue" style="width: 36px; height: 36px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark-emphasis">Mensaje y Contenido del Comunicado</h6>
                                    <small class="text-muted" style="font-size: 0.775rem;">Texto principal proyectado a los docentes.</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- Título -->
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Título del Anuncio <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text py-1 px-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </span>
                                        <input type="text" name="titulo" id="announcementTitle" class="form-control" value="<?= e($announcement['titulo'] ?? '') ?>" required placeholder="Ej: Hora Cívica / Puntos Extra">
                                    </div>
                                </div>

                                <!-- Tipo / Estilo Visual -->
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Tipo / Estilo Visual <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text py-1 px-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                        </span>
                                        <select name="tipo" id="announcementType" class="form-select">
                                            <option value="info" <?= ($announcement['tipo'] ?? 'info') === 'info' ? 'selected' : '' ?>>Informativo (Azul suave institucional)</option>
                                            <option value="warning" <?= ($announcement['tipo'] ?? '') === 'warning' ? 'selected' : '' ?>>Aviso Importante (Ámbar suave)</option>
                                            <option value="success" <?= ($announcement['tipo'] ?? '') === 'success' ? 'selected' : '' ?>>Confirmación / Éxito (Verde suave)</option>
                                            <option value="danger" <?= ($announcement['tipo'] ?? '') === 'danger' ? 'selected' : '' ?>>Urgente / Crítico (Rojo suave)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Mensaje / Contenido -->
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Mensaje Detallado para los Profesores <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="contenido" id="announcementContent" class="form-control" rows="4" required placeholder="Escriba aquí el comunicado (Ej: Profesores de Educación Musical considerar puntos extra de la hora cívica)..." style="border-radius: 10px; font-size: 0.9rem;"><?= e($announcement['contenido'] ?? '') ?></textarea>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.725rem;">Se presentará como aviso superior en el panel docente.</small>
                                </div>
                            </div>
                        </div>

                        <!-- COLUMNA DERECHA: DESTINATARIOS Y VIGENCIA -->
                        <div class="col-lg-6 ps-lg-4">
                            <div class="form-section-header mb-3 pb-2">
                                <div class="form-section-icon icon-purple" style="width: 36px; height: 36px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark-emphasis">Destinatarios y Tiempo de Vigencia</h6>
                                    <small class="text-muted" style="font-size: 0.775rem;">Alcance docente y ventana de tiempo activo.</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- Destinatarios -->
                                <div class="col-sm-7">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Destinatarios <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text py-1 px-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                        </span>
                                        <select name="nivel_destinatario" id="announcementLevel" class="form-select" required>
                                            <option value="Todos" <?= ($announcement['nivel_destinatario'] ?? 'Todos') === 'Todos' ? 'selected' : '' ?>>👥 Todos los Profesores</option>
                                            <option value="Inicial" <?= ($announcement['nivel_destinatario'] ?? '') === 'Inicial' ? 'selected' : '' ?>>🧸 Solo Nivel Inicial</option>
                                            <option value="Primaria" <?= ($announcement['nivel_destinatario'] ?? '') === 'Primaria' ? 'selected' : '' ?>>📘 Solo Nivel Primaria</option>
                                            <option value="Secundaria" <?= ($announcement['nivel_destinatario'] ?? '') === 'Secundaria' ? 'selected' : '' ?>>🎓 Solo Nivel Secundaria</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-sm-5">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Estado <span class="text-danger">*</span>
                                    </label>
                                    <select name="estado" class="form-select" required>
                                        <option value="publicado" <?= ($announcement['estado'] ?? 'publicado') === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                                        <option value="borrador" <?= ($announcement['estado'] ?? '') === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                                        <option value="archivado" <?= ($announcement['estado'] ?? '') === 'archivado' ? 'selected' : '' ?>>Archivado</option>
                                    </select>
                                </div>

                                <!-- Fecha Inicio -->
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Fecha de Inicio <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text py-1 px-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        </span>
                                        <input type="date" name="fecha_inicio" class="form-control" value="<?= e($announcement['fecha_inicio'] ?? $today) ?>" required>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.725rem;">Visible desde este día.</small>
                                </div>

                                <!-- Fecha Fin -->
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold text-secondary mb-1">
                                        Fecha de Fin <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text py-1 px-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        </span>
                                        <input type="date" name="fecha_fin" class="form-control" value="<?= e($announcement['fecha_fin'] ?? $defaultEnd) ?>" required>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.725rem;">Expiración automática.</small>
                                </div>

                                <!-- VISTA PREVIA COMPACTA DEL BANNER -->
                                <div class="col-12 mt-3">
                                    <div class="p-2 px-3 rounded-3" style="background: var(--table-subheader-bg, #f8fafc); border: 1px dashed var(--bs-border-color, #dee2e6);">
                                        <div class="small fw-semibold text-muted mb-1 d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                            <span>Vista previa en vivo para profesores:</span>
                                        </div>
                                        <div class="alert py-2 px-3 d-flex align-items-center justify-content-between rounded-3 border mb-0"
                                             id="bannerPreview"
                                             style="background: #e0f2fe; border-color: rgba(56, 140, 255, 0.3) !important; color: #0369a1; min-height: 40px;">
                                            <div class="d-flex align-items-center gap-2 flex-grow-1 me-2 text-truncate">
                                                <span class="badge badge-subtle-secondary flex-shrink-0" id="previewBadge" style="font-size: 0.7rem;">Todos</span>
                                                <span class="small text-truncate" id="previewContent"><?= e($announcement['contenido'] ?? 'Escriba un mensaje para previsualizar...') ?></span>
                                            </div>
                                            <span class="text-muted small" style="cursor: default;">×</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FOOTER DE ACCIONES -->
                <div class="form-footer-action d-flex justify-content-between align-items-center py-3 px-4">
                    <a href="<?= e(base_url('/anuncios')) ?>" class="btn btn-outline-secondary px-4 py-2 d-inline-flex align-items-center gap-2 rounded-3 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                        <span>Cancelar</span>
                    </a>
                    <button type="submit" class="btn btn-primary-gradient px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        <span><?= $isEdit ? 'Actualizar Anuncio' : 'Guardar y Publicar' ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var titleInput = document.getElementById('announcementTitle');
    var contentInput = document.getElementById('announcementContent');
    var typeSelect = document.getElementById('announcementType');
    var levelSelect = document.getElementById('announcementLevel');

    var previewBadge = document.getElementById('previewBadge');
    var previewContent = document.getElementById('previewContent');
    var bannerPreview = document.getElementById('bannerPreview');

    function updatePreview() {
        if (contentInput && previewContent) {
            previewContent.textContent = contentInput.value.trim() || 'Escriba un mensaje para previsualizar...';
        }
        if (levelSelect && previewBadge) {
            previewBadge.textContent = levelSelect.value === 'Todos' ? 'Todos' : 'Nivel ' + levelSelect.value;
        }
        if (typeSelect && bannerPreview) {
            var val = typeSelect.value;
            if (val === 'warning') {
                bannerPreview.style.background = '#fffbeb';
                bannerPreview.style.borderColor = 'rgba(245, 158, 11, 0.4)';
                bannerPreview.style.color = '#b45309';
            } else if (val === 'danger') {
                bannerPreview.style.background = '#fef2f2';
                bannerPreview.style.borderColor = 'rgba(239, 68, 68, 0.4)';
                bannerPreview.style.color = '#b91c1c';
            } else if (val === 'success') {
                bannerPreview.style.background = '#f0fdf4';
                bannerPreview.style.borderColor = 'rgba(16, 185, 129, 0.4)';
                bannerPreview.style.color = '#15803d';
            } else {
                bannerPreview.style.background = '#e0f2fe';
                bannerPreview.style.borderColor = 'rgba(56, 140, 255, 0.4)';
                bannerPreview.style.color = '#0369a1';
            }
        }
    }

    if (titleInput) titleInput.addEventListener('input', updatePreview);
    if (contentInput) contentInput.addEventListener('input', updatePreview);
    if (typeSelect) typeSelect.addEventListener('change', updatePreview);
    if (levelSelect) levelSelect.addEventListener('change', updatePreview);

    updatePreview();
});
</script>
