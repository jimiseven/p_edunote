<div class="page-header">
    <div>
        <h1 class="main-title mb-1">Nueva Actividad de Cobro</h1>
        <p class="page-subtitle">Defina una actividad financiera institucional o para un curso específico.</p>
    </div>
    <a href="<?= e(base_url('/finanzas')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3">Volver</a>
</div>

<?= view_partial('finanzas/form', [
    'gestiones' => $gestiones,
    'activeGestionId' => $activeGestionId,
    'courses' => $courses,
    'error' => $error,
]) ?>
