<?php
$isAcademico = ($tipoBase === 'academico');
$activeTabId = $tabActiva ?? (($resultados !== null) ? 'tab-reporte' : 'tab-academico');

if ($isAcademico) {
    $builderTabs = [
        [
            'id' => 'tab-academico',
            'label' => '1. Académico',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #0d9488, #14b8a6)',
            'groupKey' => 'academico'
        ],
        [
            'id' => 'tab-info-acad',
            'label' => '2. Inf. Académica',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>',
            'gradient' => 'linear-gradient(135deg, #2563eb, #3b82f6)',
            'groupKey' => 'info_acad'
        ],
        [
            'id' => 'tab-excelencia',
            'label' => '3. Excelencia',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>',
            'gradient' => 'linear-gradient(135deg, #d97706, #f59e0b)',
            'groupKey' => 'excelencia'
        ],
        [
            'id' => 'tab-columnas',
            'label' => '4. Columnas',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"></path><path d="M18 20V4"></path><path d="M6 20v-6"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #7c3aed, #8b5cf6)',
            'groupKey' => 'columnas'
        ],
        [
            'id' => 'tab-reporte',
            'label' => '5. Visualizar Reporte',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>',
            'gradient' => 'linear-gradient(135deg, #0284c7, #38bdf8)',
            'groupKey' => 'reporte'
        ]
    ];
} else {
    $builderTabs = [
        [
            'id' => 'tab-academico',
            'label' => '1. Académico',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #2563eb, #3b82f6)',
            'groupKey' => 'academico'
        ],
        [
            'id' => 'tab-demografico',
            'label' => '2. Demográfico',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #7c3aed, #8b5cf6)',
            'groupKey' => 'demografico'
        ],
        [
            'id' => 'tab-cultural',
            'label' => '3. Cultural',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #0284c7, #0ea5e9)',
            'groupKey' => 'cultural'
        ],
        [
            'id' => 'tab-salud',
            'label' => '4. Salud',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #dc2626, #ef4444)',
            'groupKey' => 'salud'
        ],
        [
            'id' => 'tab-documentacion',
            'label' => '5. Documentación',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>',
            'gradient' => 'linear-gradient(135deg, #d97706, #f59e0b)',
            'groupKey' => 'documentacion'
        ],
        [
            'id' => 'tab-columnas',
            'label' => '6. Columnas',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10"></path><path d="M18 20V4"></path><path d="M6 20v-6"></path></svg>',
            'gradient' => 'linear-gradient(135deg, #059669, #10b981)',
            'groupKey' => 'columnas'
        ],
        [
            'id' => 'tab-reporte',
            'label' => '7. Visualizar Reporte',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>',
            'gradient' => 'linear-gradient(135deg, #4f46e5, #6366f1)',
            'groupKey' => 'reporte'
        ]
    ];
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge <?= $isAcademico ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?> rounded-pill px-3 py-1">
                <?= $isAcademico ? '🎓 Reporte Académico de Notas y Rendimiento' : '👤 Reporte de Información Personal' ?>
            </span>
            <?php if ($editId > 0): ?>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Modo Edición</span>
            <?php endif; ?>
        </div>
        <h1 class="main-title mb-0 fs-3">
            <?= $editId > 0 ? 'Editar Reporte' : ($isAcademico ? 'Constructor: Reporte Académico' : 'Constructor: Información Personal del Estudiante') ?>
        </h1>
        <p class="text-muted small mb-0">
            <?= $isAcademico
                ? 'Navega por las pestañas para configurar los filtros académicos, seleccionar columnas y visualizar o exportar el reporte.'
                : 'Navega por las pestañas para configurar cada grupo de filtros, seleccionar las columnas y visualizar o exportar el reporte.' ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= e(base_url('/reportes')) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Volver al Panel
        </a>
    </div>
</div>

<?= $mensaje ?? '' ?>

<form method="POST" action="" id="reportConstructorForm">
    <input type="hidden" name="tipo_base" id="tipoBaseInput" value="<?= e($tipoBase) ?>">
    <input type="hidden" name="tab_activa" id="tabActivaInput" value="<?= e($activeTabId) ?>">
    <?php if ($editId > 0): ?>
        <input type="hidden" name="id_reporte_editar" value="<?= e($editId) ?>">
    <?php endif; ?>

    <!-- BARRA SUPERIOR DE CONTROL: Nombre, Descripción y Acciones Rápidas -->
    <div class="report-card mb-4 border-0 shadow-sm">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Nombre del Reporte <span class="text-danger">*</span></label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-body">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </span>
                        <input type="text" name="nombre_reporte" id="nombreReporteInput" class="form-control"
                               value="<?= e($reporte['nombre'] ?? ($isAcademico ? 'Reporte Académico de Notas (' . date('d/m/Y') . ')' : 'Reporte de Información Personal (' . date('d/m/Y') . ')')) ?>" required>
                    </div>
                </div>

                <div class="col-md-7 col-lg-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Descripción / Notas (opcional)</label>
                    <input type="text" name="descripcion_reporte" class="form-control form-control-sm"
                           value="<?= e($reporte['descripcion'] ?? '') ?>" placeholder="<?= $isAcademico ? 'Ej: Cuadro de honor y aprobados del 1er Trimestre' : 'Ej: Estudiantes con seguro de salud en Primaria' ?>">
                </div>

                <div class="col-12 col-lg-4 text-lg-end pt-lg-4">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="submit" name="accion" value="generar" class="btn btn-primary btn-sm px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                            <span>Visualizar Reporte</span>
                        </button>
                        <button type="submit" name="accion" value="pdf" class="btn btn-danger btn-sm px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                            <span>Generar PDF</span>
                        </button>
                        <button type="submit" name="accion" value="excel" class="btn btn-success btn-sm px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            <span>Generar Excel</span>
                        </button>
                        <button type="submit" name="accion" value="guardar" class="btn btn-dark btn-sm px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            <span><?= $editId > 0 ? 'Actualizar' : 'Guardar' ?></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENEDOR PRINCIPAL CON PESTAÑAS (TABS) -->
    <div class="card shadow-sm report-tabs-card mb-4">
        <!-- HEADER DE PESTAÑAS -->
        <div class="card-header report-tabs-header p-2 p-md-3">
            <ul class="nav nav-pills report-tabs-nav" role="tablist">
                <?php foreach ($builderTabs as $tab): ?>
                    <?php $isActive = ($tab['id'] === $activeTabId); ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= $isActive ? 'active' : '' ?>"
                                id="btn-<?= e($tab['id']) ?>"
                                data-bs-toggle="tab"
                                data-bs-target="#<?= e($tab['id']) ?>"
                                type="button"
                                role="tab"
                                aria-controls="<?= e($tab['id']) ?>"
                                aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                                data-default-bg="<?= e($tab['gradient']) ?>"
                                style="<?= $isActive ? 'background: ' . $tab['gradient'] . ' !important; color: #ffffff !important;' : 'background: #ffffff !important; color: #334155 !important;' ?>">
                            <span class="tab-icon-wrap"><?= $tab['icon'] ?></span>
                            <span><?= e($tab['label']) ?></span>
                            <?php if ($tab['id'] === 'tab-columnas'): ?>
                                <span class="badge <?= $isActive ? 'bg-white text-dark' : 'bg-primary-subtle text-primary' ?> rounded-pill small ms-1" id="tabBadge_columnas">0</span>
                            <?php elseif ($tab['id'] === 'tab-reporte'): ?>
                                <?php if ($resultados !== null): ?>
                                    <span class="badge <?= $isActive ? 'bg-white text-dark' : 'bg-success text-white' ?> rounded-pill small ms-1" id="tabBadge_reporte"><?= $resultadosCount ?> filas</span>
                                <?php else: ?>
                                    <span class="badge <?= $isActive ? 'bg-white text-dark' : 'bg-secondary-subtle text-muted' ?> rounded-pill small ms-1" id="tabBadge_reporte">Pendiente</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge <?= $isActive ? 'bg-white text-dark' : 'bg-secondary-subtle text-secondary' ?> rounded-pill small ms-1 tab-filter-badge" id="tabBadge_<?= e($tab['groupKey']) ?>">0</span>
                            <?php endif; ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- CUERPO DE LAS PESTAÑAS -->
        <div class="card-body p-3 p-md-4 report-tab-pane-content">
            <div class="tab-content" id="reportTabContent">

                <?php if ($isAcademico): ?>
                    <!-- ================================================================= -->
                    <!-- MODO ACADÉMICO: PESTAÑA 1 - ACADÉMICO                             -->
                    <!-- ================================================================= -->
                    <?php $hasAcad = !empty($filtros['nivel']) || !empty($filtros['grado']) || !empty($filtros['paralelo']); ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-academico' ? 'show active' : '' ?>" id="tab-academico" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_academico" <?= $hasAcad ? 'checked' : '' ?> onchange="toggleFilterGroup('academico')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_academico">
                                        🏫 Habilitar Filtros Académicos
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_academico">0 activos</span>
                            </div>
                            <span class="text-muted small">Selecciona nivel, grados y paralelos para delimitar los estudiantes evaluados</span>
                        </div>

                        <div class="group-body" id="body_academico">
                            <div class="row g-3">
                                <!-- Subfiltro Nivel -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= !empty($filtros['nivel']) ? 'is-active' : '' ?>" id="card_sub_nivel">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_nivel" <?= !empty($filtros['nivel']) ? 'checked' : '' ?> onchange="toggleSubfilter('nivel')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_nivel">Nivel Educativo</label>
                                            </div>
                                            <span class="badge <?= !empty($filtros['nivel']) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_nivel"><?= !empty($filtros['nivel']) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_nivel">
                                            <?php $selNivel = (is_array($filtros['nivel'] ?? null)) ? $filtros['nivel'] : (($filtros['nivel'] ?? '') !== '' ? [$filtros['nivel']] : []); ?>
                                            <p class="text-muted small mb-2">Marca los niveles a incluir:</p>
                                            <div class="d-flex flex-column gap-2">
                                                <?php foreach (['Inicial', 'Primaria', 'Secundaria'] as $optN): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input f-input-nivel" type="checkbox" name="filtros[nivel][]" value="<?= $optN ?>" id="fn_<?= $optN ?>" <?= in_array($optN, $selNivel, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="fn_<?= $optN ?>">
                                                            <strong><?= $optN ?></strong>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Grado / Curso -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= !empty($filtros['grado']) ? 'is-active' : '' ?>" id="card_sub_grado">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_grado" <?= !empty($filtros['grado']) ? 'checked' : '' ?> onchange="toggleSubfilter('grado')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_grado">Curso / Grado</label>
                                            </div>
                                            <span class="badge <?= !empty($filtros['grado']) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_grado"><?= !empty($filtros['grado']) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_grado">
                                            <?php $selGrado = (is_array($filtros['grado'] ?? null)) ? $filtros['grado'] : (($filtros['grado'] ?? '') !== '' ? [$filtros['grado']] : []); ?>
                                            <p class="text-muted small mb-2">Marca los grados a incluir:</p>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php foreach ($cursos as $cOpt): ?>
                                                    <div class="form-check form-check-inline m-0">
                                                        <input class="form-check-input f-input-grado" type="checkbox" name="filtros[grado][]" value="<?= e((string)$cOpt) ?>" id="fg_<?= e($cOpt) ?>" <?= in_array((string)$cOpt, $selGrado, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="fg_<?= e($cOpt) ?>"><?= e((string)$cOpt) ?>° Grado</label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Paralelo -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= !empty($filtros['paralelo']) ? 'is-active' : '' ?>" id="card_sub_paralelo">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_paralelo" <?= !empty($filtros['paralelo']) ? 'checked' : '' ?> onchange="toggleSubfilter('paralelo')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_paralelo">Paralelo</label>
                                            </div>
                                            <span class="badge <?= !empty($filtros['paralelo']) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_paralelo"><?= !empty($filtros['paralelo']) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_paralelo">
                                            <?php $selPar = (is_array($filtros['paralelo'] ?? null)) ? $filtros['paralelo'] : (($filtros['paralelo'] ?? '') !== '' ? [$filtros['paralelo']] : []); ?>
                                            <p class="text-muted small mb-2">Marca los paralelos:</p>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php foreach ($paralelos as $pOpt): ?>
                                                    <div class="form-check form-check-inline m-0">
                                                        <input class="form-check-input f-input-paralelo" type="checkbox" name="filtros[paralelo][]" value="<?= e((string)$pOpt) ?>" id="fp_<?= e($pOpt) ?>" <?= in_array((string)$pOpt, $selPar, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="fp_<?= e($pOpt) ?>">Paralelo <?= e((string)$pOpt) ?></label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <span class="text-muted small">Paso 1 de 5</span>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-info-acad')">
                                    Siguiente: Información Académica &rarr;
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ================================================================= -->
                    <!-- MODO ACADÉMICO: PESTAÑA 2 - INFORMACIÓN ACADÉMICA                 -->
                    <!-- ================================================================= -->
                    <?php
                    $hasInfoAcad = (!empty($filtros['trimestre']) && $filtros['trimestre'] !== 'todos')
                                || (!empty($filtros['estado']) && $filtros['estado'] !== 'todos')
                                || (!empty($filtros['estado_academico']) && $filtros['estado_academico'] !== 'todos')
                                || (!empty($filtros['modo_calificaciones']) && $filtros['modo_calificaciones'] === 'todas_materias');
                    $currentEstado = $filtros['estado'] ?? ($filtros['estado_academico'] ?? 'todos');
                    $modoNotasActual = $filtros['modo_calificaciones'] ?? 'promedio';
                    ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-info-acad' ? 'show active' : '' ?>" id="tab-info-acad" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_info_acad" <?= $hasInfoAcad ? 'checked' : '' ?> onchange="toggleFilterGroup('info_acad')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_info_acad">
                                        📊 Habilitar Filtros de Información Académica
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_info_acad">0 activos</span>
                            </div>
                            <span class="text-muted small">Configura el desglose de materias, periodo trimestral o condición de aprobación</span>
                        </div>

                        <div class="group-body" id="body_info_acad">
                            <div class="row g-3">
                                <!-- Subfiltro Modalidad de Calificaciones (Solo Promedio vs Todas las Materias) -->
                                <div class="col-12">
                                    <div class="report-subfilter-card <?= ($modoNotasActual === 'todas_materias') ? 'is-active' : '' ?>" id="card_sub_modo_notas">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_modo_notas" <?= ($modoNotasActual === 'todas_materias') ? 'checked' : '' ?> onchange="toggleSubfilter('modo_notas')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_modo_notas">Modalidad de Notas a Mostrar (Solo Promedio vs. Todas las Materias)</label>
                                            </div>
                                            <span class="badge <?= ($modoNotasActual === 'todas_materias') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_modo_notas"><?= ($modoNotasActual === 'todas_materias') ? '✓ Todas las Materias' : 'Solo Promedio' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_modo_notas">
                                            <p class="text-muted small mb-3">Elige la estructura de columnas para las calificaciones de los estudiantes en la tabla y los reportes PDF / Excel:</p>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="card p-3 h-100 border rounded-3 cursor-pointer shadow-none transition-all <?= ($modoNotasActual !== 'todas_materias') ? 'border-primary bg-primary-subtle' : 'bg-body' ?>" style="cursor: pointer;" id="label_modo_promedio">
                                                        <div class="d-flex align-items-start gap-2">
                                                            <input type="radio" name="filtros[modo_calificaciones]" value="promedio" class="form-check-input mt-1 f-input-modo-notas" <?= ($modoNotasActual !== 'todas_materias') ? 'checked' : '' ?> onchange="onModoNotasSelect('promedio')">
                                                            <div>
                                                                <div class="fw-bold text-dark">📊 Solo Promedio General</div>
                                                                <small class="text-muted d-block mt-1">
                                                                    Muestra el rendimiento consolidado del estudiante: Promedio General, Promedios por Trimestre y Estado Final, sin columnas individuales de materias. Ideal para análisis gerenciales y cuadros ejecutivos.
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="card p-3 h-100 border rounded-3 cursor-pointer shadow-none transition-all <?= ($modoNotasActual === 'todas_materias') ? 'border-primary bg-primary-subtle' : 'bg-body' ?>" style="cursor: pointer;" id="label_modo_todas">
                                                        <div class="d-flex align-items-start gap-2">
                                                            <input type="radio" name="filtros[modo_calificaciones]" value="todas_materias" class="form-check-input mt-1 f-input-modo-notas" <?= ($modoNotasActual === 'todas_materias') ? 'checked' : '' ?> onchange="onModoNotasSelect('todas_materias')">
                                                            <div>
                                                                <div class="fw-bold text-dark">📚 Todas las Materias según el Curso (Sábana / Centralizador)</div>
                                                                <small class="text-muted d-block mt-1">
                                                                    Desglosa dinámicamente cada materia del curso (Matemáticas, Lenguaje, Ciencias, etc.) en su propia columna individual mostrando la nota del estudiante junto con su promedio general.
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Trimestre -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['trimestre']) && $filtros['trimestre'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_trimestre">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_trimestre" <?= (!empty($filtros['trimestre']) && $filtros['trimestre'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('trimestre')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_trimestre">Trimestre Evaluado</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['trimestre']) && $filtros['trimestre'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_trimestre"><?= (!empty($filtros['trimestre']) && $filtros['trimestre'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_trimestre">
                                            <label class="form-label small text-muted">Selecciona el trimestre a calcular:</label>
                                            <select name="filtros[trimestre]" class="form-select f-input-trimestre">
                                                <option value="todos">Todos los trimestres (Promedio Anual)</option>
                                                <option value="1" <?= ((string)($filtros['trimestre'] ?? '') === '1') ? 'selected' : '' ?>>Primer Trimestre (T1)</option>
                                                <option value="2" <?= ((string)($filtros['trimestre'] ?? '') === '2') ? 'selected' : '' ?>>Segundo Trimestre (T2)</option>
                                                <option value="3" <?= ((string)($filtros['trimestre'] ?? '') === '3') ? 'selected' : '' ?>>Tercer Trimestre (T3)</option>
                                            </select>
                                            <small class="text-muted d-block mt-2">Calcula notas y promedios restringidos al trimestre seleccionado.</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Estado (Aprobado, Reprobado) -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= ($currentEstado !== 'todos') ? 'is-active' : '' ?>" id="card_sub_estado">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_estado" <?= ($currentEstado !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('estado')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_estado">Estado de Calificación</label>
                                            </div>
                                            <span class="badge <?= ($currentEstado !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_estado"><?= ($currentEstado !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_estado">
                                            <label class="form-label small text-muted">Condición de rendimiento:</label>
                                            <select name="filtros[estado]" class="form-select f-input-estado">
                                                <option value="todos">Todos los alumnos (Aprobados y Reprobados)</option>
                                                <option value="aprobado" <?= ($currentEstado === 'aprobado') ? 'selected' : '' ?>>Solo Aprobados (Promedio General &ge; 51)</option>
                                                <option value="reprobado" <?= ($currentEstado === 'reprobado') ? 'selected' : '' ?>>Solo Reprobados (Promedio General &lt; 51)</option>
                                                <option value="sin_reprobadas" <?= ($currentEstado === 'sin_reprobadas') ? 'selected' : '' ?>>Aprobados Invictos (Todas las materias &ge; 51)</option>
                                                <option value="con_reprobadas" <?= ($currentEstado === 'con_reprobadas') ? 'selected' : '' ?>>Con Materias Reprobadas (Al menos una &lt; 51)</option>
                                                <option value="destacado" <?= ($currentEstado === 'destacado') ? 'selected' : '' ?>>Rendimiento Destacado (Promedio &ge; 80)</option>
                                                <option value="critico" <?= ($currentEstado === 'critico') ? 'selected' : '' ?>>En Riesgo Académico (Promedio &lt; 36)</option>
                                            </select>
                                            <small class="text-muted d-block mt-2">Filtra a los estudiantes por su condición de aprobación o reprobación.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-academico')">
                                &larr; Anterior: Académico
                            </button>
                            <span class="text-muted small">Paso 2 de 5</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-excelencia')">
                                Siguiente: Excelencia y Ranking &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- ================================================================= -->
                    <!-- MODO ACADÉMICO: PESTAÑA 3 - EXCELENCIA Y CUADRO DE HONOR          -->
                    <!-- ================================================================= -->
                    <?php
                    $hasExcelencia = (!empty($filtros['genero']) && $filtros['genero'] !== 'todos')
                                  || (!empty($filtros['primeros']) && $filtros['primeros'] !== 'todos');
                    ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-excelencia' ? 'show active' : '' ?>" id="tab-excelencia" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_excelencia" <?= $hasExcelencia ? 'checked' : '' ?> onchange="toggleFilterGroup('excelencia')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_excelencia">
                                        🏆 Habilitar Filtros de Excelencia y Cuadro de Honor
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_excelencia">0 activos</span>
                            </div>
                            <span class="text-muted small">Genera cuadros de honor por mejores promedios y desglose por género</span>
                        </div>

                        <div class="group-body" id="body_excelencia">
                            <div class="row g-3">
                                <!-- Subfiltro Género -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_genero">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_genero" <?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('genero')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_genero">Género</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_genero"><?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_genero">
                                            <label class="form-label small text-muted">Filtrar por género del alumno:</label>
                                            <select name="filtros[genero]" class="form-select f-input-genero">
                                                <option value="todos">Todos (Masculino y Femenino)</option>
                                                <option value="Masculino" <?= (($filtros['genero'] ?? '') === 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                                                <option value="Femenino" <?= (($filtros['genero'] ?? '') === 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                                            </select>
                                            <small class="text-muted d-block mt-2">Permite extraer cuadros de honor específicos por género.</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Primeros Lugares (Top N personalizable: 3, 4, 5, etc.) -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['primeros']) && $filtros['primeros'] !== 'todos' && $filtros['primeros'] !== '') ? 'is-active' : '' ?>" id="card_sub_primeros">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_primeros" <?= (!empty($filtros['primeros']) && $filtros['primeros'] !== 'todos' && $filtros['primeros'] !== '') ? 'checked' : '' ?> onchange="toggleSubfilter('primeros')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_primeros">Mejores Notas (Ranking / Top N)</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['primeros']) && $filtros['primeros'] !== 'todos' && $filtros['primeros'] !== '') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_primeros"><?= (!empty($filtros['primeros']) && $filtros['primeros'] !== 'todos' && $filtros['primeros'] !== '') ? 'Top ' . e((string)$filtros['primeros']) : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_primeros">
                                            <label class="form-label small text-muted mb-1">Número de mejores notas a mostrar (Top N):</label>
                                            <div class="input-group mb-2">
                                                <span class="input-group-text bg-light fw-bold text-secondary">Top</span>
                                                <input type="number" id="input_primeros_n" name="filtros[primeros]" min="1" max="100" class="form-control f-input-primeros fw-bold" placeholder="Escribe cuántas notas mostrar (ej: 3, 4, 5, 10...)" value="<?= (!empty($filtros['primeros']) && $filtros['primeros'] !== 'todos') ? e((string)$filtros['primeros']) : '' ?>" oninput="onPrimerosInputChange()">
                                            </div>

                                            <div class="d-flex flex-wrap gap-1 mb-3">
                                                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" onclick="setTopN(3)">🥉 Top 3</button>
                                                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" onclick="setTopN(4)">Top 4</button>
                                                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" onclick="setTopN(5)">Top 5</button>
                                                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" onclick="setTopN(10)">Top 10</button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="setTopN('')">Sin límite</button>
                                            </div>

                                            <label class="form-label small text-muted mb-1">Ámbito de cálculo del ranking:</label>
                                            <select name="filtros[ambito_ranking]" class="form-select form-select-sm" onchange="onSubfilterControlChange('primeros')">
                                                <option value="por_curso" <?= (($filtros['ambito_ranking'] ?? '') !== 'general') ? 'selected' : '' ?>>Por cada Curso / Paralelo (Top N de cada aula)</option>
                                                <option value="general" <?= (($filtros['ambito_ranking'] ?? '') === 'general') ? 'selected' : '' ?>>General Institucional (Top N de todo el colegio / nivel)</option>
                                            </select>
                                            <small class="text-muted d-block mt-2">Calcula de manera precisa las mejores notas por promedio general, asignando medallas e insignias de excelencia.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-info-acad')">
                                &larr; Anterior: Inf. Académica
                            </button>
                            <span class="text-muted small">Paso 3 de 5</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-columnas')">
                                Siguiente: Selección de Columnas &rarr;
                            </button>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- ================================================================= -->
                    <!-- MODO PERSONAL: PESTAÑA 1 - ACADÉMICO                              -->
                    <!-- ================================================================= -->
                    <?php $hasAcad = !empty($filtros['nivel']) || !empty($filtros['grado']) || !empty($filtros['paralelo']); ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-academico' ? 'show active' : '' ?>" id="tab-academico" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_academico" <?= $hasAcad ? 'checked' : '' ?> onchange="toggleFilterGroup('academico')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_academico">
                                        🏫 Habilitar Filtros Académicos
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_academico">0 activos</span>
                            </div>
                            <span class="text-muted small">Delimita el reporte a niveles, grados y paralelos específicos</span>
                        </div>

                        <div class="group-body" id="body_academico">
                            <div class="row g-3">
                                <!-- Subfiltro Nivel -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= !empty($filtros['nivel']) ? 'is-active' : '' ?>" id="card_sub_nivel">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_nivel" <?= !empty($filtros['nivel']) ? 'checked' : '' ?> onchange="toggleSubfilter('nivel')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_nivel">Nivel Educativo</label>
                                            </div>
                                            <span class="badge <?= !empty($filtros['nivel']) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_nivel"><?= !empty($filtros['nivel']) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_nivel">
                                            <?php $selNivel = (is_array($filtros['nivel'] ?? null)) ? $filtros['nivel'] : (($filtros['nivel'] ?? '') !== '' ? [$filtros['nivel']] : []); ?>
                                            <p class="text-muted small mb-2">Marca los niveles:</p>
                                            <div class="d-flex flex-column gap-2">
                                                <?php foreach (['Inicial', 'Primaria', 'Secundaria'] as $optN): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input f-input-nivel" type="checkbox" name="filtros[nivel][]" value="<?= $optN ?>" id="fn_<?= $optN ?>" <?= in_array($optN, $selNivel, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="fn_<?= $optN ?>">
                                                            <strong><?= $optN ?></strong>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Grado / Curso -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= !empty($filtros['grado']) ? 'is-active' : '' ?>" id="card_sub_grado">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_grado" <?= !empty($filtros['grado']) ? 'checked' : '' ?> onchange="toggleSubfilter('grado')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_grado">Curso / Grado</label>
                                            </div>
                                            <span class="badge <?= !empty($filtros['grado']) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_grado"><?= !empty($filtros['grado']) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_grado">
                                            <?php $selGrado = (is_array($filtros['grado'] ?? null)) ? $filtros['grado'] : (($filtros['grado'] ?? '') !== '' ? [$filtros['grado']] : []); ?>
                                            <p class="text-muted small mb-2">Marca los cursos:</p>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php foreach ($cursos as $cOpt): ?>
                                                    <div class="form-check form-check-inline m-0">
                                                        <input class="form-check-input f-input-grado" type="checkbox" name="filtros[grado][]" value="<?= e((string)$cOpt) ?>" id="fg_<?= e($cOpt) ?>" <?= in_array((string)$cOpt, $selGrado, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="fg_<?= e($cOpt) ?>"><?= e((string)$cOpt) ?>°</label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Paralelo -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= !empty($filtros['paralelo']) ? 'is-active' : '' ?>" id="card_sub_paralelo">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_paralelo" <?= !empty($filtros['paralelo']) ? 'checked' : '' ?> onchange="toggleSubfilter('paralelo')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_paralelo">Paralelo</label>
                                            </div>
                                            <span class="badge <?= !empty($filtros['paralelo']) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_paralelo"><?= !empty($filtros['paralelo']) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_paralelo">
                                            <?php $selPar = (is_array($filtros['paralelo'] ?? null)) ? $filtros['paralelo'] : (($filtros['paralelo'] ?? '') !== '' ? [$filtros['paralelo']] : []); ?>
                                            <p class="text-muted small mb-2">Marca los paralelos:</p>
                                            <div class="d-flex flex-wrap gap-2">
                                                <?php foreach ($paralelos as $pOpt): ?>
                                                    <div class="form-check form-check-inline m-0">
                                                        <input class="form-check-input f-input-paralelo" type="checkbox" name="filtros[paralelo][]" value="<?= e((string)$pOpt) ?>" id="fp_<?= e($pOpt) ?>" <?= in_array((string)$pOpt, $selPar, true) ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="fp_<?= e($pOpt) ?>">Paralelo <?= e((string)$pOpt) ?></label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <span class="text-muted small">Paso 1 de 7</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-demografico')">
                                Siguiente: Demográfico &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- ================================================================= -->
                    <!-- MODO PERSONAL: PESTAÑA 2 - DEMOGRÁFICO                            -->
                    <!-- ================================================================= -->
                    <?php $hasDemo = (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') || !empty($filtros['edad_min']) || !empty($filtros['edad_max']); ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-demografico' ? 'show active' : '' ?>" id="tab-demografico" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_demografico" <?= $hasDemo ? 'checked' : '' ?> onchange="toggleFilterGroup('demografico')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_demografico">
                                        👥 Habilitar Filtros Demográficos
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_demografico">0 activos</span>
                            </div>
                            <span class="text-muted small">Filtra por género y rango de edad cronológica de los estudiantes</span>
                        </div>

                        <div class="group-body" id="body_demografico">
                            <div class="row g-3">
                                <!-- Subfiltro Género -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_genero">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_genero" <?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('genero')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_genero">Género</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_genero"><?= (!empty($filtros['genero']) && $filtros['genero'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_genero">
                                            <label class="form-label small text-muted">Selecciona el género:</label>
                                            <select name="filtros[genero]" class="form-select f-input-genero">
                                                <option value="todos">Todos los géneros (Masculino y Femenino)</option>
                                                <option value="Masculino" <?= (($filtros['genero'] ?? '') === 'Masculino') ? 'selected' : '' ?>>Solo Masculino</option>
                                                <option value="Femenino" <?= (($filtros['genero'] ?? '') === 'Femenino') ? 'selected' : '' ?>>Solo Femenino</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Rango de Edad -->
                                <?php $hasEdad = !empty($filtros['edad_min']) || !empty($filtros['edad_max']); ?>
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['edad_min']) || !empty($filtros['edad_max'])) ? 'is-active' : '' ?>" id="card_sub_edad">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_edad" <?= $hasEdad ? 'checked' : '' ?> onchange="toggleSubfilter('edad')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_edad">Rango de Edad (Años)</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['edad_min']) || !empty($filtros['edad_max'])) ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_edad"><?= (!empty($filtros['edad_min']) || !empty($filtros['edad_max'])) ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_edad">
                                            <p class="text-muted small mb-2">Ingresa la edad mínima y máxima:</p>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label small text-muted mb-1">Edad Mínima:</label>
                                                    <input type="number" name="filtros[edad_min]" class="form-control f-input-edad" min="3" max="30" value="<?= e($filtros['edad_min'] ?? '') ?>" placeholder="Ej: 6">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small text-muted mb-1">Edad Máxima:</label>
                                                    <input type="number" name="filtros[edad_max]" class="form-control f-input-edad" min="3" max="30" value="<?= e($filtros['edad_max'] ?? '') ?>" placeholder="Ej: 18">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-academico')">
                                &larr; Anterior: Académico
                            </button>
                            <span class="text-muted small">Paso 2 de 7</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-cultural')">
                                Siguiente: Cultural &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- ================================================================= -->
                    <!-- MODO PERSONAL: PESTAÑA 3 - CULTURAL                               -->
                    <!-- ================================================================= -->
                    <?php $hasCult = (!empty($filtros['cultura']) && $filtros['cultura'] !== 'todos') || (!empty($filtros['idioma']) && $filtros['idioma'] !== 'todos'); ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-cultural' ? 'show active' : '' ?>" id="tab-cultural" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_cultural" <?= $hasCult ? 'checked' : '' ?> onchange="toggleFilterGroup('cultural')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_cultural">
                                        🌎 Habilitar Filtros Culturales
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_cultural">0 activos</span>
                            </div>
                            <span class="text-muted small">Pertenencia cultural e idioma materno o frecuente del estudiante</span>
                        </div>

                        <div class="group-body" id="body_cultural">
                            <div class="row g-3">
                                <!-- Subfiltro Cultura -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['cultura']) && $filtros['cultura'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_cultura">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_cultura" <?= (!empty($filtros['cultura']) && $filtros['cultura'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('cultura')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_cultura">Pertenencia Cultural</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['cultura']) && $filtros['cultura'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_cultura"><?= (!empty($filtros['cultura']) && $filtros['cultura'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_cultura">
                                            <label class="form-label small text-muted">Selecciona la cultura:</label>
                                            <select name="filtros[cultura]" class="form-select f-input-cultura">
                                                <option value="todos">Todas las culturas</option>
                                                <?php foreach ($filterFields['cultura']['options'] as $cOpt): ?>
                                                    <option value="<?= e($cOpt) ?>" <?= (($filtros['cultura'] ?? '') === $cOpt) ? 'selected' : '' ?>><?= e($cOpt) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Idioma -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['idioma']) && $filtros['idioma'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_idioma">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_idioma" <?= (!empty($filtros['idioma']) && $filtros['idioma'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('idioma')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_idioma">Idioma Materno / Frecuente</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['idioma']) && $filtros['idioma'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_idioma"><?= (!empty($filtros['idioma']) && $filtros['idioma'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_idioma">
                                            <label class="form-label small text-muted">Selecciona el idioma:</label>
                                            <select name="filtros[idioma]" class="form-select f-input-idioma">
                                                <option value="todos">Todos los idiomas</option>
                                                <?php foreach ($filterFields['idioma']['options'] as $iOpt): ?>
                                                    <option value="<?= e($iOpt) ?>" <?= (($filtros['idioma'] ?? '') === $iOpt) ? 'selected' : '' ?>><?= e($iOpt) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-demografico')">
                                &larr; Anterior: Demográfico
                            </button>
                            <span class="text-muted small">Paso 3 de 7</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-salud')">
                                Siguiente: Salud &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- ================================================================= -->
                    <!-- MODO PERSONAL: PESTAÑA 4 - SALUD                                  -->
                    <!-- ================================================================= -->
                    <?php
                    $hasSalud = (!empty($filtros['discapacidad']) && $filtros['discapacidad'] !== 'todos')
                             || (!empty($filtros['dificultad_aprendizaje']) && $filtros['dificultad_aprendizaje'] !== 'todos')
                             || (!empty($filtros['seguro_salud']) && $filtros['seguro_salud'] !== 'todos');
                    ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-salud' ? 'show active' : '' ?>" id="tab-salud" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_salud" <?= $hasSalud ? 'checked' : '' ?> onchange="toggleFilterGroup('salud')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_salud">
                                        🩺 Habilitar Filtros de Salud
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_salud">0 activos</span>
                            </div>
                            <span class="text-muted small">Información de discapacidad, dificultad de aprendizaje y seguro médico</span>
                        </div>

                        <div class="group-body" id="body_salud">
                            <div class="row g-3">
                                <!-- Subfiltro Discapacidad -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= (!empty($filtros['discapacidad']) && $filtros['discapacidad'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_discapacidad">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_discapacidad" <?= (!empty($filtros['discapacidad']) && $filtros['discapacidad'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('discapacidad')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_discapacidad">Discapacidad</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['discapacidad']) && $filtros['discapacidad'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_discapacidad"><?= (!empty($filtros['discapacidad']) && $filtros['discapacidad'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_discapacidad">
                                            <label class="form-label small text-muted">Condición de discapacidad:</label>
                                            <select name="filtros[discapacidad]" class="form-select f-input-discapacidad">
                                                <?php foreach ($filterFields['discapacidad']['options'] as $k => $v): ?>
                                                    <option value="<?= e((string)$k) ?>" <?= ((string)($filtros['discapacidad'] ?? '') === (string)$k) ? 'selected' : '' ?>><?= e($v) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Dificultad de Aprendizaje -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= (!empty($filtros['dificultad_aprendizaje']) && $filtros['dificultad_aprendizaje'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_dificultad">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_dificultad" <?= (!empty($filtros['dificultad_aprendizaje']) && $filtros['dificultad_aprendizaje'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('dificultad')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_dificultad">Dificultad de Aprendizaje</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['dificultad_aprendizaje']) && $filtros['dificultad_aprendizaje'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_dificultad"><?= (!empty($filtros['dificultad_aprendizaje']) && $filtros['dificultad_aprendizaje'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_dificultad">
                                            <label class="form-label small text-muted">Tipo de dificultad:</label>
                                            <select name="filtros[dificultad_aprendizaje]" class="form-select f-input-dificultad">
                                                <?php foreach ($filterFields['dificultad_aprendizaje']['options'] as $k => $v): ?>
                                                    <option value="<?= e((string)$k) ?>" <?= ((string)($filtros['dificultad_aprendizaje'] ?? '') === (string)$k) ? 'selected' : '' ?>><?= e($v) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Seguro de Salud -->
                                <div class="col-md-4">
                                    <div class="report-subfilter-card <?= (!empty($filtros['seguro_salud']) && $filtros['seguro_salud'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_seguro">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_seguro" <?= (!empty($filtros['seguro_salud']) && $filtros['seguro_salud'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('seguro')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_seguro">Seguro de Salud</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['seguro_salud']) && $filtros['seguro_salud'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_seguro"><?= (!empty($filtros['seguro_salud']) && $filtros['seguro_salud'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_seguro">
                                            <label class="form-label small text-muted">Afiliación a seguro:</label>
                                            <select name="filtros[seguro_salud]" class="form-select f-input-seguro">
                                                <?php foreach ($filterFields['seguro_salud']['options'] as $k => $v): ?>
                                                    <option value="<?= e((string)$k) ?>" <?= ((string)($filtros['seguro_salud'] ?? '') === (string)$k) ? 'selected' : '' ?>><?= e($v) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-cultural')">
                                &larr; Anterior: Cultural
                            </button>
                            <span class="text-muted small">Paso 4 de 7</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-documentacion')">
                                Siguiente: Documentación &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- ================================================================= -->
                    <!-- MODO PERSONAL: PESTAÑA 5 - DOCUMENTACIÓN                          -->
                    <!-- ================================================================= -->
                    <?php
                    $hasDoc = (!empty($filtros['con_ci']) && $filtros['con_ci'] !== 'todos')
                           || (!empty($filtros['certificado_nacimiento']) && $filtros['certificado_nacimiento'] !== 'todos');
                    ?>
                    <div class="tab-pane fade <?= $activeTabId === 'tab-documentacion' ? 'show active' : '' ?>" id="tab-documentacion" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input group-master-switch" type="checkbox" id="switch_master_documentacion" <?= $hasDoc ? 'checked' : '' ?> onchange="toggleFilterGroup('documentacion')">
                                    <label class="form-check-label fw-bold fs-6" for="switch_master_documentacion">
                                        📑 Habilitar Filtros de Documentación
                                    </label>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill group-counter" id="counter_documentacion">0 activos</span>
                            </div>
                            <span class="text-muted small">Control de Carnet de Identidad y Certificado de Nacimiento</span>
                        </div>

                        <div class="group-body" id="body_documentacion">
                            <div class="row g-3">
                                <!-- Subfiltro Carnet CI -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['con_ci']) && $filtros['con_ci'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_ci">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_ci" <?= (!empty($filtros['con_ci']) && $filtros['con_ci'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('ci')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_ci">Carnet de Identidad (CI)</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['con_ci']) && $filtros['con_ci'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_ci"><?= (!empty($filtros['con_ci']) && $filtros['con_ci'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_ci">
                                            <label class="form-label small text-muted">Estado del carnet de identidad:</label>
                                            <select name="filtros[con_ci]" class="form-select f-input-ci">
                                                <?php foreach ($filterFields['con_ci']['options'] as $k => $v): ?>
                                                    <option value="<?= e((string)$k) ?>" <?= ((string)($filtros['con_ci'] ?? '') === (string)$k) ? 'selected' : '' ?>><?= e($v) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subfiltro Certificado de Nacimiento -->
                                <div class="col-md-6">
                                    <div class="report-subfilter-card <?= (!empty($filtros['certificado_nacimiento']) && $filtros['certificado_nacimiento'] !== 'todos') ? 'is-active' : '' ?>" id="card_sub_cert">
                                        <div class="subfilter-card-header d-flex justify-content-between align-items-center">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input subfilter-switch" type="checkbox" id="sw_sub_cert" <?= (!empty($filtros['certificado_nacimiento']) && $filtros['certificado_nacimiento'] !== 'todos') ? 'checked' : '' ?> onchange="toggleSubfilter('cert')">
                                                <label class="form-check-label fw-semibold small" for="sw_sub_cert">Certificado de Nacimiento</label>
                                            </div>
                                            <span class="badge <?= (!empty($filtros['certificado_nacimiento']) && $filtros['certificado_nacimiento'] !== 'todos') ? 'bg-primary text-white' : 'bg-light text-muted border' ?> rounded-pill small" id="badge_status_cert"><?= (!empty($filtros['certificado_nacimiento']) && $filtros['certificado_nacimiento'] !== 'todos') ? '✓ Activo' : 'Inactivo' ?></span>
                                        </div>
                                        <div class="subfilter-card-body subfilter-ctrl-body" id="ctrl_cert">
                                            <label class="form-label small text-muted">Estado del certificado de nacimiento:</label>
                                            <select name="filtros[certificado_nacimiento]" class="form-select f-input-cert">
                                                <?php foreach ($filterFields['certificado_nacimiento']['options'] as $k => $v): ?>
                                                    <option value="<?= e((string)$k) ?>" <?= ((string)($filtros['certificado_nacimiento'] ?? '') === (string)$k) ? 'selected' : '' ?>><?= e($v) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Navigation -->
                        <div class="tab-nav-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-salud')">
                                &larr; Anterior: Salud
                            </button>
                            <span class="text-muted small">Paso 5 de 7</span>
                            <button type="button" class="btn btn-primary btn-sm px-4" onclick="goToTab('tab-columnas')">
                                Siguiente: Selección de Columnas &rarr;
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- ================================================================= -->
                <!-- PESTAÑA: SELECCIÓN DE COLUMNAS (Común para ambos modos)           -->
                <!-- ================================================================= -->
                <div class="tab-pane fade <?= $activeTabId === 'tab-columnas' ? 'show active' : '' ?>" id="tab-columnas" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 pb-2 border-bottom gap-2">
                        <div>
                            <h6 class="fw-bold mb-0">Personalización de Columnas para el Reporte Final</h6>
                            <small class="text-muted">Elige exactamente qué columnas se visualizarán e imprimirán en el reporte final, PDF y Excel.</small>
                        </div>
                    </div>

                    <!-- Mensaje explicativo de desacoplamiento de filtros vs columnas -->
                    <div class="alert alert-light border rounded-3 p-2 px-3 mb-3 d-flex align-items-center gap-2 small text-muted shadow-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        <div>
                            <strong class="text-dark">Control total e independiente:</strong> Puedes tener 5 o más filtros activos (curso, género, edad, estado, discapacidad, etc.) para seleccionar a los alumnos exactos, pero decidir mostrar <strong>únicamente 3 columnas</strong> para no saturar la vista. O si lo requieres, incluir <strong>todas las columnas</strong> con un solo clic.
                        </div>
                    </div>

                    <!-- Barra de Preajustes Rápidos de Columnas -->
                    <div class="d-flex flex-wrap gap-2 align-items-center mb-3 p-2 rounded-3 bg-body-tertiary border">
                        <span class="text-muted small fw-semibold d-flex align-items-center gap-1 me-1">
                            ⚡ Preajustes:
                        </span>
                        <?php if ($isAcademico): ?>
                            <button type="button" class="btn btn-outline-primary btn-sm px-2 py-1 rounded-2 fw-medium shadow-none" onclick="applyColumnsPreset('basicas')" title="Muestra solo 3 columnas básicas para un reporte conciso y limpio">
                                📌 Solo Básicas (3 cols: Alumno, Curso, Promedio)
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm px-2 py-1 rounded-2 fw-medium shadow-none" onclick="applyColumnsPreset('rendimiento')" title="Muestra las 6 columnas clave de rendimiento escolar">
                                📊 Rendimiento Clave (6 cols)
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-outline-primary btn-sm px-2 py-1 rounded-2 fw-medium shadow-none" onclick="applyColumnsPreset('basicas')" title="Muestra solo 3 columnas básicas para un listado simple">
                                📌 Solo Básicas (3 cols: Alumno, Curso, Carnet)
                            </button>
                            <button type="button" class="btn btn-outline-info btn-sm px-2 py-1 rounded-2 fw-medium shadow-none" onclick="applyColumnsPreset('estandar')" title="Muestra 6 columnas de datos demográficos">
                                📋 Ficha Estándar (6 cols)
                            </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-outline-success btn-sm px-2 py-1 rounded-2 fw-medium shadow-none" onclick="applyColumnsPreset('todas')">
                            📑 Todas las Columnas
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm px-2 py-1 rounded-2 fw-medium shadow-none" onclick="selectAllColumns(false)">
                            ✕ Limpiar Selección
                        </button>
                        <div class="ms-auto">
                            <span class="badge bg-primary rounded-pill px-3 py-2" id="countColsBadge">0 seleccionadas</span>
                        </div>
                    </div>

                    <div class="row g-2" id="reportColsContainer">
                        <?php
                        if ($isAcademico) {
                            $availableCols = [
                                'puesto_ranking' => '🏆 Puesto / Ranking',
                                'nombre_completo' => 'Nombre Estudiante',
                                'genero' => 'Género',
                                'nivel' => 'Nivel',
                                'grado' => 'Curso / Grado',
                                'paralelo' => 'Paralelo',
                                'promedio_t1' => 'Promedio T1',
                                'promedio_t2' => 'Promedio T2',
                                'promedio_t3' => 'Promedio T3',
                                'promedio_general' => 'Promedio General',
                                'materias_aprobadas' => 'Mat. Aprobadas',
                                'materias_reprobadas' => 'Mat. Reprobadas',
                                'total_materias' => 'Total Materias',
                                'estado_final' => 'Estado Final',
                                'detalle_materias' => 'Detalle Materias',
                                'rude' => 'RUDE',
                                'ci' => 'Carnet (CI)',
                            ];
                        } else {
                            $availableCols = [
                                'rude' => 'RUDE',
                                'nombre_completo' => 'Nombre Completo',
                                'nombres' => 'Nombres',
                                'apellido_paterno' => 'Ap. Paterno',
                                'apellido_materno' => 'Ap. Materno',
                                'nivel' => 'Nivel',
                                'grado' => 'Curso/Grado',
                                'paralelo' => 'Paralelo',
                                'genero' => 'Género',
                                'fecha_nacimiento' => 'F. Nacimiento',
                                'edad' => 'Edad',
                                'pais' => 'País',
                                'provincia_departamento' => 'Departamento',
                                'cultura' => 'Cultura',
                                'idioma' => 'Idioma',
                                'tiene_seguro' => 'Seguro Salud',
                                'tiene_dificultad' => 'Dificultad/Discap.',
                                'tipo_dificultad' => 'Detalle Discapacidad',
                                'ci' => 'Carnet (CI)',
                                'certificado_nacimiento' => 'Certificado Nac.',
                            ];
                        }

                        $chipClass = $isAcademico ? 'selected-academic' : 'selected-personal';
                        foreach ($availableCols as $cKey => $cLabel):
                            $selected = in_array($cKey, $columnas, true);
                        ?>
                            <div class="col-6 col-sm-4 col-md-3">
                                <div class="column-chip <?= $selected ? $chipClass : '' ?>"
                                     data-col="<?= e($cKey) ?>"
                                     onclick="toggleColumnChip(this, '<?= $chipClass ?>')">
                                    <input class="d-none col-input" type="checkbox" name="columnas[]" value="<?= e($cKey) ?>" id="col_<?= e($cKey) ?>" <?= $selected ? 'checked' : '' ?>>
                                    <span class="text-truncate"><?= e($cLabel) ?></span>
                                    <span class="chip-check">✓</span>
                                    <input type="hidden" name="columnas_orden[<?= e($cKey) ?>]" class="col-order" value="<?= $selected ? array_search($cKey, $columnas, true) + 1 : 999 ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if ($isAcademico && !empty($materiasDisponibles)): ?>
                            <div class="col-12 mt-3 pt-3 border-top">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                                    <div>
                                        <span class="fw-bold small text-primary d-flex align-items-center gap-1">
                                            📚 Columnas de Materias Individuales
                                        </span>
                                        <small class="text-muted">Desglosa la nota de cada materia en su propia columna individual:</small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size:0.75rem;" onclick="toggleMateriasColumns(true)">
                                            + Marcar Todas las Materias
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size:0.75rem;" onclick="toggleMateriasColumns(false)">
                                            - Desmarcar Materias
                                        </button>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <?php foreach ($materiasDisponibles as $m): ?>
                                        <?php
                                        $colKey = 'col_mat_' . $m['id_materia'];
                                        $selected = in_array($colKey, $columnas, true);
                                        ?>
                                        <div class="col-6 col-sm-4 col-md-3">
                                            <div class="column-chip column-chip-materia <?= $selected ? $chipClass : '' ?>"
                                                 data-col="<?= e($colKey) ?>"
                                                 onclick="toggleColumnChip(this, '<?= $chipClass ?>')">
                                                <input class="d-none col-input" type="checkbox" name="columnas[]" value="<?= e($colKey) ?>" id="col_<?= e($colKey) ?>" <?= $selected ? 'checked' : '' ?>>
                                                <span class="text-truncate" title="<?= e($m['nombre']) ?>"><?= e($m['nombre']) ?></span>
                                                <span class="chip-check">✓</span>
                                                <input type="hidden" name="columnas_orden[<?= e($colKey) ?>]" class="col-order" value="<?= $selected ? array_search($colKey, $columnas, true) + 1 : 999 ?>">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Footer Navigation -->
                    <div class="tab-nav-footer">
                        <?php if ($isAcademico): ?>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-excelencia')">
                                &larr; Anterior: Excelencia
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="goToTab('tab-documentacion')">
                                &larr; Anterior: Documentación
                            </button>
                        <?php endif; ?>
                        <button type="submit" name="accion" value="generar" class="btn btn-primary btn-sm px-4 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                            Visualizar Reporte Ahora &rarr;
                        </button>
                    </div>
                </div>

                <!-- ================================================================= -->
                <!-- PESTAÑA: VISUALIZAR REPORTE (A ancho completo con resultados)     -->
                <!-- ================================================================= -->
                <div class="tab-pane fade <?= $activeTabId === 'tab-reporte' ? 'show active' : '' ?>" id="tab-reporte" role="tabpanel">
                    <?php if ($resultados === null): ?>
                        <!-- ESTADO VACÍO: AÚN NO SE HA GENERADO -->
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <span class="d-inline-flex p-3 rounded-circle bg-primary-subtle text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                                </span>
                            </div>
                            <h5 class="fw-bold">La vista previa aún no ha sido generada</h5>
                            <p class="text-muted small mx-auto" style="max-width: 480px;">
                                Configura los filtros en las pestañas anteriores y haz clic en el botón a continuación para procesar la información de la base de datos y mostrar la tabla de resultados.
                            </p>
                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <button type="submit" name="accion" value="generar" class="btn btn-primary px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
                                    <span>Generar y Visualizar Reporte</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary px-3 py-2" onclick="goToTab('tab-academico')">
                                    Revisar Filtros
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- RESULTADOS GENERADOS -->
                        <div class="mb-3">
                            <!-- TARJETAS DE KPIS RESUMEN -->
                            <div class="row g-2 mb-3">
                                <div class="col-6 col-md-3">
                                    <div class="p-3 rounded-3 border bg-body d-flex align-items-center gap-3">
                                        <div class="rounded-circle p-2 bg-primary-subtle text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                                        </div>
                                        <div>
                                            <div class="small text-muted">Total Alumnos</div>
                                            <div class="fs-5 fw-bold"><?= $resultadosCount ?></div>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!empty($metricas['has_genero'])): ?>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded-3 border bg-body d-flex align-items-center gap-3">
                                            <div class="rounded-circle p-2 bg-info-subtle text-info">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                            </div>
                                            <div>
                                                <div class="small text-muted">Varones / Mujeres</div>
                                                <div class="fs-6 fw-bold"><?= $metricas['varones'] ?> V / <?= $metricas['mujeres'] ?> M</div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($metricas['has_estado'])): ?>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded-3 border bg-body d-flex align-items-center gap-3">
                                            <div class="rounded-circle p-2 bg-success-subtle text-success">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                            </div>
                                            <div>
                                                <div class="small text-muted">Aprobados / Reprob.</div>
                                                <div class="fs-6 fw-bold">
                                                    <span class="text-success"><?= $metricas['aprobados'] ?></span> / <span class="text-danger"><?= $metricas['reprobados'] ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($metricas['has_promedio']) && $metricas['promedio_general'] !== null): ?>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 rounded-3 border bg-body d-flex align-items-center gap-3">
                                            <div class="rounded-circle p-2 bg-warning-subtle text-warning-emphasis">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                            </div>
                                            <div>
                                                <div class="small text-muted">Promedio General</div>
                                                <div class="fs-5 fw-bold <?= (float)$metricas['promedio_general'] < 51 ? 'text-danger' : 'text-success' ?>">
                                                    <?= number_format((float)$metricas['promedio_general'], 2) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- TOOLBAR DE LA TABLA -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 p-2 rounded bg-body-tertiary border">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="text" id="filterResultInput" class="form-control form-control-sm" placeholder="🔍 Buscar en tabla..." style="width: 220px;" onkeyup="filterLiveResults()">
                                    <span class="badge bg-secondary-subtle text-secondary small rounded-pill"><?= $resultadosCount ?> registros</span>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit" name="accion" value="excel" class="btn btn-outline-success btn-sm px-3 d-inline-flex align-items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                        <span>Descargar Excel</span>
                                    </button>
                                    <button type="submit" name="accion" value="pdf" class="btn btn-outline-danger btn-sm px-3 d-inline-flex align-items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                        <span>Descargar PDF</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="window.print()">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                        <span>Imprimir</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm px-3" onclick="goToTab('tab-academico')">
                                        &larr; Ajustar Filtros
                                    </button>
                                </div>
                            </div>

                            <!-- TABLA DE RESULTADOS A ANCHO COMPLETO -->
                            <?php if ($resultadosCount > 0): ?>
                                <div class="table-responsive border rounded-3 report-table-wrapper" style="max-height: 60vh;">
                                    <table class="table table-hover table-striped align-middle report-table mb-0" id="resultsTable">
                                        <thead class="table-light sticky-top">
                                            <tr>
                                                <th style="width: 42px;" class="text-center">#</th>
                                                <?php foreach ($columnas as $col): ?>
                                                    <th class="sortable text-nowrap" data-sort="none" onclick="sortTable(this)">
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
                                                        $val = $row[$col] ?? '';
                                                        if ($col === 'fecha_nacimiento' && !empty($val)) {
                                                            $val = date('d/m/Y', strtotime((string)$val));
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
                                                            <?php elseif (in_array($col, ['promedio_t1', 'promedio_t2', 'promedio_t3', 'promedio_general'], true) && is_numeric($val)): ?>
                                                                <strong class="<?= (float)$val < 51 ? 'text-danger' : 'text-success' ?>">
                                                                    <?= number_format((float)$val, 2) ?>
                                                                </strong>
                                                            <?php elseif ($col === 'genero'): ?>
                                                                <span class="badge bg-secondary-subtle text-secondary"><?= e((string)$val) ?></span>
                                                            <?php elseif ($col === 'tiene_seguro'): ?>
                                                                <?php if (strpos(strtolower((string)$val), 'con') !== false || (string)$val === 'Sí'): ?>
                                                                    <span class="badge bg-success-subtle text-success">Con Seguro</span>
                                                                <?php else: ?>
                                                                    <span class="text-muted small">Sin Seguro</span>
                                                                <?php endif; ?>
                                                            <?php elseif ($col === 'certificado_nacimiento'): ?>
                                                                <?php if (strpos(strtolower((string)$val), 'con') !== false): ?>
                                                                    <span class="badge bg-primary-subtle text-primary">Registrado</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-warning-subtle text-warning-emphasis">Sin Certificado</span>
                                                                <?php endif; ?>
                                                            <?php elseif ($col === 'tiene_dificultad'): ?>
                                                                <?php if ((int)$val === 1 || strtolower((string)$val) === 'sí'): ?>
                                                                    <span class="badge bg-warning-subtle text-warning-emphasis">Sí</span>
                                                                <?php else: ?>
                                                                    <span class="text-muted small">No</span>
                                                                <?php endif; ?>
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
                            <?php else: ?>
                                <div class="card-body text-center py-5 text-muted border rounded-3 bg-body">
                                    <div class="mb-2 fs-2">🔍</div>
                                    <h6 class="fw-bold">No se encontraron estudiantes</h6>
                                    <p class="small mb-3">No existen registros que coincidan exactamente con la combinación de filtros aplicada.</p>
                                    <button type="button" class="btn btn-outline-primary btn-sm px-3" onclick="goToTab('tab-academico')">
                                        Modificar Filtros
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</form>

<script>
const isAcademicoMode = <?= $isAcademico ? 'true' : 'false' ?>;
const activeChipClass = isAcademicoMode ? 'selected-academic' : 'selected-personal';

const subkeys = isAcademicoMode
    ? ['nivel', 'grado', 'paralelo', 'modo_notas', 'trimestre', 'estado', 'genero', 'primeros']
    : ['nivel', 'grado', 'paralelo', 'genero', 'edad', 'cultura', 'idioma', 'discapacidad', 'dificultad', 'seguro', 'ci', 'cert'];

const groupKeys = isAcademicoMode
    ? ['academico', 'info_acad', 'excelencia']
    : ['academico', 'demografico', 'cultural', 'salud', 'documentacion'];

// Manejadores específicos para Modalidad de Notas y Top N
function onModoNotasSelect(modo) {
    const sw = document.getElementById('sw_sub_modo_notas');
    const badge = document.getElementById('badge_status_modo_notas');
    const lblProm = document.getElementById('label_modo_promedio');
    const lblTodas = document.getElementById('label_modo_todas');
    
    if (lblProm && lblTodas) {
        if (modo === 'todas_materias') {
            lblTodas.className = 'card p-3 h-100 border-primary bg-primary-subtle rounded-3 cursor-pointer shadow-none transition-all';
            lblProm.className = 'card p-3 h-100 border bg-body rounded-3 cursor-pointer shadow-none transition-all';
            if (badge) {
                badge.textContent = '✓ Todas las Materias';
                badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
            }
            if (sw) sw.checked = true;
        } else {
            lblProm.className = 'card p-3 h-100 border-primary bg-primary-subtle rounded-3 cursor-pointer shadow-none transition-all';
            lblTodas.className = 'card p-3 h-100 border bg-body rounded-3 cursor-pointer shadow-none transition-all';
            if (badge) {
                badge.textContent = 'Solo Promedio';
                badge.className = 'badge bg-light text-muted border rounded-pill small';
            }
            if (sw) sw.checked = false;
        }
    }
    onSubfilterControlChange('modo_notas');
}

function setTopN(n) {
    const input = document.getElementById('input_primeros_n');
    const sw = document.getElementById('sw_sub_primeros');
    const badge = document.getElementById('badge_status_primeros');
    if (input) {
        input.value = n;
    }
    if (sw) {
        sw.checked = (n !== '' && parseInt(n) > 0);
    }
    if (badge) {
        if (n !== '' && parseInt(n) > 0) {
            badge.textContent = 'Top ' + n;
            badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
        } else {
            badge.textContent = 'Inactivo';
            badge.className = 'badge bg-light text-muted border rounded-pill small';
        }
    }
    onSubfilterControlChange('primeros');
}

function onPrimerosInputChange() {
    const input = document.getElementById('input_primeros_n');
    const sw = document.getElementById('sw_sub_primeros');
    const badge = document.getElementById('badge_status_primeros');
    if (!input) return;
    const val = input.value.trim();
    const n = parseInt(val);
    if (sw) {
        sw.checked = (!isNaN(n) && n > 0);
    }
    if (badge) {
        if (!isNaN(n) && n > 0) {
            badge.textContent = 'Top ' + n;
            badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
        } else {
            badge.textContent = 'Inactivo';
            badge.className = 'badge bg-light text-muted border rounded-pill small';
        }
    }
    onSubfilterControlChange('primeros');
}

// Navegación entre pestañas programática
function goToTab(tabId) {
    const triggerEl = document.querySelector(`button[data-bs-target="#${tabId}"]`);
    if (triggerEl) {
        const tab = new bootstrap.Tab(triggerEl);
        tab.show();
        const tabInput = document.getElementById('tabActivaInput');
        if (tabInput) tabInput.value = tabId;
        window.scrollTo({ top: triggerEl.closest('.report-tabs-card').offsetTop - 20, behavior: 'smooth' });
    }
}

// Escuchar cambios de pestañas para sincronizar campo hidden
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.report-tabs-nav button[data-bs-toggle="tab"]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function(e) {
            const targetId = e.target.getAttribute('data-bs-target').replace('#', '');
            const tabInput = document.getElementById('tabActivaInput');
            if (tabInput) tabInput.value = targetId;
            updateGroupCounters();
            updateColumnsCount();
        });
    });
});

// Gestión de subfiltros individuales
function toggleSubfilter(subKey, forceState) {
    const sw = document.getElementById('sw_sub_' + subKey);
    const card = document.getElementById('card_sub_' + subKey);
    const badge = document.getElementById('badge_status_' + subKey);
    if (!sw) return;

    if (forceState !== undefined) {
        sw.checked = forceState;
    }

    const isEnabled = sw.checked;

    if (card) {
        if (isEnabled) card.classList.add('is-active');
        else card.classList.remove('is-active');
    }

    if (badge) {
        if (isEnabled) {
            badge.textContent = '✓ Activo';
            badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
        } else {
            badge.textContent = 'Inactivo';
            badge.className = 'badge bg-light text-muted border rounded-pill small';
        }
    }

    // Auto-habilitar grupo maestro si se enciende un subfiltro
    const body = sw.closest('.group-body');
    if (body && isEnabled) {
        const groupKey = body.id.replace('body_', '');
        const masterSw = document.getElementById('switch_master_' + groupKey);
        if (masterSw && !masterSw.checked) {
            masterSw.checked = true;
        }
    }
    updateGroupCounters();
}

// Auto-activación al interactuar con cualquier control dentro de un subfiltro
function onSubfilterControlChange(subKey) {
    const sw = document.getElementById('sw_sub_' + subKey);
    if (sw && !sw.checked) {
        sw.checked = true;
        toggleSubfilter(subKey, true);
    } else {
        updateGroupCounters();
    }
}

// Gestión de grupo maestro de filtros
function toggleFilterGroup(groupKey) {
    const masterSw = document.getElementById('switch_master_' + groupKey);
    const body = document.getElementById('body_' + groupKey);
    if (!masterSw || !body) return;

    const isChecked = masterSw.checked;
    if (!isChecked) {
        // Desactiva subfiltros pero deja todo visible y legible
        body.querySelectorAll('.subfilter-switch').forEach(sw => {
            sw.checked = false;
            const subKey = sw.id.replace('sw_sub_', '');
            toggleSubfilter(subKey, false);
        });
    }
    updateGroupCounters();
}

// Actualizar contadores y badges en las pestañas
function updateGroupCounters() {
    groupKeys.forEach(grp => {
        const body = document.getElementById('body_' + grp);
        const counter = document.getElementById('counter_' + grp);
        const tabBadge = document.getElementById('tabBadge_' + grp);
        if (!body) return;

        const activeSub = body.querySelectorAll('.subfilter-switch:checked').length;
        const text = activeSub + (activeSub === 1 ? ' activo' : ' activos');

        if (counter) counter.textContent = text;
        if (tabBadge) {
            tabBadge.textContent = activeSub > 0 ? activeSub : '0';
            const isTabActive = tabBadge.closest('.nav-link')?.classList.contains('active');
            if (activeSub > 0) {
                tabBadge.className = isTabActive
                    ? 'badge bg-white text-dark rounded-pill small ms-1 fw-bold shadow-sm'
                    : 'badge bg-primary text-white rounded-pill small ms-1 fw-bold';
            } else {
                tabBadge.className = isTabActive
                    ? 'badge bg-white text-dark rounded-pill small ms-1 opacity-75'
                    : 'badge bg-secondary-subtle text-secondary rounded-pill small ms-1';
            }
        }
    });
}

// Selector de Columnas
function toggleColumnChip(chipEl, chipClass) {
    const input = chipEl.querySelector('.col-input');
    const orderInput = chipEl.querySelector('.col-order');
    const isSelected = input.checked;
    const cls = chipClass || activeChipClass;

    if (isSelected) {
        input.checked = false;
        chipEl.classList.remove(cls, 'selected-personal', 'selected-academic');
        orderInput.value = 999;
    } else {
        input.checked = true;
        chipEl.classList.add(cls);
        const orders = [...document.querySelectorAll('.col-order')].map(i => parseInt(i.value)).filter(v => v < 999);
        orderInput.value = orders.length > 0 ? Math.max(...orders) + 1 : 1;
    }
    updateColumnsCount();
}

function selectAllColumns(selectAll) {
    document.querySelectorAll('#reportColsContainer .column-chip').forEach(chip => {
        const input = chip.querySelector('.col-input');
        const orderInput = chip.querySelector('.col-order');
        input.checked = selectAll;

        if (selectAll) {
            chip.classList.add(activeChipClass);
            orderInput.value = 1;
        } else {
            chip.classList.remove(activeChipClass, 'selected-personal', 'selected-academic');
            orderInput.value = 999;
        }
    });
    updateColumnsCount();
}

function applyColumnsPreset(presetType) {
    selectAllColumns(false);

    let targetCols = [];
    if (isAcademicoMode) {
        if (presetType === 'basicas') {
            targetCols = ['nombre_completo', 'grado', 'promedio_general'];
        } else if (presetType === 'rendimiento') {
            targetCols = ['puesto_ranking', 'nombre_completo', 'grado', 'paralelo', 'promedio_general', 'estado_final'];
        } else if (presetType === 'todas') {
            selectAllColumns(true);
            return;
        }
    } else {
        if (presetType === 'basicas') {
            targetCols = ['nombre_completo', 'grado', 'ci'];
        } else if (presetType === 'estandar') {
            targetCols = ['nombre_completo', 'grado', 'paralelo', 'genero', 'edad', 'ci'];
        } else if (presetType === 'todas') {
            selectAllColumns(true);
            return;
        }
    }

    targetCols.forEach((colKey, index) => {
        const chip = document.querySelector(`.column-chip[data-col="${colKey}"]`);
        if (chip) {
            const input = chip.querySelector('.col-input');
            const orderInput = chip.querySelector('.col-order');
            if (input) input.checked = true;
            if (orderInput) orderInput.value = index + 1;
            chip.classList.add(activeChipClass);
        }
    });
    updateColumnsCount();
}

function toggleMateriasColumns(select) {
    document.querySelectorAll('#reportColsContainer .column-chip-materia').forEach((chip, index) => {
        const input = chip.querySelector('.col-input');
        const orderInput = chip.querySelector('.col-order');
        if (input) input.checked = select;
        if (select) {
            chip.classList.add(activeChipClass);
            if (orderInput) orderInput.value = 50 + index;
        } else {
            chip.classList.remove(activeChipClass, 'selected-personal', 'selected-academic');
            if (orderInput) orderInput.value = 999;
        }
    });
    updateColumnsCount();
}

function updateColumnsCount() {
    const totalSelected = document.querySelectorAll('#reportColsContainer .col-input:checked').length;
    const badge = document.getElementById('countColsBadge');
    const tabBadge = document.getElementById('tabBadge_columnas');
    if (badge) badge.textContent = totalSelected + (totalSelected === 1 ? ' seleccionada' : ' seleccionadas');
    if (tabBadge) {
        tabBadge.textContent = totalSelected;
        const isTabActive = tabBadge.closest('.nav-link')?.classList.contains('active');
        if (totalSelected > 0) {
            tabBadge.className = isTabActive
                ? 'badge bg-white text-dark rounded-pill small ms-1 fw-bold shadow-sm'
                : 'badge bg-primary text-white rounded-pill small ms-1 fw-bold';
        } else {
            tabBadge.className = isTabActive
                ? 'badge bg-white text-dark rounded-pill small ms-1 opacity-75'
                : 'badge bg-secondary-subtle text-secondary rounded-pill small ms-1';
        }
    }
}

// Búsqueda en vivo en la tabla de resultados
function filterLiveResults() {
    const input = document.getElementById('filterResultInput');
    if (!input) return;
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#resultsTable tbody tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
}

// Ordenamiento de tabla por clic en encabezados
function sortTable(th) {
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

// En el envío del formulario, deshabilitar inputs de subfiltros inactivos para no filtrar por ellos
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reportConstructorForm');
    if (form) {
        form.addEventListener('submit', function() {
            subkeys.forEach(k => {
                const sw = document.getElementById('sw_sub_' + k);
                const ctrl = document.getElementById('ctrl_' + k);
                if (sw && ctrl && !sw.checked) {
                    if (k === 'modo_notas') {
                        return;
                    }
                    ctrl.querySelectorAll('input:not(.subfilter-switch), select').forEach(el => {
                        el.disabled = true;
                    });
                } else if (ctrl) {
                    ctrl.querySelectorAll('input, select').forEach(el => {
                        el.disabled = false;
                    });
                }
            });
        });
    }

    // Inicialización de cada subfiltro (todos visibles, interactivos, y con listeners de auto-activación)
    subkeys.forEach(k => {
        const sw = document.getElementById('sw_sub_' + k);
        const card = document.getElementById('card_sub_' + k);
        const badge = document.getElementById('badge_status_' + k);
        const ctrl = document.getElementById('ctrl_' + k);
        if (sw) {
            if (k === 'primeros') {
                const inputN = document.getElementById('input_primeros_n');
                if (inputN && inputN.value && parseInt(inputN.value) > 0) {
                    sw.checked = true;
                }
            } else if (k === 'modo_notas') {
                const checkedRadio = document.querySelector('input[name="filtros[modo_calificaciones]"]:checked');
                if (checkedRadio && checkedRadio.value === 'todas_materias') {
                    sw.checked = true;
                }
            }

            const isEnabled = sw.checked;
            if (card) {
                if (isEnabled) card.classList.add('is-active');
                else card.classList.remove('is-active');
            }
            if (badge) {
                if (k === 'primeros' && isEnabled) {
                    const inputN = document.getElementById('input_primeros_n');
                    badge.textContent = 'Top ' + (inputN ? inputN.value : '');
                    badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
                } else if (k === 'modo_notas') {
                    if (isEnabled) {
                        badge.textContent = '✓ Todas las Materias';
                        badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
                    } else {
                        badge.textContent = 'Solo Promedio';
                        badge.className = 'badge bg-light text-muted border rounded-pill small';
                    }
                } else if (isEnabled) {
                    badge.textContent = '✓ Activo';
                    badge.className = 'badge bg-primary text-white rounded-pill small fw-semibold';
                } else {
                    badge.textContent = 'Inactivo';
                    badge.className = 'badge bg-light text-muted border rounded-pill small';
                }
            }
            if (ctrl) {
                // Siempre habilitado para ver e interactuar
                ctrl.querySelectorAll('input:not(.subfilter-switch), select').forEach(el => {
                    el.disabled = false;
                    el.addEventListener('change', () => onSubfilterControlChange(k));
                    el.addEventListener('input', () => onSubfilterControlChange(k));
                });
            }
        }
    });

    updateGroupCounters();
    updateColumnsCount();
});
</script>
