<?php
/**
 * Historial Académico / Boletín Individual en PDF para un estudiante.
 * Formato económico (blanco y negro) en media carta horizontal: 21.6 cm x 14 cm.
 * Variables: $student, $academicHistory
 */
$nombreCompleto = strtoupper(trim(($student['apellido_paterno'] ?? '') . ' ' . ($student['apellido_materno'] ?? '') . ', ' . ($student['nombres'] ?? '')));
$totalGestiones = count($academicHistory);
$pageIndex = 0;

$fmt = static function ($value, int $decimals = 1): string {
    return $value === null ? '-' : number_format((float) $value, $decimals);
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 6mm 8mm 5mm; size: 21.6cm 14cm; }
    * { box-sizing: border-box; }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 7.2pt;
        color: #000000;
        background: #ffffff;
        margin: 0;
    }

    .boletin-page { padding-bottom: 1px; }
    .page-break { page-break-after: always; }

    .doc-head {
        width: 100%;
        border-collapse: collapse;
        border-bottom: 1.2pt solid #000000;
        margin-bottom: 4px;
    }
    .doc-head td { vertical-align: middle; padding: 0 0 3px 0; }
    .school-name { font-size: 10pt; font-weight: bold; color: #000000; letter-spacing: 0.3px; }
    .school-sub { font-size: 6.5pt; color: #000000; }
    .doc-head-right { text-align: right; }
    .doc-title {
        display: inline-block;
        border: 1pt solid #000000;
        color: #000000;
        font-size: 8pt;
        font-weight: bold;
        letter-spacing: 0.4px;
        padding: 1.5px 7px;
    }
    .doc-period { font-size: 6.8pt; color: #000000; margin-left: 6px; font-weight: bold; }

    .info-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
    .info-table td {
        padding: 2px 5px;
        border: 0.6pt solid #000000;
        font-size: 7pt;
        color: #000000;
    }
    .info-table td.lbl { font-weight: bold; width: 52px; white-space: nowrap; }

    .grades-table { width: 100%; border-collapse: collapse; }
    .grades-table th, .grades-table td {
        border: 0.6pt solid #000000;
        padding: 1.5px 4px;
        text-align: center;
        color: #000000;
    }
    .grades-table thead th {
        border-bottom: 1.2pt solid #000000;
        font-size: 6.8pt;
        font-weight: bold;
        padding: 2.5px 4px;
    }
    .grades-table td { font-size: 7pt; height: 11px; }
    .grades-table td.subject { text-align: left; padding-left: 5px; }
    .grades-table td.comment-cell { text-align: left; font-size: 6.5pt; padding: 2px 4px; }
    .grades-table .grupo-row td {
        font-weight: bold;
        text-align: left;
        padding-left: 5px;
        font-size: 7pt;
    }
    .grades-table .child { padding-left: 14px !important; }
    .grades-table .prom-col { font-weight: bold; }
    .grades-table .overall-row td {
        border-top: 1.2pt solid #000000;
        font-weight: bold;
        font-size: 7.4pt;
        padding: 2.5px 5px;
    }

    .low { font-weight: bold; text-decoration: underline; }
    .notes { margin-top: 4px; font-size: 6.5pt; color: #000000; }
    .notes .estado { font-weight: bold; }

    .signatures { width: 100%; border-collapse: collapse; margin-top: 16px; }
    .signatures td {
        width: 33.33%;
        text-align: center;
        font-size: 6.6pt;
        color: #000000;
        padding-top: 2px;
        border-top: 0.6pt solid #000000;
    }

    .footer { margin-top: 3px; font-size: 6pt; text-align: right; color: #000000; }
</style>
</head>
<body>

<?php foreach ($academicHistory as $item): ?>
    <?php
    $pageIndex++;
    $mat = $item['matricula'];
    $esInicial = $item['es_inicial'];
    $resumen = $item['resumen'];
    ?>
    <div class="boletin-page<?= $pageIndex < $totalGestiones ? ' page-break' : '' ?>">
        <table class="doc-head">
            <tr>
                <td>
                    <span class="school-name">UNIDAD EDUCATIVA</span>
                    <span class="school-sub"> &middot; Boletín Informativo / Historial Académico</span>
                </td>
                <td class="doc-head-right">
                    <span class="doc-title">HISTORIAL ACADÉMICO</span>
                    <span class="doc-period">Gestión <?= e($mat['anio']) ?></span>
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td class="lbl">Estudiante</td>
                <td colspan="3"><strong><?= e($nombreCompleto) ?></strong></td>
                <td class="lbl">Curso</td>
                <td><?= e($mat['nivel'] . ' ' . $mat['grado'] . '° ' . $mat['paralelo']) ?></td>
            </tr>
            <tr>
                <td class="lbl">R.U.D.E.</td>
                <td><?= e(trim((string) ($student['rude'] ?? '')) !== '' ? $student['rude'] : '-') ?></td>
                <td class="lbl">C.I.</td>
                <td><?= e(trim((string) ($student['ci'] ?? '')) !== '' ? $student['ci'] : '-') ?></td>
                <td class="lbl">Estado</td>
                <td><?= e(ucfirst((string) ($mat['matricula_estado'] ?? 'activo'))) ?></td>
            </tr>
        </table>

        <?php if (empty($item['rows'])): ?>
            <p style="font-style:italic;">No hay materias asignadas registradas para este curso.</p>
        <?php elseif ($esInicial): ?>
            <table class="grades-table">
                <thead>
                    <tr>
                        <th style="width:20px">#</th>
                        <th style="width:120px">ASIGNATURA</th>
                        <th>T1</th>
                        <th>T2</th>
                        <th>T3</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $n = 1; ?>
                    <?php foreach ($item['rows'] as $row): ?>
                        <?php if ($row['tipo'] === 'grupo'): ?>
                            <tr class="grupo-row">
                                <td colspan="5"><?= e($row['nombre']) ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td><?= $n++ ?></td>
                                <td class="subject<?= $row['hija'] ? ' child' : '' ?>"><?= e($row['nombre']) ?></td>
                                <?php for ($t = 1; $t <= 3; $t++): ?>
                                    <td class="comment-cell"><?= e(trim((string) ($row['comentarios'][$t] ?? '')) !== '' ? $row['comentarios'][$t] : '-') ?></td>
                                <?php endfor; ?>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="notes">
                Nivel Inicial &middot; Evaluación cualitativa trimestral.
            </div>
        <?php else: ?>
            <table class="grades-table">
                <thead>
                    <tr>
                        <th style="width:22px">#</th>
                        <th>ASIGNATURA</th>
                        <th style="width:42px">T1</th>
                        <th style="width:42px">T2</th>
                        <th style="width:42px">T3</th>
                        <th style="width:52px">PROM.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $n = 1; ?>
                    <?php foreach ($item['rows'] as $row): ?>
                        <?php if ($row['tipo'] === 'grupo'): ?>
                            <tr class="grupo-row">
                                <td colspan="6"><?= e($row['nombre']) ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td><?= $n++ ?></td>
                                <td class="subject<?= $row['hija'] ? ' child' : '' ?>">
                                    <?= e($row['nombre']) ?><?= $row['es_extra'] ? ' (Extra)' : '' ?>
                                </td>
                                <?php for ($t = 1; $t <= 3; $t++): ?>
                                    <?php $nota = $row['notas'][$t]; ?>
                                    <td class="<?= $nota !== null && (float) $nota < 51 ? 'low' : '' ?>">
                                        <?= $nota === null ? '-' : e(number_format((float) $nota, 0)) ?>
                                    </td>
                                <?php endfor; ?>
                                <td class="prom-col"><?= $fmt($row['promedio']) ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <tr class="overall-row">
                        <td colspan="5" style="text-align:right">PROMEDIO GENERAL</td>
                        <td><?= $fmt($resumen['promedio_general']) ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="notes">
                Escala: 0-100 &middot; Mínima aprobación: 51 (subrayado: menor a 51).
                <?php if ($resumen['promedio_general'] !== null): ?>
                    &middot; Estado: <span class="estado"><?= e($resumen['estado_academico']) ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <table class="signatures">
            <tr>
                <td>Docente / Secretaría</td>
                <td>Director(a)</td>
                <td>Padre / Madre / Tutor</td>
            </tr>
        </table>

        <div class="footer">Generado el <?= date('d/m/Y H:i') ?></div>
    </div>
<?php endforeach; ?>

</body>
</html>
