<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="main-title mb-1">Panel de Reportes</h1>
        <p class="text-muted mb-0">Listado y administración de todos los reportes configurados en el sistema.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if (has_role(['Administrador', 'Secretaria'])): ?>
            <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#modalTipoReporte"
                    style="background: linear-gradient(135deg, #2563eb, #3b82f6); border: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span class="fw-semibold">Nuevo Reporte</span>
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-success"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span><?= e($success) ?></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?= e($error) ?></span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Quick Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="report-stat-card">
            <div class="report-stat-icon primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Total Reportes Creados</div>
                <div class="fs-4 fw-bold mb-0" style="color: var(--main-title);"><?= (int)($stats['total'] ?? count($reportes)) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="report-stat-card">
            <div class="report-stat-icon info">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Información Personal</div>
                <div class="fs-4 fw-bold mb-0" style="color: var(--main-title);"><?= (int)($stats['estudiantiles'] ?? 0) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="report-stat-card">
            <div class="report-stat-icon success">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Reportes Académicos</div>
                <div class="fs-4 fw-bold mb-0" style="color: var(--main-title);"><?= (int)($stats['academicos'] ?? 0) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="report-card">
    <div class="card-header bg-transparent py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fs-6">Listado de Reportes</span>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2"><?= count($reportes) ?></span>
        </div>
        <div class="d-flex align-items-center gap-2" style="min-width: 260px; max-width: 380px; width: 100%;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-body border-end-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </span>
                <input type="text" id="reportSearch" class="form-control border-start-0" placeholder="Buscar reporte por nombre o creador..." onkeyup="filterReportTable()">
            </div>
        </div>
    </div>

    <?php if (empty($reportes)): ?>
        <div class="card-body text-center py-5">
            <div class="mb-3 text-muted">
                <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="opacity-50"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <h5 class="fw-semibold mb-1">Aún no hay reportes creados</h5>
            <p class="text-muted small mb-3">Haz clic en "Nuevo Reporte" para crear un reporte de información personal o académico.</p>
            <?php if (has_role(['Administrador', 'Secretaria'])): ?>
                <button type="button" class="btn btn-primary btn-sm px-3 rounded-pill d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTipoReporte">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Crear Primer Reporte</span>
                </button>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="reportesTable">
                <thead style="background: var(--table-subheader-bg);">
                    <tr class="text-secondary small fw-bold">
                        <th style="width: 48px;" class="text-center">#</th>
                        <th>Nombre del Reporte</th>
                        <th>Tipo</th>
                        <th>Creador</th>
                        <th>Fecha de Registro</th>
                        <th class="text-end pe-4" style="min-width: 200px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $n = 1; foreach ($reportes as $r): ?>
                        <tr>
                            <td class="text-center text-muted small fw-medium"><?= $n++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-2 p-1 <?= in_array($r['tipo_base'] ?? '', ['personal', 'info_estudiantil'], true) ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' ?> d-flex align-items-center justify-content-center" style="width:32px; height:32px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    </div>
                                    <div>
                                        <a href="<?= e(base_url('/reportes/ver?id=' . $r['id_reporte'])) ?>" class="fw-bold text-decoration-none text-body">
                                            <?= e(!empty($r['nombre']) ? $r['nombre'] : 'Reporte #' . $r['id_reporte']) ?>
                                        </a>
                                        <?php if (!empty($r['descripcion'])): ?>
                                            <div class="text-muted small text-truncate" style="max-width: 320px;"><?= e($r['descripcion']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if (in_array($r['tipo_base'] ?? '', ['personal', 'info_estudiantil'], true)): ?>
                                    <span class="badge-pill-soft-blue">Información Personal</span>
                                <?php else: ?>
                                    <span class="badge-pill-soft-purple">Académico</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1 small text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <span><?= e($r['creador'] ?? 'Sistema') ?></span>
                                </div>
                            </td>
                            <td class="small text-muted">
                                <?= e(date('d/m/Y H:i', strtotime($r['created_at']))) ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="action-btn-group">
                                    <!-- Ver -->
                                    <a href="<?= e(base_url('/reportes/ver?id=' . $r['id_reporte'])) ?>" class="btn-action-view btn-action-icon" title="Ver Reporte" data-bs-toggle="tooltip">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    <!-- Editar -->
                                    <?php if (has_role(['Administrador', 'Secretaria'])): ?>
                                        <a href="<?= e(base_url('/reportes/constructor?editar=' . $r['id_reporte'])) ?>" class="btn-action-edit btn-action-icon" title="Editar Reporte" data-bs-toggle="tooltip">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        </a>
                                        <!-- Borrar -->
                                        <a href="<?= e(base_url('/reportes/eliminar?id=' . $r['id_reporte'])) ?>" class="btn-action-danger btn-action-icon" title="Borrar Reporte" data-bs-toggle="tooltip" onclick="return confirm('¿Está seguro de borrar permanentemente este reporte?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL: SELECCIONAR TIPO DE REPORTE -->
<div class="modal fade" id="modalTipoReporte" tabindex="-1" aria-labelledby="modalTipoReporteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-bottom py-3 px-4 bg-body-tertiary">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalTipoReporteLabel" style="color: var(--main-title);">Nuevo Reporte</h5>
                    <p class="text-muted small mb-0">Selecciona el tipo de reporte que deseas configurar</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <!-- Opción 1: Reporte de Información Personal -->
                    <div class="col-md-6">
                        <div class="card h-100 border p-3 rounded-4 shadow-sm report-type-card transition-all" style="cursor: pointer;"
                             onclick="window.location.href='<?= e(base_url('/reportes/constructor?tipo=personal')) ?>'">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-3 p-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0" style="color: #2563eb;">Información Personal</h5>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill small">Ficha del Estudiante</span>
                                </div>
                            </div>
                            <p class="text-muted small mb-3 flex-grow-1">
                                Genera reportes detallados configurando filtros por:
                            </p>
                            <ul class="list-unstyled small text-secondary mb-3">
                                <li class="mb-1">✓ <strong>Académico:</strong> Nivel, Curso, Paralelo</li>
                                <li class="mb-1">✓ <strong>Demográfico:</strong> Género, Rango de Edad</li>
                                <li class="mb-1">✓ <strong>Cultural:</strong> Pertenencia cultural, Idioma</li>
                                <li class="mb-1">✓ <strong>Salud:</strong> Discapacidad, Dificultades, Seguro</li>
                                <li class="mb-1">✓ <strong>Documentación:</strong> Carnet de Identidad, Certificado</li>
                            </ul>
                            <a href="<?= e(base_url('/reportes/constructor?tipo=personal')) ?>" class="btn btn-primary w-100 rounded-3 fw-semibold py-2">
                                Crear Reporte Personal &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Opción 2: Reporte Académico -->
                    <div class="col-md-6">
                        <div class="card h-100 border p-3 rounded-4 shadow-sm report-type-card transition-all" style="cursor: pointer;"
                             onclick="window.location.href='<?= e(base_url('/reportes/constructor?tipo=academico')) ?>'">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-3 p-3 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0" style="color: #059669;">Reporte Académico</h5>
                                    <span class="badge bg-success-subtle text-success rounded-pill small">Notas y Rendimiento</span>
                                </div>
                            </div>
                            <p class="text-muted small mb-3 flex-grow-1">
                                Analiza y evalúa el desempeño académico con filtros y columnas de:
                            </p>
                            <ul class="list-unstyled small text-secondary mb-3">
                                <li class="mb-1">✓ <strong>Trimestres:</strong> 1°, 2°, 3° y Promedio General</li>
                                <li class="mb-1">✓ <strong>Estado Final:</strong> Aprobados y Reprobados</li>
                                <li class="mb-1">✓ <strong>Materias:</strong> Aprobadas, reprobadas y detalle</li>
                                <li class="mb-1">✓ <strong>Filtros:</strong> Materia específica y notas críticas</li>
                                <li class="mb-1">✓ <strong>Cursos:</strong> Nivel, grado y paralelo</li>
                            </ul>
                            <a href="<?= e(base_url('/reportes/constructor?tipo=academico')) ?>" class="btn btn-outline-success w-100 rounded-3 fw-semibold py-2">
                                Crear Reporte Académico &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.report-type-card {
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
}
.report-type-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
    border-color: #3b82f6 !important;
}
</style>

<script>
function filterReportTable() {
    const input = document.getElementById('reportSearch');
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#reportesTable tbody tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}
</script>
