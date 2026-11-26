<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="main-title mb-1">Editar Anuncio</h1>
        <p class="page-subtitle mb-0">Modificación de fechas, destinatarios o contenido del anuncio.</p>
    </div>
    <a href="<?= e(base_url('/anuncios')) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        <span>Volver a Anuncios</span>
    </a>
</div>

<?php require BASE_PATH . '/app/views/anuncios/form.php'; ?>
