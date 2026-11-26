<div class="page-header">
    <div>
        <h1 class="main-title mb-1">Editar Actividad de Cobro</h1>
        <p class="page-subtitle">Actualice los datos, monto unitario o estado de la actividad.</p>
    </div>
    <a href="<?= e(base_url('/finanzas/actividad?id=' . $activity['id_actividad'])) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3">Volver al Detalle</a>
</div>

<?= view_partial('finanzas/form', [
    'activity' => $activity,
    'gestiones' => $gestiones,
    'courses' => $courses,
    'error' => $error,
]) ?>
