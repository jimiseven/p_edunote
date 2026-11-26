<!-- Print-Only Header -->
<div class="report-print-header d-none">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h3 class="mb-0 fw-bold">EDUNOTE &mdash; REPORTE ACADÉMICO</h3>
            <p class="mb-0 text-muted small">Sistema de Información y Gestión Educativa</p>
        </div>
        <div class="text-end small">
            <div><strong>Emisión:</strong> <?= date('d/m/Y H:i') ?></div>
            <div><strong>Total registros:</strong> <?= count($resultados) ?></div>
        </div>
    </div>
    <h4 class="fw-bold mt-2 mb-1"><?= e($reporte['nombre'] ?: 'Reporte #' . $reporte['id_reporte']) ?></h4>
    <?php if (!empty($reporte['descripcion'])): ?>
        <p class="text-muted small mb-0"><?= e($reporte['descripcion']) ?></p>
    <?php endif; ?>
</div>

<!-- On-Screen Header Card -->
<div class="report-card p-4 mb-4 shadow-sm no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge-pill-soft-blue">
                    <?= e($reporte['tipo_base'] === 'info_estudiantil' ? 'Información Estudiantil' : $reporte['tipo_base']) ?>
                </span>
                <span class="text-muted small">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Creado el <?= e(date('d/m/Y H:i', strtotime($reporte['created_at'] ?? 'now'))) ?>
                </span>
                <?php if (!empty($reporte['creador'])): ?>
                    <span class="text-muted small">
                        &bull; Por: <strong><?= e($reporte['creador']) ?></strong>
                    </span>
                <?php endif; ?>
            </div>
            <h1 class="main-title mb-1 fs-3"><?= e($reporte['nombre'] ?: 'Reporte #' . $reporte['id_reporte']) ?></h1>
            <?php if (!empty($reporte['descripcion'])): ?>
                <p class="text-muted mb-0 small"><?= e($reporte['descripcion']) ?></p>
            <?php endif; ?>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(base_url('/reportes/excel?id=' . $reporte['id_reporte'])) ?>" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 shadow-sm px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Descargar Excel</span>
            </a>
            <a href="<?= e(base_url('/reportes/pdf?id=' . $reporte['id_reporte'])) ?>" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1 shadow-sm px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                <span>Descargar PDF</span>
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1 px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Imprimir</span>
            </button>
            <?php if (has_role(['Administrador', 'Secretaria'])): ?>
                <a href="<?= e(base_url('/reportes/constructor?editar=' . $reporte['id_reporte'])) ?>" class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1 px-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    <span>Editar Filtros</span>
                </a>
            <?php endif; ?>
            <a href="<?= e(base_url('/reportes')) ?>" class="btn btn-outline-secondary btn-sm px-3">
                ← Volver
            </a>
        </div>
    </div>
</div>

<!-- KPI Summary Cards -->
<?php if (!empty($resultados)): ?>
    <div class="row g-3 mb-4 no-print">
        <div class="col-6 col-md-3">
            <div class="report-stat-card py-2 px-3">
                <div class="report-stat-icon primary" style="width:38px; height:38px; font-size:1.1rem;">
                    👥
                </div>
                <div>
                    <div class="text-muted small" style="font-size:0.75rem;">Total Registros</div>
                    <div class="fw-bold fs-5 mb-0" style="color:var(--main-title);"><?= count($resultados) ?></div>
                </div>
            </div>
        </div>

        <?php if (!empty($metricas['has_genero'])): ?>
            <div class="col-6 col-md-3">
                <div class="report-stat-card py-2 px-3">
                    <div class="report-stat-icon info" style="width:38px; height:38px; font-size:1.1rem;">
                        ⚧️
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size:0.75rem;">Varones / Mujeres</div>
                        <div class="fw-bold fs-6 mb-0">
                            ♂ <?= $metricas['varones'] ?> / ♀ <?= $metricas['mujeres'] ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($metricas['has_estado'])): ?>
            <div class="col-6 col-md-3">
                <div class="report-stat-card py-2 px-3">
                    <div class="report-stat-icon success" style="width:38px; height:38px; font-size:1.1rem;">
                        ✅
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size:0.75rem;">Aprobados / Reprobados</div>
                        <div class="fw-bold fs-6 mb-0">
                            <span class="text-success"><?= $metricas['aprobados'] ?></span> /
                            <span class="text-danger"><?= $metricas['reprobados'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($metricas['promedio_general'] !== null): ?>
            <div class="col-6 col-md-3">
                <div class="report-stat-card py-2 px-3">
                    <div class="report-stat-icon warning" style="width:38px; height:38px; font-size:1.1rem;">
                        📊
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size:0.75rem;">Promedio General</div>
                        <div class="fw-bold fs-5 mb-0 text-primary">
                            <?= number_format($metricas['promedio_general'], 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Results Card -->
<?php if (empty($resultados)): ?>
    <div class="report-card p-5 text-center shadow-sm">
        <div class="mb-3 text-muted">
            <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="opacity-50"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        </div>
        <h5 class="fw-semibold mb-1">No se encontraron resultados</h5>
        <p class="text-muted small mb-3">No existen registros en la gestión activa que coincidan con los filtros configurados en esta plantilla.</p>
        <?php if (has_role(['Administrador', 'Secretaria'])): ?>
            <a href="<?= e(base_url('/reportes/constructor?editar=' . $reporte['id_reporte'])) ?>" class="btn btn-primary btn-sm px-3 rounded-pill">
                Modificar Filtros del Reporte
            </a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="report-card shadow-sm">
        <div class="card-header bg-transparent py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom no-print">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold fs-6">Resultados Generados</span>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill"><?= count($resultados) ?> registros</span>
                <small class="text-muted ms-2">(Haz clic en el encabezado de cualquier columna para ordenar)</small>
            </div>
            <div style="min-width: 240px; max-width: 350px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-body border-end-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </span>
                    <input type="text" id="liveSearchInput" class="form-control border-start-0" placeholder="Buscar en resultados..." onkeyup="filterVerTable()">
                </div>
            </div>
        </div>

        <div class="report-table-wrapper" style="max-height: calc(100vh - 230px);">
            <table class="table table-hover table-striped align-middle report-table mb-0" id="resultsTable">
                <thead>
                    <tr>
                        <th style="width: 44px;" class="text-center">#</th>
                        <?php foreach ($columnas as $col): ?>
                            <th class="sortable text-nowrap" data-sort="none" onclick="sortTableVer(this)">
                                <?= e($columnAliases[$col] ?? $col) ?>
                                <span class="sort-icon opacity-50 ms-1">↕</span>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($resultados as $row): ?>
                        <tr>
                            <td class="text-center text-muted small"><?= $i++ ?></td>
                            <?php foreach ($columnas as $col): ?>
                                <?php
                                $val = $row[$col] ?? $row['nombre_completo'] ?? '';
                                if ($col === 'fecha_nacimiento' && !empty($val)) {
                                    $val = date('d/m/Y', strtotime((string)$val));
                                }
                                if ($col === 'nombre_completo' && empty($val)) {
                                    $val = trim(($row['apellido_paterno'] ?? '') . ' ' . ($row['apellido_materno'] ?? '') . ' ' . ($row['nombres'] ?? ''));
                                }
                                ?>
                                <td>
                                    <?php if ($col === 'puesto_ranking'): ?>
                                        <?php $rank = (int)$val; ?>
                                        <?php if ($rank === 1): ?>
                                            <span class="badge bg-warning text-dark fw-bold px-2 py-1 shadow-sm">🥇 1° Lugar</span>
                                        <?php elseif ($rank === 2): ?>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis fw-bold px-2 py-1 shadow-sm">🥈 2° Lugar</span>
                                        <?php elseif ($rank === 3): ?>
                                            <span class="badge bg-danger-subtle text-danger-emphasis fw-bold px-2 py-1 shadow-sm">🥉 3° Lugar</span>
                                        <?php elseif ($rank === 4): ?>
                                            <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">4° Lugar</span>
                                        <?php elseif ($rank === 5): ?>
                                            <span class="badge bg-info-subtle text-info-emphasis fw-bold px-2 py-1">5° Lugar</span>
                                        <?php else: ?>
                                            <span class="badge bg-body-secondary text-secondary">#<?= $rank ?></span>
                                        <?php endif; ?>
                                    <?php elseif (str_starts_with($col, 'col_mat_')): ?>
                                        <?php if ($val !== '' && $val !== null): ?>
                                            <span class="fw-bold <?= (float)$val < 51 ? 'text-danger' : 'text-primary' ?>">
                                                <?= number_format((float)$val, 1) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    <?php elseif ($col === 'estado_final'): ?>
                                        <?php $ef = strtoupper(trim((string)$val)); ?>
                                        <?php if ($ef === 'APROBADO' || $ef === 'APROVADO'): ?>
                                            <span class="badge-status-aprobado">✓ APROBADO</span>
                                        <?php elseif ($ef === 'REPROBADO'): ?>
                                            <span class="badge-status-reprobado">✕ REPROBADO</span>
                                        <?php else: ?>
                                            <?= e((string)$val) ?>
                                        <?php endif; ?>
                                    <?php elseif ($col === 'tiene_dificultad'): ?>
                                        <?php if ((int)$val === 1): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis">Sí</span>
                                        <?php else: ?>
                                            <span class="text-muted small">No</span>
                                        <?php endif; ?>
                                    <?php elseif ($col === 'genero'): ?>
                                        <span class="badge bg-secondary-subtle text-secondary"><?= e((string)$val) ?></span>
                                    <?php elseif (in_array($col, ['promedio_t1', 'promedio_t2', 'promedio_t3', 'promedio_general'], true) && is_numeric($val)): ?>
                                        <strong class="<?= (float)$val < 51 ? 'text-danger' : 'text-success' ?>">
                                            <?= number_format((float)$val, 2) ?>
                                        </strong>
                                    <?php else: ?>
                                        <span title="<?= e((string)$val) ?>"><?= e((string)$val) ?></span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script>
function filterVerTable() {
    const input = document.getElementById('liveSearchInput');
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#resultsTable tbody tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}

function sortTableVer(th) {
    const table = th.closest('table');
    if (!table) return;
    const tbody = table.querySelector('tbody');
    if (!tbody) return;

    const colIdx = [...th.parentElement.children].indexOf(th);
    const isAsc = th.dataset.sort !== 'asc';

    table.querySelectorAll('th.sortable').forEach(h => {
        h.dataset.sort = 'none';
        const icon = h.querySelector('.sort-icon');
        if (icon) icon.textContent = '↕';
    });

    th.dataset.sort = isAsc ? 'asc' : 'desc';
    const icon = th.querySelector('.sort-icon');
    if (icon) icon.textContent = isAsc ? '▲' : '▼';

    const rows = [...tbody.querySelectorAll('tr')];
    rows.sort((a, b) => {
        const va = (a.children[colIdx]?.textContent || '').trim();
        const vb = (b.children[colIdx]?.textContent || '').trim();
        const na = parseFloat(va.replace(',', '.')), nb = parseFloat(vb.replace(',', '.'));

        if (!isNaN(na) && !isNaN(nb)) {
            return isAsc ? na - nb : nb - na;
        }
        return isAsc ? va.localeCompare(vb, 'es', { numeric: true }) : vb.localeCompare(va, 'es', { numeric: true });
    });

    rows.forEach(r => tbody.appendChild(r));
}
</script>
