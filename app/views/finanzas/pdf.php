<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 15mm 14mm; size: letter portrait; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.8pt; color: #1e293b; margin: 0; }
    .head { width: 100%; border-collapse: collapse; margin-bottom: 12px; border-bottom: 2px solid #2563eb; padding-bottom: 8px; }
    .title { font-size: 14pt; font-weight: bold; color: #1e3a8a; }
    .sub { font-size: 8.5pt; color: #475569; }
    .badge { display: inline-block; background: #2563eb; color: #fff; font-weight: bold; padding: 4px 10px; border-radius: 4px; font-size: 9pt; }
    .summary { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
    .summary td { border: 1px solid #cbd5e1; padding: 6px 8px; background: #f8fafc; font-size: 8.4pt; }
    .summary td.lbl { font-weight: bold; color: #334155; background: #eef2f7; width: 18%; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 8pt; }
    table.tbl th { background: #1e3a8a; color: #fff; padding: 6px 5px; border: 1px solid #1e3a8a; text-align: left; }
    table.tbl td { border: 1px solid #cbd5e1; padding: 4px 5px; }
    table.tbl tr:nth-child(even) td { background: #f8fafc; }
    .num { text-align: right; }
    .ctr { text-align: center; }
    .tot td { background: #1e3a8a !important; color: #fff; font-weight: bold; }
    .signatures { width: 100%; border-collapse: collapse; margin-top: 38px; }
    .signatures td { width: 33.33%; text-align: center; font-size: 8pt; border-top: 1px solid #475569; padding-top: 5px; }
    .footer { margin-top: 10px; font-size: 7pt; text-align: right; color: #64748b; }
</style>
</head>
<body>

<table class="head">
    <tr>
        <td>
            <div class="title">REPORTE DE COBROS POR ACTIVIDAD</div>
            <div class="sub">Unidad Educativa &middot; Sistema EduNote P</div>
        </td>
        <td style="text-align:right;">
            <?php
            $alcancePdf = $activity['alcance'] ?? ($activity['id_curso'] !== null ? 'curso' : 'todos');
            $badgeText = 'TODOS LOS CURSOS';
            if ($courseInfo) {
                $badgeText = $courseInfo['nivel'] . ' ' . $courseInfo['grado'] . '° ' . $courseInfo['paralelo'];
            } elseif ($alcancePdf === 'varios') {
                $badgeText = count($activity['cursos'] ?? []) . ' CURSOS SELECCIONADOS';
            } elseif ($alcancePdf === 'curso' && !empty($activity['cursos'])) {
                $c0 = $activity['cursos'][0];
                $badgeText = $c0['nivel'] . ' ' . $c0['grado'] . '° ' . $c0['paralelo'];
            }
            ?>
            <span class="badge"><?= e($badgeText) ?></span>
        </td>
    </tr>
</table>

<table class="summary">
    <tr>
        <td class="lbl">Actividad</td>
        <td><?= e($activity['titulo']) ?></td>
        <td class="lbl">Gestión</td>
        <td><?= e($activity['gestion_nombre']) ?> (<?= e($activity['anio']) ?>)</td>
    </tr>
    <tr>
        <td class="lbl">Monto Unitario</td>
        <td>Bs. <?= e(number_format((float) $activity['monto_unitario'], 2)) ?></td>
        <td class="lbl">Total Recaudado</td>
        <td><strong>Bs. <?= e(number_format((float) $stats['monto_recaudado'], 2)) ?></strong> (de Bs. <?= e(number_format((float) $stats['monto_esperado'], 2)) ?>)</td>
    </tr>
    <tr>
        <td class="lbl">Estudiantes</td>
        <td><?= (int) $stats['total_estudiantes'] ?> total &middot; <?= (int) $stats['pagados'] ?> pagados &middot; <?= (int) $stats['parciales'] ?> parciales &middot; <?= (int) $stats['exentos'] ?> exentos</td>
        <td class="lbl">Estado Actividad</td>
        <td><?= e(ucfirst((string) $activity['estado'])) ?></td>
    </tr>
    <?php if (!empty($courseReport)): ?>
    <tr>
        <td class="lbl">Docente</td>
        <td><?= e($courseReport['docente_nombre'] ?: $courseReport['docente_username']) ?></td>
        <td class="lbl">Revisión Admin.</td>
        <td><?= e(ucfirst((string) $courseReport['estado_revision'])) ?> <?= !empty($courseReport['observacion_admin']) ? ('— ' . e($courseReport['observacion_admin'])) : '' ?></td>
    </tr>
    <?php endif; ?>
</table>

<?php if ($courseInfo): ?>
    <table class="tbl">
        <thead>
            <tr>
                <th style="width:24px;">#</th>
                <th>Estudiante</th>
                <th style="width:70px;">CI</th>
                <th style="width:65px;">Estado</th>
                <th style="width:75px;" class="num">Pagado (Bs.)</th>
                <th style="width:65px;">Método</th>
                <th style="width:60px;">Recibo</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0.0; ?>
            <?php foreach ($payments as $idx => $p): ?>
                <?php $m = (float) ($p['monto_pagado'] ?? 0); $total += $m; ?>
                <tr>
                    <td class="ctr"><?= $idx + 1 ?></td>
                    <td><?= e(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres'])) ?></td>
                    <td><?= e($p['ci'] ?: '—') ?></td>
                    <td class="ctr"><?= e(ucfirst((string) ($p['pago_estado'] ?? 'pendiente'))) ?></td>
                    <td class="num"><?= e(number_format($m, 2)) ?></td>
                    <td class="ctr"><?= e(ucfirst((string) ($p['metodo_pago'] ?? 'efectivo'))) ?></td>
                    <td><?= e($p['numero_recibo'] ?: '—') ?></td>
                    <td><?= e($p['observacion'] ?: '') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="tot">
                <td colspan="4" class="num">TOTAL RECAUDADO</td>
                <td class="num">Bs. <?= e(number_format($total, 2)) ?></td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>
<?php else: ?>
    <table class="tbl">
        <thead>
            <tr>
                <th style="width:24px;">#</th>
                <th>Curso</th>
                <th class="ctr">Estud.</th>
                <th class="ctr">Pag.</th>
                <th class="ctr">Parc.</th>
                <th class="ctr">Exen.</th>
                <th class="ctr">Pend.</th>
                <th class="num">Esperado (Bs.)</th>
                <th class="num">Recaudado (Bs.)</th>
                <th>Informe Docente</th>
            </tr>
        </thead>
        <tbody>
            <?php $sumEsp = 0.0; $sumRec = 0.0; ?>
            <?php foreach ($breakdown as $idx => $b): ?>
                <?php $sumEsp += (float) $b['monto_esperado']; $sumRec += (float) $b['monto_recaudado']; ?>
                <tr>
                    <td class="ctr"><?= $idx + 1 ?></td>
                    <td><?= e($b['nivel'] . ' ' . $b['grado'] . '° ' . $b['paralelo']) ?></td>
                    <td class="ctr"><?= (int) $b['total_estudiantes'] ?></td>
                    <td class="ctr"><?= (int) $b['pagados'] ?></td>
                    <td class="ctr"><?= (int) $b['parciales'] ?></td>
                    <td class="ctr"><?= (int) $b['exentos'] ?></td>
                    <td class="ctr"><?= (int) $b['pendientes'] ?></td>
                    <td class="num"><?= e(number_format((float) $b['monto_esperado'], 2)) ?></td>
                    <td class="num"><?= e(number_format((float) $b['monto_recaudado'], 2)) ?></td>
                    <td><?= $b['informe'] ? e(ucfirst((string) $b['informe']['estado_revision'])) : 'Sin enviar' ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="tot">
                <td colspan="7" class="num">TOTALES GENERALES</td>
                <td class="num">Bs. <?= e(number_format($sumEsp, 2)) ?></td>
                <td class="num">Bs. <?= e(number_format($sumRec, 2)) ?></td>
                <td></td>
            </tr>
        </tbody>
    </table>
<?php endif; ?>

<table class="signatures">
    <tr>
        <td>Docente / Responsable de Curso</td>
        <td>Administración / Secretaría</td>
        <td>Director(a)</td>
    </tr>
</table>
<div class="footer">Generado el <?= date('d/m/Y H:i') ?></div>

</body>
</html>
