<?php
$cursoAsesorLabel = $advisory['nivel'] . ' ' . $advisory['grado'] . '° ' . $advisory['paralelo'];
?>
<div class="page-header">
    <div>
        <h1 class="main-title mb-1">Nueva Actividad de Cobro</h1>
        <p class="page-subtitle">Registre una cuota o actividad financiera para su curso asesorado: <strong><?= e($cursoAsesorLabel) ?></strong>.</p>
    </div>
    <a href="<?= e(base_url('/docente/finanzas')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3">Volver</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
        <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="POST" action="<?= e(base_url('/docente/finanzas/store')) ?>" class="card card-standard">
    <?= csrf_field() ?>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Curso Asesorado</label>
                <div class="form-control bg-body-tertiary fw-semibold">
                    <?= e($cursoAsesorLabel) ?> (<?= (int) $advisory['total_estudiantes'] ?> alum.)
                </div>
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-semibold text-secondary">Título de la Actividad <span class="text-danger">*</span></label>
                <input type="text" name="titulo" class="form-control" maxlength="150" required
                       placeholder="Ej: Cuota de convivio / Material de aula">
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary">Monto por Alumno (Bs.) <span class="text-danger">*</span></label>
                <input type="number" name="monto_unitario" class="form-control" step="0.01" min="0" required value="0.00">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Fecha de Actividad</label>
                <input type="date" name="fecha_actividad" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Fecha Límite de Cobro</label>
                <input type="date" name="fecha_limite" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold text-secondary">Descripción / Detalle</label>
                <textarea name="descripcion" class="form-control" rows="3" placeholder="Explique brevemente el motivo del cobro..."></textarea>
            </div>
        </div>
    </div>

    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="<?= e(base_url('/docente/finanzas')) ?>" class="btn btn-outline-secondary px-4">Cancelar</a>
        <button type="submit" class="btn btn-primary-gradient px-4">Crear Actividad</button>
    </div>
</form>
