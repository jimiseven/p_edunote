<?php
$backUrl = match($course['nivel'] ?? '') {
    'Inicial' => base_url('/dashboard/inicial'),
    'Primaria' => base_url('/dashboard/primaria'),
    'Secundaria' => base_url('/dashboard/secundaria'),
    default => base_url('/dashboard')
};
?>
<div class="page-header flex-wrap gap-2">
    <div>
        <h1 class="main-title mb-1">Centralizador: <?= e($course['nivel'] . ' ' . $course['grado'] . '° ' . $course['paralelo']) ?></h1>
        <p class="page-subtitle">Gestión Académica <?= e($gestion['nombre'] . ' - ' . $gestion['anio']) ?></p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <?php if ($prevCurso): ?>
            <a href="<?= e(base_url('/ver-curso?curso=' . $prevCurso['id_curso'])) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1" title="Curso anterior">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span><?= e($prevCurso['grado'] . '° ' . $prevCurso['paralelo']) ?></span>
            </a>
        <?php endif; ?>

        <?php if ($nextCurso): ?>
            <a href="<?= e(base_url('/ver-curso?curso=' . $nextCurso['id_curso'])) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1" title="Curso siguiente">
                <span><?= e($nextCurso['grado'] . '° ' . $nextCurso['paralelo']) ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        <?php endif; ?>

        <?php if (!$esInicial): ?>
            <a href="<?= e(base_url('/boletin?id_curso=' . $course['id_curso'])) ?>" class="btn btn-view-boletin btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <span>Boletín</span>
            </a>
        <?php endif; ?>

        <a href="<?= e(base_url('/ver-curso/excel?curso=' . $course['id_curso'])) ?>" class="btn btn-outline-success btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>Excel</span>
        </a>

        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-inline-flex align-items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Volver a <?= e($course['nivel']) ?></span>
        </a>
    </div>
</div>

<?php if (empty($students)): ?>
    <div class="alert alert-warning">No hay estudiantes matriculados en este curso.</div>
    <?php return; ?>
<?php endif; ?>

<?php if (!$esInicial): ?>
    <?php
    $evaluation ??= \App\Models\CourseView::evaluateCourseGrades($subjects, $students, $grades, $trimestres);
    $totalSubjects = $evaluation['total_subjects'];
    $aprobados = $evaluation['aprobados'];
    $reprobados = $evaluation['reprobados'];
    $sinNotas = $evaluation['sin_notas'];
    ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 small">
    <div class="d-flex flex-wrap align-items-center gap-3">
        <span class="fw-semibold" style="color:var(--bs-emphasis-color);">📚 <?= $totalSubjects ?> Materias</span>
        <span class="fw-semibold" style="color:var(--bs-emphasis-color);">👥 <?= count($students) ?> Alumnos</span>
        <span class="fw-semibold" style="color:var(--bs-success-text);">✅ <?= $aprobados ?> Aprobados</span>
        <span class="fw-semibold" style="color:var(--bs-danger-text);">❌ <?= $reprobados ?> Reprobados</span>
        <?php if ($sinNotas > 0): ?>
            <span class="fw-semibold text-muted">⏳ <?= $sinNotas ?> Sin notas</span>
        <?php endif; ?>
        <span class="fw-semibold" style="color:var(--bs-primary-text);">📊 <?= $evaluation['porcentaje_aprobacion'] ?>% Aprobación</span>
        <?php if ($evaluation['promedio_curso'] !== null): ?>
            <span class="fw-semibold text-secondary">📈 Prom. Curso: <?= number_format((float) $evaluation['promedio_curso'], 2) ?></span>
        <?php endif; ?>
    </div>
    <span class="badge badge-subtle-secondary fw-normal px-2 py-1">
        Criterio: Reprobado con ≥ 1 materia &lt; 51 (≤ 50) · P. Gral informativo
    </span>
</div>
<?php endif; ?>

<div class="card shadow-sm border-0 rounded-3" style="background:var(--bs-body-bg);">
    <div class="table-responsive" style="max-height:calc(100vh - 260px);overflow:auto;" id="ct">
        <table class="table table-sm align-middle mb-0" style="font-size:0.82rem;min-width:600px;">
            <thead>
                <tr>
                    <th style="width:36px;min-width:36px;max-width:36px;background:var(--table-header-bg);color:var(--main-text);" class="text-center">#</th>
                    <th style="min-width:180px;background:var(--table-header-bg);color:var(--main-text);">Estudiante</th>
                    <?php foreach ($subjects as $sub): ?>
                        <th colspan="<?= $esInicial ? count($trimestres) : 4 ?>" class="text-center" style="background:var(--table-header-bg);color:var(--main-text);min-width:<?= $esInicial ? count($trimestres)*45 : 180 ?>px;"><?= e($sub['nombre']) ?></th>
                    <?php endforeach; ?>
                    <?php if (!$esInicial): ?>
                        <th class="text-center" style="background:var(--table-header-bg);color:var(--main-text);min-width:65px;">P. Gral</th>
                        <th class="text-center" style="background:var(--table-header-bg);color:var(--main-text);min-width:125px;">Estado</th>
                    <?php endif; ?>
                </tr>
                <tr>
                    <th style="width:36px;min-width:36px;max-width:36px;"></th>
                    <th style="min-width:180px;"></th>
                    <?php if ($esInicial): ?>
                        <?php foreach ($subjects as $sub): ?>
                            <?php foreach ($trimestres as $t): ?>
                                <th class="text-center text-secondary fw-normal" style="font-size:0.73rem;background:var(--table-subheader-bg);">T<?= e($t['numero']) ?></th>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($subjects as $sub): ?>
                            <th class="text-center text-secondary fw-normal" style="font-size:0.73rem;background:var(--table-subheader-bg);">T1</th>
                            <th class="text-center text-secondary fw-normal" style="font-size:0.73rem;background:var(--table-subheader-bg);">T2</th>
                            <th class="text-center text-secondary fw-normal" style="font-size:0.73rem;background:var(--table-subheader-bg);">T3</th>
                            <th class="text-center fw-semibold text-secondary" style="font-size:0.73rem;background:var(--bs-warning-bg-subtle);">Prom</th>
                        <?php endforeach; ?>
                        <th style="background:var(--table-subheader-bg);"></th>
                        <th style="background:var(--table-subheader-bg);"></th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($students as $st): $idMat = (int) $st['id_matricula']; ?>
                <tr>
                    <td class="text-center text-secondary fw-semibold" style="width:36px;min-width:36px;max-width:36px;"><?= $i++ ?></td>
                    <td style="min-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= e(strtoupper(trim($st['apellido_paterno'] . ' ' . $st['apellido_materno'] . ', ' . $st['nombres']))) ?>
                    </td>
                    <?php if ($esInicial): ?>
                        <?php foreach ($subjects as $sub): ?>
                            <?php foreach ($trimestres as $t): ?>
                                <?php $v = $grades[$idMat][$sub['id_materia']][$t['id_trimestre']] ?? ''; ?>
                                <td class="text-center">
                                    <?php if (is_numeric($v)): ?>
                                        <span class="badge rounded-pill <?= $v >= 51 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> px-2 fw-medium"><?= (int)$v == $v ? (int)$v : $v ?></span>
                                    <?php else: ?>
                                        <span class="text-muted"><?= e($v) ?: '--' ?></span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php
                        $stEval = $evaluation['students'][$idMat] ?? null;
                        foreach ($subjects as $sub):
                            $subEval = $stEval['subjects'][(int) $sub['id_materia']] ?? null;
                            $nn = $subEval['trimestres'] ?? [1 => '', 2 => '', 3 => ''];
                            $prom = $subEval['promedio'] ?? null;
                        ?>
                            <td class="text-center"><?= is_numeric($nn[1]) ? '<span class="badge rounded-pill '.($nn[1]>=51?'bg-success-subtle text-success':'bg-danger-subtle text-danger').' px-2 fw-medium">'.((int)$nn[1]==$nn[1]?(int)$nn[1]:$nn[1]).'</span>' : '<span class="text-muted">--</span>' ?></td>
                            <td class="text-center"><?= is_numeric($nn[2]) ? '<span class="badge rounded-pill '.($nn[2]>=51?'bg-success-subtle text-success':'bg-danger-subtle text-danger').' px-2 fw-medium">'.((int)$nn[2]==$nn[2]?(int)$nn[2]:$nn[2]).'</span>' : '<span class="text-muted">--</span>' ?></td>
                            <td class="text-center"><?= is_numeric($nn[3]) ? '<span class="badge rounded-pill '.($nn[3]>=51?'bg-success-subtle text-success':'bg-danger-subtle text-danger').' px-2 fw-medium">'.((int)$nn[3]==$nn[3]?(int)$nn[3]:$nn[3]).'</span>' : '<span class="text-muted">--</span>' ?></td>
                            <td class="text-center fw-semibold" style="background:var(--bs-warning-bg-subtle);">
                                <?php if ($prom !== null): ?>
                                    <span class="badge rounded-pill <?= $prom >= 51 ? 'bg-success text-white' : 'bg-danger text-white' ?> px-2 fw-bold"><?= number_format((float) $prom, 2) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">--</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <?php
                        $promGral = $stEval['promedio_general'] ?? null;
                        $estado = $stEval['estado'] ?? 'SIN_NOTAS';
                        $reprobadasList = $stEval['materias_reprobadas'] ?? [];
                        ?>
                        <td class="text-center fw-bold">
                            <?php if ($promGral !== null): ?>
                                <span class="badge rounded-pill px-2 py-1 fw-bold <?= $promGral >= 51 ? 'badge-subtle-primary' : 'badge-subtle-danger' ?>"><?= number_format((float) $promGral, 2) ?></span>
                            <?php else: ?>
                                <span class="text-muted">--</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($estado === 'APROBADO'): ?>
                                <span class="badge rounded-pill bg-success text-white px-2 py-1 fw-semibold">Aprobado</span>
                            <?php elseif ($estado === 'REPROBADO'): ?>
                                <?php
                                $failedNames = array_map(
                                    static fn(array $m): string => ($m['abreviatura'] !== '' ? $m['abreviatura'] : $m['nombre']) . ' (' . number_format($m['promedio'], 2) . ')',
                                    $reprobadasList
                                );
                                $tooltip = 'Reprobadas: ' . implode(', ', $failedNames);
                                ?>
                                <span class="badge rounded-pill bg-danger text-white px-2 py-1 fw-semibold"
                                      data-bs-toggle="tooltip"
                                      title="<?= e($tooltip) ?>">
                                    Reprobado (<?= count($reprobadasList) ?> mat.)
                                </span>
                            <?php else: ?>
                                <span class="badge rounded-pill badge-subtle-secondary px-2 py-1">Sin notas</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
#ct td, #ct th { border:1px solid var(--bs-border-color); white-space:nowrap; }

/* Columna # fija */
#ct td:first-child, #ct th:first-child {
    position: sticky;
    left: 0;
    width: 36px;
    min-width: 36px;
    max-width: 36px;
    z-index: 50;
}

/* Columna Estudiante fija — bloquea el texto que pasa detrás */
#ct td:nth-child(2), #ct th:nth-child(2) {
    position: sticky;
    left: 36px;
    min-width: 180px;
    z-index: 60;
    border-right: 4px solid var(--bs-border-color);
    box-shadow: 6px 0 10px rgba(0,0,0,0.15);
}

/* Header rows fijos verticalmente */
#ct thead tr:nth-child(1) {
    position: sticky;
    top: 0;
    z-index: 70;
}
#ct thead tr:nth-child(1) th { background: var(--table-header-bg); }
#ct thead tr:nth-child(2) {
    position: sticky;
    top: 35px;
    z-index: 65;
}
#ct thead tr:nth-child(2) th { background: var(--table-subheader-bg); }

/* Las celdas sticky del header deben tapar las demás celdas */
#ct thead tr:nth-child(1) th:first-child, #ct thead tr:nth-child(1) th:nth-child(2) { z-index: 80; }
#ct thead tr:nth-child(2) th:first-child, #ct thead tr:nth-child(2) th:nth-child(2) { z-index: 75; }

/* Fondos cuerpo */
#ct tbody td:nth-child(1), #ct tbody td:nth-child(2) { background: var(--table-cell-bg); }

#ct tbody tr:hover td { background-color: var(--table-hover) !important; }
#ct tbody tr:hover td:nth-child(1), #ct tbody tr:hover td:nth-child(2) { background-color: var(--table-hover) !important; }
</style>
