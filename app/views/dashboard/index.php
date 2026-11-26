<div class="page-header">
    <div>
        <h1 class="main-title mb-1">Panel Principal</h1>
        <p class="page-subtitle">Resumen ejecutivo y métricas generales del sistema educativo.</p>
    </div>
    <div>
        <span class="badge badge-subtle-primary fs-6 px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            <span><?= e($_SESSION['user_name'] ?? '') ?> · <?= e($_SESSION['user_role'] ?? '') ?></span>
        </span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Estudiantes</div>
                <div class="fs-4 fw-bold"><?= e($stats['estudiantes']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 bg-success-subtle text-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Personal / Docentes</div>
                <div class="fs-4 fw-bold"><?= e($stats['personal']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 bg-warning-subtle text-warning">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Cursos Activos</div>
                <div class="fs-4 fw-bold"><?= e($stats['cursos']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-standard p-3 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 bg-info-subtle text-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div>
                <div class="text-muted small fw-medium">Usuarios Activos</div>
                <div class="fs-4 fw-bold"><?= e($stats['usuarios']) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Resumen por nivel -->
    <div class="col-lg-6">
        <div class="card-standard h-100 overflow-hidden">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>📚 Distribución de Estudiantes por Nivel</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nivel</th>
                            <th class="text-center">Cursos</th>
                            <th class="text-center">Total Est.</th>
                            <th class="text-center">Hombres</th>
                            <th class="text-center">Mujeres</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $totalN = ['cursos'=>0,'estudiantes'=>0,'hombres'=>0,'mujeres'=>0]; ?>
                        <?php foreach (['Inicial','Primaria','Secundaria'] as $n): $r = $statsNivel[$n] ?? []; ?>
                            <tr>
                                <td>
                                    <strong class="text-dark-emphasis"><?= e($n) ?></strong>
                                </td>
                                <td class="text-center"><?= (int)($r['cursos'] ?? 0) ?></td>
                                <td class="text-center fw-semibold"><?= (int)($r['estudiantes'] ?? 0) ?></td>
                                <td class="text-center"><span class="badge badge-subtle-primary"><?= (int)($r['hombres'] ?? 0) ?></span></td>
                                <td class="text-center"><span class="badge badge-subtle-info"><?= (int)($r['mujeres'] ?? 0) ?></span></td>
                            </tr>
                            <?php $totalN['cursos'] += (int)($r['cursos'] ?? 0); $totalN['estudiantes'] += (int)($r['estudiantes'] ?? 0); $totalN['hombres'] += (int)($r['hombres'] ?? 0); $totalN['mujeres'] += (int)($r['mujeres'] ?? 0); ?>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="border-top-2 fw-bold">
                        <tr>
                            <td>TOTAL GENERAL</td>
                            <td class="text-center"><?= $totalN['cursos'] ?></td>
                            <td class="text-center text-primary"><?= $totalN['estudiantes'] ?></td>
                            <td class="text-center"><?= $totalN['hombres'] ?></td>
                            <td class="text-center"><?= $totalN['mujeres'] ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Usuarios por rol -->
    <div class="col-lg-6">
        <div class="card-standard h-100 overflow-hidden">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>👥 Usuarios del Sistema por Rol</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Rol Institucional</th>
                            <th class="text-end">Total de Cuentas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usersByRole as $ur): ?>
                            <tr>
                                <td>
                                    <?php
                                    $rCls = match($ur['nombre']) {
                                        'Administrador' => 'badge-subtle-danger',
                                        'Director' => 'badge-subtle-warning',
                                        'Docente' => 'badge-subtle-primary',
                                        'Secretaria' => 'badge-subtle-info',
                                        default => 'badge-subtle-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $rCls ?> px-2 py-1"><?= e($ur['nombre']) ?></span>
                                </td>
                                <td class="text-end fw-semibold"><?= (int)$ur['total'] ?> cuentas</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
