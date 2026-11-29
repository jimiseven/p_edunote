<?php
$df = $student['dificultades'] ?? [
    'tiene_dificultad' => 0,
    'auditiva' => 'ninguna',
    'visual' => 'ninguna',
    'intelectual' => 'ninguna',
    'fisico_motora' => 'ninguna',
    'psiquica_mental' => 'ninguna',
    'autista' => 'ninguna',
];

$areaLabels = [
    'auditiva' => [
        'nombre' => 'Auditiva',
        'desc' => 'Audición, hipoacusia o pérdida sonora',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"></path><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>'
    ],
    'visual' => [
        'nombre' => 'Visual',
        'desc' => 'Agudeza visual, baja visión o limitación visual',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>'
    ],
    'intelectual' => [
        'nombre' => 'Intelectual',
        'desc' => 'Procesamiento cognitivo, retención o comprensión',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>'
    ],
    'fisico_motora' => [
        'nombre' => 'Físico - Motora',
        'desc' => 'Movilidad, desplazamiento o destreza motora',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="3"></circle><line x1="12" y1="8" x2="12" y2="15"></line><line x1="8" y1="12" x2="16" y2="12"></line><line x1="9" y1="20" x2="12" y2="15"></line><line x1="15" y1="20" x2="12" y2="15"></line></svg>'
    ],
    'psiquica_mental' => [
        'nombre' => 'Psíquica / Mental',
        'desc' => 'Esfera socioemocional, conductual o psicosocial',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>'
    ],
    'autista' => [
        'nombre' => 'Autista (TEA)',
        'desc' => 'Condición del espectro autista o comunicación social',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>'
    ],
];

$activeDisabilities = [];
foreach ($areaLabels as $k => $info) {
    $level = $df[$k] ?? 'ninguna';
    if ($level !== 'ninguna') {
        $activeDisabilities[$k] = $level;
    }
}
$hasDisability = !empty($df['tiene_dificultad']) || !empty($activeDisabilities);

if (!function_exists('renderDisabilityBadge')) {
    function renderDisabilityBadge(string $level): string {
        switch ($level) {
            case 'leve':
                return '<span class="badge badge-subtle-warning px-2 py-1"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>Leve</span>';
            case 'grave':
                return '<span class="badge badge-subtle-danger px-2 py-1"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>Grave</span>';
            case 'muy_grave':
                return '<span class="badge badge-subtle-danger px-2 py-1 fw-bold"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>Muy Grave</span>';
            case 'multiple':
                return '<span class="badge badge-subtle-secondary px-2 py-1 fw-bold">Múltiple</span>';
            case 'ninguna':
            default:
                return '<span class="badge badge-subtle-secondary px-2 py-1">Ninguna</span>';
        }
    }
}
$academicHistory = $academicHistory ?? [];
$activeTab = ($activeTab ?? 'personal') === 'historial' ? 'historial' : 'personal';
$latestHistory = $academicHistory[0] ?? null;

$showTabs = [
    [
        'id' => 'tab-personal',
        'key' => 'personal',
        'label' => 'Información Personal',
        'gradient' => 'linear-gradient(135deg, #388cff, #4abff9)',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>',
    ],
    [
        'id' => 'tab-historial',
        'key' => 'historial',
        'label' => 'Historial Académico',
        'gradient' => 'linear-gradient(135deg, #10b981, #34d399)',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>',
    ],
];
?>

<style>
@media print {
    .no-print, .sidebar, .sidebar-scope { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
    .card.shadow-lg { box-shadow: none !important; border: 0 !important; }
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2 no-print">
    <div>
        <h1 class="main-title mb-1">Detalle de Estudiante</h1>
        <div class="d-flex flex-wrap align-items-center gap-2 text-muted">
            <span><?= e(trim($student['apellido_paterno'] . ' ' . $student['apellido_materno'] . ' ' . $student['nombres'])) ?></span>
            <?php if (!empty($student['rude'])): ?>
                <span class="badge bg-secondary-subtle text-secondary font-monospace">RUDE: <?= e($student['rude']) ?></span>
            <?php endif; ?>
            <?php if (!empty($student['nivel'])): ?>
                <span class="badge badge-subtle-primary"><?= e($student['nivel'] . ' ' . $student['grado'] . '° ' . $student['paralelo']) ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= e(base_url('/estudiantes/edit?id=' . $student['id_estudiante'])) ?>"
           id="btnEditarEstudiante"
           class="btn btn-primary-gradient <?= $activeTab === 'historial' ? 'd-none' : '' ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            <span>Editar</span>
        </a>
        <a href="<?= e(base_url('/estudiantes')) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Volver</span>
        </a>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm no-print" role="alert">
        <strong>¡Éxito!</strong> <?= e($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print" role="alert">
        <strong>Error:</strong> <?= e($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-lg" style="border: 0; border-radius: 16px; overflow: hidden; border-top: 4px solid transparent; border-image: linear-gradient(90deg, #388cff, #10b981, #f59e0b) 1;">
    <div class="card-header p-3 no-print" style="background: var(--table-header-bg); border-bottom: 1px solid var(--bs-border-color);">
        <ul class="nav nav-pills nav-fill" role="tablist" style="gap: 0.5rem;">
            <?php foreach ($showTabs as $t): $isTabActive = ($activeTab === $t['key']); ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $isTabActive ? 'active' : '' ?> fw-medium text-nowrap d-flex align-items-center justify-content-center"
                            id="<?= e($t['id']) ?>-btn"
                            data-bs-toggle="tab"
                            data-bs-target="#<?= e($t['id']) ?>"
                            type="button"
                            role="tab"
                            aria-selected="<?= $isTabActive ? 'true' : 'false' ?>"
                            data-default-bg="<?= e($t['gradient']) ?>"
                            style="<?= $isTabActive ? 'background: ' . $t['gradient'] . '; color: #fff;' : 'background: var(--table-cell-bg); color: var(--main-text);' ?> border-radius: 10px; border: 1px solid var(--bs-border-color); padding: 0.85rem 1rem;">
                        <?= $t['icon'] ?>
                        <span><?= e($t['label']) ?></span>
                        <?php if ($t['key'] === 'historial' && !empty($academicHistory)): ?>
                            <span class="badge bg-light text-dark ms-2 rounded-pill"><?= count($academicHistory) ?></span>
                        <?php endif; ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="card-body p-4">
        <div class="tab-content">
            <!-- PESTAÑA 1: INFORMACIÓN PERSONAL -->
            <div class="tab-pane fade <?= $activeTab === 'personal' ? 'show active' : '' ?>" id="tab-personal" role="tabpanel">
                <div class="row g-3">
    <!-- 1. BASICO -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                <span>Datos del Estudiante</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombres</dt><dd class="col-sm-8"><?= e($student['nombres']) ?></dd>
                    <dt class="col-sm-4">Apellidos</dt><dd class="col-sm-8"><?= e(trim($student['apellido_paterno'] . ' ' . $student['apellido_materno'])) ?></dd>
                    <dt class="col-sm-4">RUDE</dt><dd class="col-sm-8"><span class="badge bg-secondary-subtle text-secondary font-monospace"><?= e($student['rude']) ?></span></dd>
                    <dt class="col-sm-4">CI</dt><dd class="col-sm-8"><?= e($student['ci'] ?: 'Sin CI registrado') ?></dd>
                    <dt class="col-sm-4">Género</dt><dd class="col-sm-8"><?= e($student['genero']) ?></dd>
                    <dt class="col-sm-4">Nacimiento</dt><dd class="col-sm-8"><?= e($student['fecha_nacimiento'] ?: 'No registrado') ?></dd>
                    <dt class="col-sm-4">País</dt><dd class="col-sm-8"><?= e($student['pais']) ?></dd>
                    <dt class="col-sm-4">Provincia/Depto.</dt><dd class="col-sm-8"><?= e($student['provincia_departamento']) ?></dd>
                    <?php if ($student['nivel']): ?>
                    <dt class="col-sm-4">Curso</dt><dd class="col-sm-8"><span class="badge bg-primary-subtle text-primary fw-bold"><?= e($student['nivel'] . ' ' . $student['grado'] . '° ' . $student['paralelo']) ?></span></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>
    </div>

    <!-- 2. RESPONSABLE -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>Responsable Principal</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombres</dt><dd class="col-sm-8"><?= e($student['resp_nombres'] ?? '') ?></dd>
                    <dt class="col-sm-4">Apellidos</dt><dd class="col-sm-8"><?= e(trim(($student['resp_apellido_paterno'] ?? '') . ' ' . ($student['resp_apellido_materno'] ?? ''))) ?></dd>
                    <dt class="col-sm-4">CI</dt><dd class="col-sm-8"><?= e($student['resp_ci'] ?? 'No registrado') ?></dd>
                    <dt class="col-sm-4">Parentesco</dt><dd class="col-sm-8"><span class="badge bg-success-subtle text-success"><?= e($student['resp_parentesco'] ?? 'Tutor') ?></span></dd>
                    <dt class="col-sm-4">Celular</dt><dd class="col-sm-8"><?= e($student['resp_celular'] ?? 'No registrado') ?></dd>
                    <dt class="col-sm-4">Dirección</dt><dd class="col-sm-8"><?= e($student['resp_direccion'] ?? 'No registrada') ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- 3. DISCAPACIDAD Y DIFICULTADES DE APRENDIZAJE (SIEMPRE VISIBLE Y COMPLETA) -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100 <?= $hasDisability ? 'border-warning' : 'border-light-subtle' ?>">
            <div class="card-header d-flex justify-content-between align-items-center <?= $hasDisability ? 'bg-warning text-dark' : 'bg-primary text-white' ?>">
                <div class="d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <span class="fw-bold">Discapacidad y Dificultades de Aprendizaje</span>
                </div>
                <button type="button" class="btn btn-sm <?= $hasDisability ? 'btn-dark' : 'btn-light text-primary' ?> py-0 px-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalDiscapacidad" style="font-size: 0.82rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    Actualizar
                </button>
            </div>
            <div class="card-body">
                <!-- Banner de Diagnóstico / Estado General -->
                <?php if ($hasDisability): ?>
                    <div class="alert alert-warning d-flex align-items-start gap-2 py-2 px-3 mb-3 border-warning">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-warning flex-shrink-0 mt-1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <div>
                            <div class="fw-bold text-dark">Condición de Discapacidad / Dificultad Registrada</div>
                            <small class="text-dark d-block">Registra afectación en <strong><?= count($activeDisabilities) ?: 1 ?></strong> área(s). Requiere seguimiento psicopedagógico y adaptaciones curriculares en aula.</small>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success d-flex align-items-start gap-2 py-2 px-3 mb-3 border-success-subtle bg-success-subtle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-success flex-shrink-0 mt-1"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <div>
                            <div class="fw-bold text-success">✓ Sin Discapacidad Registrada</div>
                            <small class="text-success-emphasis d-block">El estudiante no presenta dificultades de aprendizaje ni condiciones de discapacidad reportadas en su evaluación RUDE.</small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tabla detallada de las 6 áreas evaluadas -->
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="font-size: 0.8rem;">Área Evaluada</th>
                                <th style="font-size: 0.8rem;">Descripción</th>
                                <th class="text-end" style="font-size: 0.8rem;">Condición</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($areaLabels as $k => $info): 
                                $lvl = $df[$k] ?? 'ninguna';
                                $isAffected = ($lvl !== 'ninguna');
                            ?>
                                <tr class="<?= $isAffected ? 'table-warning' : '' ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="<?= $isAffected ? 'text-warning' : 'text-secondary' ?>"><?= $info['icon'] ?></span>
                                            <span class="fw-semibold <?= $isAffected ? 'text-dark' : '' ?>"><?= e($info['nombre']) ?></span>
                                        </div>
                                    </td>
                                    <td><small class="text-muted"><?= e($info['desc']) ?></small></td>
                                    <td class="text-end"><?= renderDisabilityBadge($lvl) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Resumen de orientación pedagógica -->
                <div class="mt-3 p-2 rounded bg-light border small text-muted">
                    <div class="d-flex align-items-center gap-1 mb-1 fw-semibold text-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        <span>Orientación para Inclusión Educativa</span>
                    </div>
                    <?php if ($hasDisability): ?>
                        <span>Se sugiere coordinar con la Comisión Técnico Pedagógica y maestros de aula para implementar apoyos visuales, auditivos o tiempos adicionales según la necesidad reportada.</span>
                    <?php else: ?>
                        <span>El estudiante cursa de manera regular. En caso de detectarse alguna necesidad de aprendizaje durante la gestión escolar, puede actualizarse desde el botón <em>Actualizar</em>.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. SALUD -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                <span>Salud y Seguro Médico</span>
            </div>
            <div class="card-body">
                <?php if ($student['salud']): $s = $student['salud']; ?>
                    <dl class="row mb-0">
                        <dt class="col-sm-6">Seguro de Salud</dt>
                        <dd class="col-sm-6">
                            <?php if (!empty($s['tiene_seguro'])): ?>
                                <span class="badge bg-success-subtle text-success">✓ Cuenta con seguro</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary">Sin seguro médico</span>
                            <?php endif; ?>
                        </dd>
                        <dt class="col-sm-6">Acceso a Posta Sanitaria</dt>
                        <dd class="col-sm-6"><?= !empty($s['acceso_posta']) ? '<span class="text-success fw-bold">✓ Sí</span>' : '<span class="text-muted">No</span>' ?></dd>
                        <dt class="col-sm-6">Acceso a Centro de Salud</dt>
                        <dd class="col-sm-6"><?= !empty($s['acceso_centro_salud']) ? '<span class="text-success fw-bold">✓ Sí</span>' : '<span class="text-muted">No</span>' ?></dd>
                        <dt class="col-sm-6">Acceso a Hospital</dt>
                        <dd class="col-sm-6"><?= !empty($s['acceso_hospital']) ? '<span class="text-success fw-bold">✓ Sí</span>' : '<span class="text-muted">No</span>' ?></dd>
                        <dt class="col-sm-6">Observación Médica</dt>
                        <dd class="col-sm-6"><?= !empty($s['observacion']) ? e($s['observacion']) : '<span class="text-muted fst-italic">Ninguna observación registrada</span>' ?></dd>
                    </dl>
                <?php else: ?>
                    <p class="text-muted mb-0 fst-italic">No se dispone de ficha médica o registro de salud para este estudiante.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 5. DIRECCION -->
    <?php if ($student['direccion']): $d = $student['direccion']; ?>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-secondary text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span>Dirección y Ubicación</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Departamento</dt><dd class="col-sm-8"><?= e($d['departamento'] ?? '') ?></dd>
                    <dt class="col-sm-4">Provincia</dt><dd class="col-sm-8"><?= e($d['provincia'] ?? '') ?></dd>
                    <dt class="col-sm-4">Municipio</dt><dd class="col-sm-8"><?= e($d['municipio'] ?? '') ?></dd>
                    <dt class="col-sm-4">Localidad</dt><dd class="col-sm-8"><?= e($d['localidad'] ?? '') ?></dd>
                    <dt class="col-sm-4">Zona / Barrio</dt><dd class="col-sm-8"><?= e($d['zona'] ?? '') ?></dd>
                    <dt class="col-sm-4">Celular de Contacto</dt><dd class="col-sm-8"><?= e($d['celular'] ?? '') ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 6. IDIOMA Y CULTURA -->
    <?php if ($student['idioma']): $i = $student['idioma']; ?>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                <span>Idioma y Cultura</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Idioma Materno</dt><dd class="col-sm-8"><?= e($i['idioma'] ?? 'Castellano') ?></dd>
                    <dt class="col-sm-4">Pertenencia Cultural</dt><dd class="col-sm-8"><?= e($i['cultura'] ?? 'Ninguna') ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 7. TRANSPORTE -->
    <?php if ($student['transporte']): $t = $student['transporte']; ?>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                <span>Transporte al Colegio</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Medio de Transporte</dt><dd class="col-sm-7"><?= e($t['medio'] ?? '') ?></dd>
                    <dt class="col-sm-5">Tiempo Estimado</dt><dd class="col-sm-7"><?= e($t['tiempo_llegada'] ?? '') ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 8. SERVICIOS BASICOS -->
    <?php if ($student['servicios']): $sv = $student['servicios']; ?>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>Servicios Básicos en Vivienda</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-6">Agua por cañería</dt><dd class="col-sm-6"><?= $sv['agua_caneria'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-6">Baño</dt><dd class="col-sm-6"><?= $sv['bano'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-6">Alcantarillado</dt><dd class="col-sm-6"><?= $sv['alcantarillado'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-6">Internet en domicilio</dt><dd class="col-sm-6"><?= $sv['internet'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-6">Energía eléctrica</dt><dd class="col-sm-6"><?= $sv['energia'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-6">Recojo de basura</dt><dd class="col-sm-6"><?= $sv['recojo_basura'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-6">Tipo de vivienda</dt><dd class="col-sm-6"><?= e($sv['tipo_vivienda'] ?? 'No especificado') ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 9. ACTIVIDAD LABORAL (SI TRABAJA) -->
    <?php if ($student['actividad_laboral'] && $student['actividad_laboral']['trabajo']): $lb = $student['actividad_laboral']; ?>
    <div class="col-lg-6">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark d-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                <span>Actividad Laboral del Estudiante</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Actividad</dt><dd class="col-sm-8"><?= e($lb['actividad'] ?? '') ?></dd>
                    <dt class="col-sm-4">Frecuencia</dt><dd class="col-sm-8"><?= e($lb['frecuencia'] ?? '') ?></dd>
                    <dt class="col-sm-4">Turno mañana</dt><dd class="col-sm-8"><?= $lb['turno_manana'] ? 'Sí' : 'No' ?></dd>
                    <dt class="col-sm-4">Turno tarde</dt><dd class="col-sm-8"><?= $lb['turno_tarde'] ? 'Sí' : 'No' ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <?php endif; ?>
                </div><!-- /.row -->
            </div><!-- /#tab-personal -->

            <!-- PESTAÑA 2: HISTORIAL ACADÉMICO -->
            <div class="tab-pane fade <?= $activeTab === 'historial' ? 'show active' : '' ?>" id="tab-historial" role="tabpanel">
                <?php if (empty($academicHistory)): ?>
                    <div class="text-center py-5 text-muted">
                        <div class="mb-2 fs-2">📚</div>
                        <h5 class="fw-semibold mb-1">Sin matrículas ni historial académico registrado</h5>
                        <p class="small mb-0">Este estudiante aún no registra inscripciones ni calificaciones en el sistema.</p>
                    </div>
                <?php else: ?>
                    <?php
                    $latestRes = $latestHistory['resumen'];
                    $latestMat = $latestHistory['matricula'];
                    ?>
                    <!-- Resumen KPI -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
                                <div class="rounded-3 p-3 bg-primary-subtle text-primary flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-muted small fw-medium">Gestiones Cursadas</div>
                                    <div class="fs-4 fw-bold lh-sm my-1"><?= count($academicHistory) ?></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Inscripciones registradas</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
                                <div class="rounded-3 p-3 bg-info-subtle text-info flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-muted small fw-medium">Último Curso (<?= e($latestMat['anio']) ?>)</div>
                                    <div class="fs-6 fw-bold lh-sm my-1 text-truncate" title="<?= e($latestMat['nivel'] . ' ' . $latestMat['grado'] . '° ' . $latestMat['paralelo']) ?>">
                                        <?= e($latestMat['nivel'] . ' ' . $latestMat['grado'] . '° ' . $latestMat['paralelo']) ?>
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 0.75rem;"><?= e($latestMat['gestion_nombre']) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <?php
                            $promOk = !$latestHistory['es_inicial'] && $latestRes['promedio_general'] !== null;
                            $promColor = $promOk && (float) $latestRes['promedio_general'] < 51 ? 'danger' : 'success';
                            ?>
                            <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
                                <div class="rounded-3 p-3 bg-<?= $promColor ?>-subtle text-<?= $promColor ?> flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-muted small fw-medium">Promedio General</div>
                                    <div class="fs-4 fw-bold lh-sm my-1">
                                        <?php if ($latestHistory['es_inicial']): ?>
                                            <span class="fs-6">Cualitativo</span>
                                        <?php else: ?>
                                            <?= $promOk ? e(number_format((float) $latestRes['promedio_general'], 2)) : '—' ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <?= $latestHistory['es_inicial'] ? 'Nivel Inicial' : 'Escala 0–100 · Mín. 51' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="card-standard border p-3 d-flex align-items-center gap-3 h-100">
                                <div class="rounded-3 p-3 bg-warning-subtle text-warning flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-muted small fw-medium">Estado Académico</div>
                                    <div class="my-1">
                                        <?php
                                        $estBadge = match ($latestRes['estado_academico']) {
                                            'APROBADO', 'Con valoraciones' => 'badge-subtle-success',
                                            'REPROBADO' => 'badge-subtle-danger',
                                            default => 'badge-subtle-secondary',
                                        };
                                        ?>
                                        <span class="badge <?= $estBadge ?> fw-semibold px-2 py-1"><?= e($latestRes['estado_academico']) ?></span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <?php if (!$latestHistory['es_inicial'] && $latestRes['evaluadas'] > 0): ?>
                                            <?= (int) $latestRes['aprobadas'] ?> de <?= (int) $latestRes['evaluadas'] ?> materias aprobadas
                                        <?php else: ?>
                                            Última gestión cursada
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Encabezado de sección -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="fw-bold mb-0">Registro por Gestión Académica</h5>
                            <span class="badge badge-subtle-secondary rounded-pill"><?= count($academicHistory) ?></span>
                        </div>
                        <span class="badge bg-body-tertiary text-muted border fw-normal px-3 py-2">
                            <?= $latestHistory['es_inicial']
                                ? 'Evaluación cualitativa trimestral por campos de saberes'
                                : 'Escala cuantitativa 0–100 · Nota mínima de aprobación: 51' ?>
                        </span>
                    </div>

                    <!-- Detalle por cada Gestión / Matrícula -->
                    <div class="d-flex flex-column gap-4">
                        <?php foreach ($academicHistory as $idx => $item): ?>
                            <?php
                            $mat = $item['matricula'];
                            $res = $item['resumen'];
                            $esInicial = $item['es_inicial'];
                            $estadoMatBadge = match ($mat['matricula_estado']) {
                                'activo', 'promovido' => 'badge-subtle-success',
                                'reprobado', 'retirado' => 'badge-subtle-danger',
                                default => 'badge-subtle-secondary',
                            };
                            ?>
                            <div class="card-standard border overflow-hidden">
                                <div class="card-header bg-body-tertiary border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 px-4">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge badge-subtle-primary px-3 py-2 fw-semibold"><?= e($mat['gestion_nombre']) ?> (<?= e($mat['anio']) ?>)</span>
                                        <strong class="fs-6"><?= e($mat['nivel'] . ' ' . $mat['grado'] . '° ' . $mat['paralelo']) ?></strong>
                                        <span class="badge <?= $estadoMatBadge ?> rounded-pill">Matrícula: <?= e(ucfirst((string) $mat['matricula_estado'])) ?></span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 no-print">
                                        <?php if (!$esInicial && $res['promedio_general'] !== null): ?>
                                            <span class="badge <?= $res['estado_academico'] === 'APROBADO' ? 'badge-subtle-success' : 'badge-subtle-danger' ?> px-3 py-2 fw-semibold">
                                                Promedio: <?= e(number_format((float) $res['promedio_general'], 2)) ?> · <?= e($res['estado_academico']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <a href="<?= e(base_url('/estudiantes/historial-pdf?id=' . $student['id_estudiante'] . '&gestion=' . $mat['id_gestion'])) ?>"
                                           target="_blank"
                                           class="btn btn-primary-gradient btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
                                           title="Abrir boletín de calificaciones de esta gestión">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                            <span>Boletín</span>
                                        </a>
                                    </div>
                                </div>

                                <?php if (empty($item['rows'])): ?>
                                    <div class="card-body text-center py-4 text-muted">
                                        No hay materias asignadas a este curso.
                                    </div>
                                <?php elseif ($esInicial): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width:45px" class="text-center">#</th>
                                                    <th style="min-width:200px">Campo / Asignatura</th>
                                                    <th>Primer Trimestre</th>
                                                    <th>Segundo Trimestre</th>
                                                    <th>Tercer Trimestre</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $n = 1; foreach ($item['rows'] as $row): ?>
                                                    <?php if ($row['tipo'] === 'grupo'): ?>
                                                        <tr class="table-active fw-bold">
                                                            <td colspan="5"><?= e($row['nombre']) ?></td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td class="text-center text-muted"><?= $n++ ?></td>
                                                            <td class="<?= $row['hija'] ? 'ps-4' : 'fw-medium' ?>">
                                                                <?= e($row['nombre']) ?>
                                                            </td>
                                                            <?php for ($t = 1; $t <= 3; $t++): ?>
                                                                <?php $com = trim((string) ($row['comentarios'][$t] ?? '')); ?>
                                                                <td class="small">
                                                                    <?= $com !== '' ? e($com) : '<span class="text-muted">—</span>' ?>
                                                                </td>
                                                            <?php endfor; ?>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width:45px" class="text-center">#</th>
                                                    <th>Asignatura</th>
                                                    <th class="text-center" style="width:90px">T1</th>
                                                    <th class="text-center" style="width:90px">T2</th>
                                                    <th class="text-center" style="width:90px">T3</th>
                                                    <th class="text-center" style="width:105px">Promedio</th>
                                                    <th class="text-center" style="width:120px">Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $n = 1; foreach ($item['rows'] as $row): ?>
                                                    <?php if ($row['tipo'] === 'grupo'): ?>
                                                        <tr class="table-active fw-bold">
                                                            <td colspan="7"><?= e($row['nombre']) ?></td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php $avg = $row['promedio']; ?>
                                                        <tr>
                                                            <td class="text-center text-muted"><?= $n++ ?></td>
                                                            <td class="<?= $row['hija'] ? 'ps-4' : 'fw-medium' ?>">
                                                                <?= e($row['nombre']) ?>
                                                                <?php if (!empty($row['abreviatura'])): ?>
                                                                    <span class="badge badge-subtle-secondary ms-1 font-monospace" style="font-size:0.7rem;"><?= e($row['abreviatura']) ?></span>
                                                                <?php endif; ?>
                                                                <?php if ($row['es_extra']): ?>
                                                                    <span class="badge badge-subtle-info ms-1" style="font-size:0.7rem;">Extra</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <?php for ($t = 1; $t <= 3; $t++): ?>
                                                                <?php $nota = $row['notas'][$t]; ?>
                                                                <td class="text-center <?= $nota !== null && $nota < 51 ? 'text-danger fw-semibold' : '' ?>">
                                                                    <?= $nota !== null ? e(number_format((float) $nota, 0)) : '<span class="text-muted">—</span>' ?>
                                                                </td>
                                                            <?php endfor; ?>
                                                            <td class="text-center fw-bold <?= $avg !== null && $avg < 51 ? 'text-danger' : ($avg !== null ? 'text-success' : 'text-muted') ?>">
                                                                <?= $avg !== null ? e(number_format((float) $avg, 1)) : '—' ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php if ($avg === null): ?>
                                                                    <span class="badge badge-subtle-secondary rounded-pill">Sin nota</span>
                                                                <?php elseif ($avg >= 51): ?>
                                                                    <span class="badge badge-subtle-success rounded-pill">Aprobado</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-subtle-danger rounded-pill">Reprobado</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot class="border-top-2 fw-bold">
                                                <tr>
                                                    <td colspan="5" class="text-end">PROMEDIO GENERAL (<?= (int) $res['evaluadas'] ?> materias evaluadas)</td>
                                                    <td class="text-center fs-6 <?= $res['promedio_general'] !== null && $res['promedio_general'] < 51 ? 'text-danger' : 'text-primary' ?>">
                                                        <?= $res['promedio_general'] !== null ? e(number_format((float) $res['promedio_general'], 2)) : '—' ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ($res['promedio_general'] !== null): ?>
                                                            <span class="badge <?= $res['promedio_general'] >= 51 ? 'badge-subtle-success' : 'badge-subtle-danger' ?>">
                                                                <?= e($res['estado_academico']) ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge badge-subtle-secondary">Pendiente</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div><!-- /#tab-historial -->
        </div><!-- /.tab-content -->
    </div><!-- /.card-body -->
</div><!-- /.card -->

<!-- MODAL ACTUALIZAR DISCAPACIDAD -->
<div class="modal fade" id="modalDiscapacidad" tabindex="-1" aria-labelledby="modalDiscapacidadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" action="<?= e(base_url('/estudiantes/update-dificultades')) ?>" class="modal-content shadow">
            <?= csrf_field() ?>
            <input type="hidden" name="id_estudiante" value="<?= e($student['id_estudiante']) ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2" id="modalDiscapacidadLabel">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    Actualizar Discapacidad y Dificultades de Aprendizaje
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border py-2 px-3 small mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Estudiante:</strong> <?= e(trim($student['apellido_paterno'] . ' ' . $student['apellido_materno'] . ' ' . $student['nombres'])) ?>
                    </div>
                    <div>
                        <span class="badge bg-secondary-subtle text-secondary font-monospace">RUDE: <?= e($student['rude']) ?></span>
                    </div>
                </div>

                <div class="card p-3 mb-4 bg-light border">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" name="dif_tiene_dificultad" id="modal_dif_switch" value="1" <?= $hasDisability ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-dark" for="modal_dif_switch">
                            ¿El estudiante presenta alguna discapacidad o dificultad de aprendizaje?
                        </label>
                    </div>
                    <small class="text-muted ms-4 d-block mt-1">Al seleccionar cualquier grado (Leve, Grave, Muy Grave o Múltiple) en las áreas de abajo, este interruptor se activará automáticamente.</small>
                </div>

                <h6 class="fw-bold mb-3 text-secondary d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                    Evaluación por Áreas de Discapacidad / Dificultad
                </h6>
                <div class="row g-3">
                    <?php 
                    $levels = [
                        'ninguna' => 'Ninguna',
                        'leve' => 'Leve',
                        'grave' => 'Grave',
                        'muy_grave' => 'Muy Grave',
                        'multiple' => 'Múltiple'
                    ];
                    $fieldNames = [
                        'dif_auditiva' => ['key' => 'auditiva', 'label' => 'Auditiva', 'desc' => 'Audición / Hipoacusia'],
                        'dif_visual' => ['key' => 'visual', 'label' => 'Visual', 'desc' => 'Visión / Baja visión'],
                        'dif_intelectual' => ['key' => 'intelectual', 'label' => 'Intelectual', 'desc' => 'Cognitiva / Retención'],
                        'dif_fisico_motora' => ['key' => 'fisico_motora', 'label' => 'Físico - Motora', 'desc' => 'Movilidad / Desplazamiento'],
                        'dif_psiquica_mental' => ['key' => 'psiquica_mental', 'label' => 'Psíquica / Mental', 'desc' => 'Psicosocial / Emocional'],
                        'dif_autista' => ['key' => 'autista', 'label' => 'Autista (TEA)', 'desc' => 'Espectro autista'],
                    ];
                    ?>
                    <?php foreach ($fieldNames as $inputName => $meta): 
                        $curVal = $df[$meta['key']] ?? 'ninguna';
                    ?>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small mb-1">
                                <?= e($meta['label']) ?> <small class="text-muted fw-normal">(<?= e($meta['desc']) ?>)</small>
                            </label>
                            <select name="<?= e($inputName) ?>" class="form-select form-select-sm modal-dif-select" onchange="checkModalAutoSwitch()">
                                <?php foreach ($levels as $lVal => $lLabel): ?>
                                    <option value="<?= e($lVal) ?>" <?= ($curVal === $lVal) ? 'selected' : '' ?>><?= e($lLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function checkModalAutoSwitch() {
    const sw = document.getElementById('modal_dif_switch');
    if (!sw) return;
    const selects = document.querySelectorAll('.modal-dif-select');
    let hasAny = false;
    selects.forEach(s => {
        if (s.value && s.value !== 'ninguna') {
            hasAny = true;
        }
    });
    if (hasAny) {
        sw.checked = true;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var btnEditar = document.getElementById('btnEditarEstudiante');
    var tabPersonalBtn = document.getElementById('tab-personal-btn');
    var tabHistorialBtn = document.getElementById('tab-historial-btn');

    if (btnEditar && tabPersonalBtn) {
        tabPersonalBtn.addEventListener('shown.bs.tab', function () {
            btnEditar.classList.remove('d-none');
        });
    }
    if (btnEditar && tabHistorialBtn) {
        tabHistorialBtn.addEventListener('shown.bs.tab', function () {
            btnEditar.classList.add('d-none');
        });
    }
});
</script>
