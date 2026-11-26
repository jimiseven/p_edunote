<div class="page-header no-print">
    <div>
        <h1 class="main-title mb-1">Boletín: <?= e($course['nivel'] . ' ' . $course['grado'] . '° ' . $course['paralelo']) ?></h1>
        <p class="page-subtitle">Sábana centralizadora de calificaciones y rendimiento académico.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= e(base_url('/ver-curso?curso=' . $course['id_curso'])) ?>" class="btn btn-view-centralizador btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Ver Centralizador</span>
        </a>
        <a href="<?= e(base_url('/dashboard/' . strtolower($course['nivel']))) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Volver a <?= e($course['nivel']) ?></span>
        </a>
        <a href="<?= e(base_url('/boletin/pdf?id_curso=' . $course['id_curso'] . '&vista=' . $vista . '&trimestre=' . $trimestre)) ?>" class="btn btn-outline-danger btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1 shadow-sm" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            <span>PDF</span>
        </a>
        <a href="<?= e(base_url('/boletin/boletines-pdf?id_curso=' . $course['id_curso'])) ?>" class="btn btn-primary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1 shadow-sm" target="_blank" title="Generar boletín de notas por estudiante">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="9" y1="15" x2="15" y2="15"></line><line x1="9" y1="11" x2="13" y2="11"></line></svg>
            <span>Boletín</span>
        </a>
    </div>
</div>

<div class="d-flex flex-wrap align-items-center gap-3 mb-3 no-print">
    <form method="GET" action="">
        <input type="hidden" name="id_curso" value="<?= e($course['id_curso']) ?>">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-body-tertiary">Modalidad</span>
            <select name="vista" class="form-select" onchange="this.form.submit()">
                <option value="trimestral" <?= $vista === 'trimestral' ? 'selected' : '' ?>>Trimestral</option>
                <option value="anual" <?= $vista === 'anual' ? 'selected' : '' ?>>Anual</option>
            </select>
        </div>
    </form>
    <?php if ($vista === 'trimestral'): ?>
        <form method="GET" action="">
            <input type="hidden" name="id_curso" value="<?= e($course['id_curso']) ?>">
            <input type="hidden" name="vista" value="trimestral">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-body-tertiary">Trimestre</span>
                <select name="trimestre" class="form-select" onchange="this.form.submit()">
                    <option value="1" <?= $trimestre === 1 ? 'selected' : '' ?>>Primer Trimestre (T1)</option>
                    <option value="2" <?= $trimestre === 2 ? 'selected' : '' ?>>Segundo Trimestre (T2)</option>
                    <option value="3" <?= $trimestre === 3 ? 'selected' : '' ?>>Tercer Trimestre (T3)</option>
                </select>
            </div>
        </form>
    <?php endif; ?>
    <div class="d-flex align-items-center">
        <span class="badge badge-subtle-primary fs-6 px-3 py-1">
            <?= $vista === 'trimestral' ? 'Período Evaluativo T' . $trimestre : 'Cuadro Consolidado Anual' ?>
        </span>
    </div>
</div>

<?php if (empty($subjects['todas'])): ?>
    <div class="alert alert-warning">No hay materias asignadas a este curso.</div>
    <?php return; ?>
<?php elseif (empty($students)): ?>
    <div class="alert alert-warning">No hay estudiantes matriculados en este curso.</div>
    <?php return; ?>
<?php endif; ?>

<style>
    .boletin-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    .boletin-table th, .boletin-table td { border: 1px solid var(--bs-border-color, #dee2e6); padding: 5px 4px; text-align: center; vertical-align: middle; }
    .boletin-table thead th { position: sticky; top: 0; z-index: 10; }
    .boletin-table .num-cell, .boletin-table .name-cell { position: sticky; background: var(--table-cell-bg, #fff); z-index: 5; }
    .boletin-table .num-cell { left: 0; z-index: 6; min-width: 32px; }
    .boletin-table .name-cell { left: 32px; z-index: 6; min-width: 220px; text-align: left; font-weight: 500; }
    .boletin-table thead .num-cell, .boletin-table thead .name-cell { z-index: 15; background: var(--table-header-bg, #e9ecef) !important; color: var(--main-text); }
    .header-principal { background: #2563eb; color: #fff; font-weight: bold; }
    .header-grupo { background: var(--table-subheader-bg, #d9e1f2); font-weight: bold; color: var(--main-title, #1e3a8a); }
    .header-sub { background: var(--table-header-bg, #e7edf7); font-weight: 600; font-size: 0.75rem; color: var(--main-text); }
    .promedio-cell { background: rgba(220, 38, 38, 0.12); color: #dc2626; font-weight: bold; }
    .tr-striped td { background-color: var(--table-hover, rgba(0,0,0,0.02)); }
    .tr-striped .num-cell, .tr-striped .name-cell { background-color: var(--table-hover, #f8f9fa); }
    @media print { .no-print { display: none !important; } }
</style>

<div class="table-responsive" style="max-height: calc(100vh - 150px); overflow: auto;">
    <table class="boletin-table">
        <thead>
            <tr>
                <th rowspan="2" class="num-cell">#</th>
                <th rowspan="2" class="name-cell">Estudiante</th>
                <?php if (!empty($subjects['individuales'])): ?>
                    <th colspan="<?= count($subjects['individuales']) ?>" class="header-principal"></th>
                <?php endif; ?>
                <?php foreach ($subjects['grupos'] as $g): ?>
                    <th colspan="<?= count($g['hijas']) ?>" class="header-grupo"><?= e($g['nombre']) ?></th>
                <?php endforeach; ?>
                <th rowspan="2" class="promedio-cell">PROM. GRAL</th>
            </tr>
            <tr>
                <?php foreach ($subjects['individuales'] as $m): ?>
                    <th class="header-sub"><?= e($m['abreviatura'] ?? strtoupper(substr($m['nombre'], 0, 5))) ?></th>
                <?php endforeach; ?>
                <?php foreach ($subjects['grupos'] as $g): ?>
                    <?php foreach ($g['hijas'] as $h): ?>
                        <th class="header-sub"><?= e($h['abreviatura'] ?? strtoupper(substr($h['nombre'], 0, 5))) ?></th>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php $contador = 1; ?>
            <?php foreach ($students as $est): ?>
                <?php $idEst = (int) $est['id_estudiante']; ?>
                <tr class="<?= $contador % 2 === 0 ? 'tr-striped' : '' ?>">
                    <td class="num-cell"><?= $contador++ ?></td>
                    <td class="name-cell"><?= e(strtoupper(trim($est['apellido_paterno'] . ' ' . $est['apellido_materno'] . ', ' . $est['nombres']))) ?></td>
                    <?php foreach ($subjects['individuales'] as $m): ?>
                        <td>
                            <?php if ($vista === 'trimestral'): ?>
                                <?= e($grades[$idEst][$m['id_materia']][$trimestre] ?? '-') ?>
                            <?php else: ?>
                                <?php
                                $s = 0; $c = 0;
                                for ($t = 1; $t <= 3; $t++) {
                                    if (isset($grades[$idEst][$m['id_materia']][$t])) { $s += $grades[$idEst][$m['id_materia']][$t]; $c++; }
                                }
                                echo $c > 0 ? number_format($s / $c, 1) : '-';
                                ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <?php foreach ($subjects['grupos'] as $g): ?>
                        <?php foreach ($g['hijas'] as $h): ?>
                            <td>
                                <?php if ($vista === 'trimestral'): ?>
                                    <?= e($grades[$idEst][$h['id_materia']][$trimestre] ?? '-') ?>
                                <?php else: ?>
                                    <?php
                                    $s = 0; $c = 0;
                                    for ($t = 1; $t <= 3; $t++) {
                                        if (isset($grades[$idEst][$h['id_materia']][$t])) { $s += $grades[$idEst][$h['id_materia']][$t]; $c++; }
                                    }
                                    echo $c > 0 ? number_format($s / $c, 1) : '-';
                                    ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <td class="promedio-cell">
                        <?= e($vista === 'trimestral' ? ($promediosTrim[$idEst] ?? '-') : ($promedios[$idEst] ?? '-')) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
