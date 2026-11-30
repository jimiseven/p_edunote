<?php
use App\Models\Finance;

$montoUnitario = (float) ($activity['monto_unitario'] ?? 0);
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

$singlePartition = null;
$partitionsByCourse = [];
$globalMethods = ['efectivo' => 0.0, 'qr' => 0.0, 'transferencia' => 0.0, 'otro' => 0.0];

if ($courseInfo) {
    $singlePartition = Finance::partitionCoursePayments($payments, $montoUnitario);
    $globalMethods = $singlePartition['summary']['por_metodo'];
} else {
    $paymentsByCourse = $paymentsByCourse ?? [];
    foreach ($breakdown as $b) {
        $cid = (int) $b['id_curso'];
        $part = Finance::partitionCoursePayments($paymentsByCourse[$cid] ?? [], $montoUnitario);
        $partitionsByCourse[$cid] = $part;
        foreach ($globalMethods as $mk => $mv) {
            $globalMethods[$mk] += $part['summary']['por_metodo'][$mk];
        }
    }
}

$saldoGlobal = max(0.0, round((float) $stats['monto_esperado'] - (float) $stats['monto_recaudado'], 2));
$faltanGlobal = (int) $stats['pendientes'] + (int) $stats['parciales'];

$renderCourseBlock = static function (array $courseMeta, array $partition, ?array $reportMeta = null): void {
    $sum = $partition['summary'];
    $pagados = $partition['pagados'];
    $faltan = $partition['faltan'];
    $exentos = $partition['exentos'];
    $cursoTitle = strtoupper($courseMeta['nivel'] . ' ' . $courseMeta['grado'] . '° ' . $courseMeta['paralelo']);
    ?>
    <table class="course-banner">
        <tr>
            <td class="cb-title">CURSO: <?= e($cursoTitle) ?></td>
            <td class="cb-stats">
                Estud.: <strong><?= (int) $sum['total_estudiantes'] ?></strong> &middot;
                Pagaron: <strong class="txt-green"><?= (int) $sum['pagados_count'] ?></strong> &middot;
                Faltan: <strong class="txt-red"><?= (int) $sum['faltan_count'] ?></strong>
                <?php if ($sum['exentos_count'] > 0): ?>
                    &middot; Exentos: <strong><?= (int) $sum['exentos_count'] ?></strong>
                <?php endif; ?>
                &middot; Recaudado: <strong>Bs. <?= e(number_format($sum['monto_recaudado'], 2)) ?></strong>
                &middot; Saldo: <strong>Bs. <?= e(number_format($sum['saldo_pendiente'], 2)) ?></strong>
                (<?= e($sum['porcentaje']) ?>%)
            </td>
        </tr>
        <?php if ($reportMeta): ?>
        <tr>
            <td colspan="2" class="cb-report">
                Informe Docente: <strong><?= e($reportMeta['docente_nombre'] ?: ($reportMeta['docente_username'] ?? 'Docente')) ?></strong>
                &middot; Estado: <strong><?= e(ucfirst((string) $reportMeta['estado_revision'])) ?></strong>
                <?php if (!empty($reportMeta['observacion_admin'])): ?>
                    &middot; Obs.: <?= e($reportMeta['observacion_admin']) ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endif; ?>
    </table>

    <!-- Lista 1: Quienes Pagaron -->
    <div class="sec-title sec-green">ESTUDIANTES QUE PAGARON (<?= count($pagados) ?>)</div>
    <table class="tbl">
        <thead>
            <tr class="th-green">
                <th style="width:22px;" class="ctr">#</th>
                <th>Estudiante</th>
                <th style="width:65px;" class="ctr">CI</th>
                <th style="width:66px;" class="num">Pagado (Bs.)</th>
                <th style="width:92px;" class="ctr">Método / Recibo</th>
                <th style="width:115px;">Fecha / Observación</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pagados)): ?>
                <tr>
                    <td colspan="6" class="ctr muted-row">Ningún estudiante ha completado el pago aún.</td>
                </tr>
            <?php else: ?>
                <?php $subPag = 0.0; ?>
                <?php foreach ($pagados as $idx => $p): ?>
                    <?php
                    $m = (float) ($p['monto_pagado'] ?? 0);
                    $subPag += $m;
                    $metRec = ucfirst((string) ($p['metodo_pago'] ?? 'efectivo'));
                    if (!empty($p['numero_recibo'])) {
                        $metRec .= ' · #' . $p['numero_recibo'];
                    }
                    $fParts = [];
                    if (!empty($p['fecha_pago'])) {
                        $fParts[] = date('d/m/Y', strtotime((string) $p['fecha_pago']));
                    }
                    if (!empty($p['observacion'])) {
                        $fParts[] = (string) $p['observacion'];
                    }
                    ?>
                    <tr>
                        <td class="ctr"><?= $idx + 1 ?></td>
                        <td><?= e(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres'])) ?></td>
                        <td class="ctr"><?= e($p['ci'] ?: '—') ?></td>
                        <td class="num txt-green"><strong><?= e(number_format($m, 2)) ?></strong></td>
                        <td class="ctr"><?= e($metRec) ?></td>
                        <td><?= e(!empty($fParts) ? implode(' · ', $fParts) : '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="tot-green">
                    <td colspan="3" class="num">SUBTOTAL PAGADOS (<?= count($pagados) ?>)</td>
                    <td class="num">Bs. <?= e(number_format($subPag, 2)) ?></td>
                    <td colspan="2"></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Lista 2: Quienes Faltan por Pagar -->
    <div class="sec-title sec-red" style="margin-top: 9px;">ESTUDIANTES QUE FALTAN POR PAGAR (<?= count($faltan) ?>)</div>
    <table class="tbl">
        <thead>
            <tr class="th-red">
                <th style="width:22px;" class="ctr">#</th>
                <th>Estudiante</th>
                <th style="width:65px;" class="ctr">CI</th>
                <th style="width:60px;" class="ctr">Estado</th>
                <th style="width:64px;" class="num">Abonado</th>
                <th style="width:68px;" class="num">Saldo (Bs.)</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($faltan)): ?>
                <tr>
                    <td colspan="7" class="ctr ok-row">Todos los estudiantes del curso están al día en sus pagos.</td>
                </tr>
            <?php else: ?>
                <?php $subAb = 0.0; $subSal = 0.0; ?>
                <?php foreach ($faltan as $idx => $p): ?>
                    <?php
                    $ab = (float) ($p['monto_pagado'] ?? 0);
                    $sal = (float) ($p['saldo_pendiente'] ?? 0);
                    $subAb += $ab;
                    $subSal += $sal;
                    $isParcial = ($p['estado_normalizado'] ?? 'pendiente') === 'parcial';
                    ?>
                    <tr class="<?= $isParcial ? 'row-parcial' : '' ?>">
                        <td class="ctr"><?= $idx + 1 ?></td>
                        <td><?= e(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres'])) ?></td>
                        <td class="ctr"><?= e($p['ci'] ?: '—') ?></td>
                        <td class="ctr">
                            <span class="<?= $isParcial ? 'tag-parcial' : 'tag-pendiente' ?>">
                                <?= $isParcial ? 'Parcial' : 'Pendiente' ?>
                            </span>
                        </td>
                        <td class="num"><?= e(number_format($ab, 2)) ?></td>
                        <td class="num txt-red"><strong><?= e(number_format($sal, 2)) ?></strong></td>
                        <td><?= e($p['observacion'] ?: '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="tot-red">
                    <td colspan="4" class="num">TOTAL POR COBRAR (<?= count($faltan) ?>)</td>
                    <td class="num">Bs. <?= e(number_format($subAb, 2)) ?></td>
                    <td class="num">Bs. <?= e(number_format($subSal, 2)) ?></td>
                    <td></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (!empty($exentos)): ?>
        <div class="sec-title sec-slate" style="margin-top: 8px;">ESTUDIANTES EXENTOS (<?= count($exentos) ?>)</div>
        <table class="tbl">
            <thead>
                <tr class="th-slate">
                    <th style="width:22px;" class="ctr">#</th>
                    <th>Estudiante</th>
                    <th style="width:65px;" class="ctr">CI</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exentos as $idx => $p): ?>
                    <tr>
                        <td class="ctr"><?= $idx + 1 ?></td>
                        <td><?= e(trim($p['apellido_paterno'] . ' ' . $p['apellido_materno'] . ', ' . $p['nombres'])) ?></td>
                        <td class="ctr"><?= e($p['ci'] ?: '—') ?></td>
                        <td><?= e($p['observacion'] ?: 'Exento del pago') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <?php
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 12mm 12mm 14mm 12mm; size: letter portrait; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.2pt; color: #1e293b; margin: 0; }
    .head { width: 100%; border-collapse: collapse; margin-bottom: 9px; border-bottom: 2px solid #1e3a8a; }
    .head td { padding-bottom: 6px; vertical-align: middle; }
    .title { font-size: 13pt; font-weight: bold; color: #1e3a8a; }
    .sub { font-size: 8pt; color: #475569; margin-top: 2px; }
    .badge { display: inline-block; background: #1e3a8a; color: #fff; font-weight: bold; padding: 4px 9px; border-radius: 4px; font-size: 8.2pt; }

    .summary { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    .summary td { border: 1px solid #cbd5e1; padding: 5px 7px; background: #f8fafc; font-size: 7.9pt; }
    .summary td.lbl { font-weight: bold; color: #334155; background: #eef2f7; width: 17%; }

    .course-banner { width: 100%; border-collapse: collapse; margin-bottom: 7px; border: 1px solid #0f172a; }
    .course-banner td { padding: 5px 8px; }
    .cb-title { background: #0f172a; color: #ffffff; font-weight: bold; font-size: 8.8pt; width: 32%; }
    .cb-stats { background: #f1f5f9; color: #0f172a; font-size: 7.8pt; text-align: right; }
    .cb-report { background: #f8fafc; color: #334155; font-size: 7.6pt; border-top: 1px solid #cbd5e1; }

    .sec-title { font-size: 8.2pt; font-weight: bold; color: #ffffff; padding: 4px 7px; }
    .sec-green { background: #15803d; }
    .sec-red { background: #b91c1c; }
    .sec-slate { background: #475569; }

    table.tbl { width: 100%; border-collapse: collapse; font-size: 7.6pt; }
    table.tbl thead { display: table-header-group; }
    table.tbl tr { page-break-inside: avoid; }
    table.tbl th { padding: 4px 4px; border: 1px solid #cbd5e1; text-align: left; }
    table.tbl th.ctr { text-align: center; }
    table.tbl th.num { text-align: right; }
    .th-navy th { background: #1e3a8a; color: #ffffff; border-color: #1e3a8a; }
    .th-green th { background: #dcfce7; color: #14532d; }
    .th-red th { background: #fee2e2; color: #7f1d1d; }
    .th-slate th { background: #e2e8f0; color: #334155; }
    table.tbl td { border: 1px solid #cbd5e1; padding: 3.5px 4px; vertical-align: middle; }
    table.tbl tbody tr:nth-child(even) td { background: #f8fafc; }
    .row-parcial td { background: #fffbeb !important; }

    .num { text-align: right; }
    .ctr { text-align: center; }
    .txt-green { color: #15803d; }
    .txt-red { color: #b91c1c; }
    .tag-parcial { color: #b45309; font-weight: bold; }
    .tag-pendiente { color: #b91c1c; font-weight: bold; }
    .muted-row { color: #64748b; font-style: italic; padding: 6px !important; }
    .ok-row { color: #15803d; font-weight: bold; background: #f0fdf4 !important; padding: 6px !important; }

    .tot td { background: #1e3a8a !important; color: #fff; font-weight: bold; }
    .tot-green td { background: #dcfce7 !important; color: #14532d; font-weight: bold; }
    .tot-red td { background: #fee2e2 !important; color: #7f1d1d; font-weight: bold; }

    .course-break { page-break-before: always; }
    .mini-head { width: 100%; border-collapse: collapse; margin-bottom: 6px; border-bottom: 1px solid #cbd5e1; }
    .mini-head td { font-size: 7.6pt; color: #475569; padding-bottom: 3px; }

    .signatures { width: 100%; border-collapse: collapse; margin-top: 28px; page-break-inside: avoid; }
    .signatures td { width: 33.33%; text-align: center; font-size: 7.8pt; border-top: 1px solid #475569; padding-top: 4px; }
    .footer { margin-top: 8px; font-size: 7pt; text-align: right; color: #64748b; }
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
            <span class="badge"><?= e($badgeText) ?></span>
        </td>
    </tr>
</table>

<table class="summary">
    <tr>
        <td class="lbl">Actividad</td>
        <td><strong><?= e($activity['titulo']) ?></strong></td>
        <td class="lbl">Gestión</td>
        <td><?= e($activity['gestion_nombre']) ?> (<?= e($activity['anio']) ?>)</td>
    </tr>
    <tr>
        <td class="lbl">Monto Unitario</td>
        <td>Bs. <?= e(number_format($montoUnitario, 2)) ?></td>
        <td class="lbl">Recaudación</td>
        <td>
            <strong class="txt-green">Bs. <?= e(number_format((float) $stats['monto_recaudado'], 2)) ?></strong>
            de Bs. <?= e(number_format((float) $stats['monto_esperado'], 2)) ?>
            &middot; Saldo: <strong class="txt-red">Bs. <?= e(number_format($saldoGlobal, 2)) ?></strong>
            (<?= e($stats['porcentaje']) ?>%)
        </td>
    </tr>
    <tr>
        <td class="lbl">Estudiantes</td>
        <td>
            <?= (int) $stats['total_estudiantes'] ?> total &middot;
            <strong class="txt-green"><?= (int) $stats['pagados'] ?> pagaron</strong> &middot;
            <strong class="txt-red"><?= $faltanGlobal ?> faltan</strong>
            (<?= (int) $stats['parciales'] ?> parc., <?= (int) $stats['pendientes'] ?> pend.)
            <?php if ((int) $stats['exentos'] > 0): ?>
                &middot; <?= (int) $stats['exentos'] ?> exentos
            <?php endif; ?>
        </td>
        <td class="lbl">Estado / Límite</td>
        <td>
            <?= e(ucfirst((string) $activity['estado'])) ?>
            <?= !empty($activity['fecha_limite']) ? (' &middot; Límite: ' . e($activity['fecha_limite'])) : '' ?>
        </td>
    </tr>
    <tr>
        <td class="lbl">Arqueo Métodos</td>
        <td colspan="3">
            Efectivo: <strong>Bs. <?= e(number_format($globalMethods['efectivo'], 2)) ?></strong> &middot;
            QR: <strong>Bs. <?= e(number_format($globalMethods['qr'], 2)) ?></strong> &middot;
            Transferencia: <strong>Bs. <?= e(number_format($globalMethods['transferencia'], 2)) ?></strong> &middot;
            Otro: <strong>Bs. <?= e(number_format($globalMethods['otro'], 2)) ?></strong>
        </td>
    </tr>
    <?php if (!empty($activity['descripcion'])): ?>
    <tr>
        <td class="lbl">Descripción</td>
        <td colspan="3"><?= e($activity['descripcion']) ?></td>
    </tr>
    <?php endif; ?>
</table>

<?php if ($courseInfo): ?>
    <?php $renderCourseBlock($courseInfo, $singlePartition, $courseReport); ?>

    <table class="signatures">
        <tr>
            <td>Docente / Asesor de Curso</td>
            <td>Administración / Secretaría</td>
            <td>Director(a)</td>
        </tr>
    </table>
<?php else: ?>
    <div style="font-weight:bold; font-size:8.6pt; color:#1e3a8a; margin-bottom:4px;">
        CUADRO RESUMEN POR CURSO (<?= count($breakdown) ?> cursos)
    </div>
    <table class="tbl">
        <thead>
            <tr class="th-navy">
                <th style="width:20px;" class="ctr">#</th>
                <th>Curso</th>
                <th class="ctr">Estud.</th>
                <th class="ctr">Pagaron</th>
                <th class="ctr">Parcial</th>
                <th class="ctr">Exentos</th>
                <th class="ctr">Faltan</th>
                <th class="ctr">Avance</th>
                <th class="num">Esperado</th>
                <th class="num">Recaudado</th>
                <th class="num">Saldo (Bs.)</th>
                <th>Informe</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sumEst = 0; $sumPag = 0; $sumPar = 0; $sumExe = 0; $sumFal = 0;
            $sumEsp = 0.0; $sumRec = 0.0; $sumSal = 0.0;
            ?>
            <?php foreach ($breakdown as $idx => $b): ?>
                <?php
                $est = (int) $b['total_estudiantes'];
                $pag = (int) $b['pagados'];
                $par = (int) $b['parciales'];
                $exe = (int) $b['exentos'];
                $fal = (int) $b['pendientes'] + $par;
                $esp = (float) $b['monto_esperado'];
                $rec = (float) $b['monto_recaudado'];
                $sal = max(0.0, round($esp - $rec, 2));

                $sumEst += $est; $sumPag += $pag; $sumPar += $par; $sumExe += $exe; $sumFal += $fal;
                $sumEsp += $esp; $sumRec += $rec; $sumSal += $sal;
                ?>
                <tr>
                    <td class="ctr"><?= $idx + 1 ?></td>
                    <td><strong><?= e($b['nivel'] . ' ' . $b['grado'] . '° ' . $b['paralelo']) ?></strong></td>
                    <td class="ctr"><?= $est ?></td>
                    <td class="ctr txt-green"><strong><?= $pag ?></strong></td>
                    <td class="ctr"><?= $par ?></td>
                    <td class="ctr"><?= $exe ?></td>
                    <td class="ctr txt-red"><strong><?= $fal ?></strong></td>
                    <td class="ctr"><?= e($b['porcentaje']) ?>%</td>
                    <td class="num"><?= e(number_format($esp, 2)) ?></td>
                    <td class="num txt-green"><?= e(number_format($rec, 2)) ?></td>
                    <td class="num txt-red"><?= e(number_format($sal, 2)) ?></td>
                    <td><?= $b['informe'] ? e(ucfirst((string) $b['informe']['estado_revision'])) : 'Sin enviar' ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="tot">
                <td colspan="2" class="num">TOTALES</td>
                <td class="ctr"><?= $sumEst ?></td>
                <td class="ctr"><?= $sumPag ?></td>
                <td class="ctr"><?= $sumPar ?></td>
                <td class="ctr"><?= $sumExe ?></td>
                <td class="ctr"><?= $sumFal ?></td>
                <td class="ctr"><?= $sumEsp > 0 ? round(($sumRec / $sumEsp) * 100, 1) : 0 ?>%</td>
                <td class="num">Bs. <?= e(number_format($sumEsp, 2)) ?></td>
                <td class="num">Bs. <?= e(number_format($sumRec, 2)) ?></td>
                <td class="num">Bs. <?= e(number_format($sumSal, 2)) ?></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>Responsable de Finanzas</td>
            <td>Administración / Secretaría</td>
            <td>Director(a)</td>
        </tr>
    </table>

    <?php foreach ($breakdown as $b): ?>
        <?php $cid = (int) $b['id_curso']; ?>
        <div class="course-break">
            <table class="mini-head">
                <tr>
                    <td><strong><?= e($activity['titulo']) ?></strong> &middot; Gestión <?= e($activity['anio']) ?></td>
                    <td style="text-align:right;">Desglose por Curso &middot; Monto unitario: Bs. <?= e(number_format($montoUnitario, 2)) ?></td>
                </tr>
            </table>
            <?php $renderCourseBlock($b, $partitionsByCourse[$cid] ?? Finance::partitionCoursePayments([], $montoUnitario), $b['informe'] ?? null); ?>
            <table class="signatures">
                <tr>
                    <td>Docente / Asesor de Curso</td>
                    <td>Administración / Secretaría</td>
                    <td>Director(a)</td>
                </tr>
            </table>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="footer">Generado el <?= date('d/m/Y H:i') ?> &middot; Formato Carta (Letter)</div>

</body>
</html>
