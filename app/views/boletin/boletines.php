<?php
/**
 * Boletín informativo individual por estudiante.
 * Formato económico (blanco y negro) en media carta horizontal: 21.6 cm x 14 cm.
 * Variables: $course, $gestion, $subjects, $students, $grades
 */
$gradeFor = function (int $idEst, int $idMateria) use ($grades): array {
    $vals = [];
    for ($t = 1; $t <= 3; $t++) {
        $vals[$t] = $grades[$idEst][$idMateria][$t] ?? null;
    }
    $present = array_filter($vals, static fn($v) => $v !== null);
    return [
        'vals' => $vals,
        'avg'  => count($present) > 0 ? array_sum($present) / count($present) : null,
    ];
};

$fmt = static function ($value, int $decimals = 1): string {
    return $value === null ? '-' : number_format((float) $value, $decimals);
};

$totalStudents = count($students);
$index = 0;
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
        letter-spacing: 0.5px;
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

<?php foreach ($students as $est): ?>
    <?php
    $index++;
    $idEst = (int) $est['id_estudiante'];
    $nombreCompleto = strtoupper(trim($est['apellido_paterno'] . ' ' . $est['apellido_materno'] . ', ' . $est['nombres']));

    $rows = [];
    foreach ($subjects['individuales'] as $materia) {
        $rows[] = [
            'tipo' => 'materia',
            'nombre' => $materia['nombre'],
            'id' => (int) $materia['id_materia'],
            'hija' => false,
            'es_extra' => !empty($materia['es_extra']),
        ];
    }
    foreach ($subjects['grupos'] as $grupo) {
        $rows[] = ['tipo' => 'grupo', 'nombre' => $grupo['nombre']];
        foreach ($grupo['hijas'] as $hija) {
            $rows[] = [
                'tipo' => 'materia',
                'nombre' => $hija['nombre'],
                'id' => (int) $hija['id_materia'],
                'hija' => true,
                'es_extra' => !empty($hija['es_extra']),
            ];
        }
    }

    $sumaPromedios = 0.0;
    $cuentaPromedios = 0;
    $materiasReprobadas = 0;
    ?>
    <div class="boletin-page<?= $index < $totalStudents ? ' page-break' : '' ?>">
        <table class="doc-head">
            <tr>
                <td>
                    <span class="school-name">UNIDAD EDUCATIVA</span>
                    <span class="school-sub"> &middot; Boletín Informativo de Calificaciones</span>
                </td>
                <td class="doc-head-right">
                    <span class="doc-title">BOLETÍN DE NOTAS</span>
                    <span class="doc-period">Gestión <?= e($gestion['anio']) ?></span>
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td class="lbl">Estudiante</td>
                <td colspan="3"><strong><?= e($nombreCompleto) ?></strong></td>
                <td class="lbl">Curso</td>
                <td><?= e($course['nivel'] . ' ' . $course['grado'] . '° ' . $course['paralelo']) ?></td>
            </tr>
            <tr>
                <td class="lbl">R.U.D.E.</td>
                <td><?= e(trim((string) ($est['rude'] ?? '')) !== '' ? $est['rude'] : '-') ?></td>
                <td class="lbl">C.I.</td>
                <td><?= e(trim((string) ($est['ci'] ?? '')) !== '' ? $est['ci'] : '-') ?></td>
                <td class="lbl">Nivel</td>
                <td><?= e($course['nivel']) ?></td>
            </tr>
        </table>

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
                <?php foreach ($rows as $row): ?>
                    <?php if ($row['tipo'] === 'grupo'): ?>
                        <tr class="grupo-row">
                            <td colspan="6"><?= e($row['nombre']) ?></td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $calc = $gradeFor($idEst, $row['id']);
                        if ($calc['avg'] !== null && empty($row['es_extra'])) {
                            $avgRounded = round((float) $calc['avg'], 2);
                            $sumaPromedios += $avgRounded;
                            $cuentaPromedios++;
                            if ($avgRounded < 51) {
                                $materiasReprobadas++;
                            }
                        }
                        ?>
                        <tr>
                            <td><?= $n++ ?></td>
                            <td class="subject<?= $row['hija'] ? ' child' : '' ?>"><?= e($row['nombre']) ?></td>
                            <?php for ($t = 1; $t <= 3; $t++): ?>
                                <?php $nota = $calc['vals'][$t]; ?>
                                <td class="<?= $nota !== null && (float) $nota < 51 ? 'low' : '' ?>">
                                    <?= $nota === null ? '-' : e(number_format((float) $nota, 0)) ?>
                                </td>
                            <?php endfor; ?>
                            <td class="prom-col"><?= $fmt($calc['avg']) ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php
                $promedioGeneral = $cuentaPromedios > 0 ? $sumaPromedios / $cuentaPromedios : null;
                ?>
                <tr class="overall-row">
                    <td colspan="5" style="text-align:right">PROMEDIO GENERAL</td>
                    <td><?= $fmt($promedioGeneral) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="notes">
            Escala: 0-100 &middot; Mínima aprobación: 51 (subrayado: menor a 51).
            <?php if ($promedioGeneral !== null): ?>
                &middot; Estado: <span class="estado"><?= ($materiasReprobadas === 0 && $promedioGeneral >= 51) ? 'APROBADO' : 'REPROBADO' ?></span>
            <?php endif; ?>
        </div>

        <table class="signatures">
            <tr>
                <td>Docente</td>
                <td>Director(a)</td>
                <td>Padre / Madre / Tutor</td>
            </tr>
        </table>

        <div class="footer">Generado el <?= date('d/m/Y H:i') ?></div>
    </div>
<?php endforeach; ?>

</body>
</html>
