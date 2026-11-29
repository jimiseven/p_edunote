<?php
$isEdit = isset($user);
$action = $isEdit ? base_url('/usuarios/update') : base_url('/usuarios/store');
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span class="flex-grow-1"><?= e($error) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-12 col-xl-11">
        <div class="form-card-premium">
            <div class="form-card-accent-bar"></div>

            <form method="POST" action="<?= e($action) ?>" id="userForm">
                <?= csrf_field() ?>
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id_usuario" value="<?= e($user['id_usuario']) ?>">
                <?php endif; ?>

                <div class="p-4 p-md-5">
                    <!-- ENCABEZADO DE LA FICHA -->
                    <div class="user-form-hero">
                        <div class="user-form-hero-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="22" y1="11" x2="16" y2="11"></line></svg>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h4 class="fw-bold mb-0 text-dark-emphasis">Datos del Funcionario</h4>
                                <span class="badge rounded-pill badge-subtle-primary"><?= $isEdit ? 'Edición' : 'Nuevo registro' ?></span>
                            </div>
                            <p class="text-muted mb-0 small">Complete la información personal e institucional y defina las credenciales de acceso. Los campos marcados con <span class="text-danger fw-semibold">*</span> son obligatorios.</p>
                        </div>
                    </div>

                    <!-- SECCIÓN 1: DATOS PERSONALES -->
                    <section class="form-section-panel">
                    <div class="form-section-header">
                        <div class="form-section-icon icon-blue">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark-emphasis">Información Personal e Institucional</h5>
                            <small class="text-muted">Datos de identificación, contacto y asignación laboral del funcionario.</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Nombres -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Nombres <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                </span>
                                <input type="text" name="nombres" class="form-control" value="<?= e($user['nombres'] ?? '') ?>" required placeholder="Ej: Juan Carlos">
                            </div>
                        </div>

                        <!-- Apellidos -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Apellidos <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                                </span>
                                <input type="text" name="apellidos" class="form-control" value="<?= e($user['apellidos'] ?? '') ?>" required placeholder="Ej: Pérez García">
                            </div>
                        </div>

                        <!-- C.I. -->
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">
                                Cédula de Identidad (CI) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><line x1="7" y1="8" x2="11" y2="8"></line><line x1="7" y1="12" x2="17" y2="12"></line><line x1="7" y1="16" x2="13" y2="16"></line></svg>
                                </span>
                                <input type="text" name="ci" class="form-control" value="<?= e($user['ci'] ?? '') ?>" required placeholder="Ej: 8492011 LP">
                            </div>
                        </div>

                        <!-- Celular -->
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">
                                Celular / WhatsApp
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                </span>
                                <input type="text" name="celular" class="form-control" value="<?= e($user['celular'] ?? '') ?>" placeholder="Ej: 71234567">
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">
                                Correo Electrónico
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                </span>
                                <input type="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" placeholder="ejemplo@correo.com">
                            </div>
                        </div>

                        <!-- Cargo -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Cargo Institucional
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                                </span>
                                <input type="text" name="cargo" class="form-control" value="<?= e($user['cargo'] ?? '') ?>" placeholder="Ej: Director, Docente, Secretaria">
                            </div>
                        </div>

                        <!-- Especialidad -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Especialidad / Área Académica
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                                </span>
                                <input type="text" name="especialidad" class="form-control" value="<?= e($user['especialidad'] ?? '') ?>" placeholder="Ej: Matemática, Lenguaje, Primaria">
                            </div>
                        </div>
                    </div>
                    </section>

                    <!-- SECCIÓN 2: CUENTA Y ACCESO -->
                    <section class="form-section-panel">
                    <div class="form-section-header">
                        <div class="form-section-icon icon-purple">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark-emphasis">Credenciales de Acceso y Permisos</h5>
                            <small class="text-muted">Nombre de usuario, rol institucional con permisos y contraseña de ingreso.</small>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Usuario -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                Nombre de Usuario <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold text-primary">@</span>
                                <input type="text" name="username" class="form-control font-monospace" value="<?= e($user['username'] ?? '') ?>" required placeholder="nombre.apellido">
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Identificador único para iniciar sesión en la plataforma.</small>
                        </div>

                        <!-- Rol -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary" for="userRoleSelect">
                                Rol Institucional <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                </span>
                                <select name="id_rol" id="userRoleSelect" class="form-select" required>
                                    <option value="">Seleccionar rol...</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= e($role['id_rol']) ?>"
                                                data-role-name="<?= e($role['nombre']) ?>"
                                                data-role-desc="<?= e($role['descripcion'] ?? '') ?>"
                                                <?= (int)($user['id_rol'] ?? 0) === (int)$role['id_rol'] ? 'selected' : '' ?>>
                                            <?= e($role['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Define las áreas y nivel de acceso autorizados en el sistema.</small>
                        </div>

                        <!-- Contraseña -->
                        <div class="col-md-12 col-lg-8">
                            <label class="form-label small fw-semibold text-secondary">
                                <?= $isEdit ? 'Nueva Contraseña' : 'Contraseña de Acceso <span class="text-danger">*</span>' ?>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                </span>
                                <input type="password" id="userPasswordField" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> placeholder="<?= $isEdit ? 'Dejar en blanco para mantener la contraseña actual' : 'Ingrese al menos 6 caracteres' ?>">
                                <button type="button" class="btn btn-password-toggle" id="btnTogglePassword" title="Mostrar u ocultar contraseña">
                                    <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg id="iconEyeOff" class="d-none" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                </button>
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                <?= $isEdit ? 'Deje este campo vacío si no desea modificar la clave de acceso.' : 'Mínimo 6 caracteres recomendados con combinación de letras y números.' ?>
                            </small>
                        </div>

                        <!-- Áreas de acceso según el rol elegido -->
                        <div class="col-12 pb-3">
                            <div id="roleAccessEmpty" class="role-access-empty small d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                <span>Seleccione un <strong>Rol Institucional</strong> para ver a qué áreas del sistema tendrá acceso el usuario.</span>
                            </div>

                            <div id="roleAccessCard" class="role-access-card d-none">
                                <div class="role-access-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span id="roleAccessBadge" class="badge rounded-pill"></span>
                                        <span id="roleAccessSummary" class="small fw-medium text-dark-emphasis"></span>
                                    </div>
                                    <span id="roleAccessCount" class="badge badge-subtle-secondary rounded-pill"></span>
                                </div>
                                <div class="p-3">
                                    <div class="small fw-semibold text-secondary mb-2">Áreas habilitadas para este rol:</div>
                                    <div id="roleAccessAreasGrid" class="row g-2"></div>
                                </div>
                                <div id="roleAccessRestricted" class="role-access-restricted text-muted d-none"></div>
                            </div>
                        </div>
                    </div>
                    </section>
                </div>

                <!-- FOOTER DE ACCIONES -->
                <div class="form-footer-action d-flex justify-content-between align-items-center">
                    <a href="<?= e(base_url('/usuarios')) ?>" class="btn btn-outline-secondary px-4 py-2 d-inline-flex align-items-center gap-2 rounded-3 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                        <span>Cancelar</span>
                    </a>
                    <button type="submit" class="btn btn-primary-gradient px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        <span><?= $isEdit ? 'Actualizar Usuario' : 'Guardar Usuario' ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.getElementById('btnTogglePassword');
    var passwordInput = document.getElementById('userPasswordField');
    var iconEye = document.getElementById('iconEye');
    var iconEyeOff = document.getElementById('iconEyeOff');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function() {
            var isPass = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPass ? 'text' : 'password');
            if (isPass) {
                iconEye.classList.add('d-none');
                iconEyeOff.classList.remove('d-none');
            } else {
                iconEye.classList.remove('d-none');
                iconEyeOff.classList.add('d-none');
            }
        });
    }

    var roleAccessMap = <?= json_encode((object) ($roleAccessMap ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var roleSelect = document.getElementById('userRoleSelect');
    var emptyBox = document.getElementById('roleAccessEmpty');
    var accessCard = document.getElementById('roleAccessCard');
    var accessBadge = document.getElementById('roleAccessBadge');
    var accessSummary = document.getElementById('roleAccessSummary');
    var accessCount = document.getElementById('roleAccessCount');
    var areasGrid = document.getElementById('roleAccessAreasGrid');
    var restrictedBox = document.getElementById('roleAccessRestricted');

    function renderRoleAccess() {
        if (!roleSelect || !emptyBox || !accessCard) return;

        var selectedOption = roleSelect.options[roleSelect.selectedIndex];
        var roleName = selectedOption ? (selectedOption.dataset.roleName || '') : '';
        var roleDesc = selectedOption ? (selectedOption.dataset.roleDesc || '') : '';
        var info = roleName ? roleAccessMap[roleName] : null;

        if (!roleSelect.value || !roleName) {
            emptyBox.classList.remove('d-none');
            accessCard.classList.add('d-none');
            return;
        }

        emptyBox.classList.add('d-none');
        accessCard.classList.remove('d-none');
        areasGrid.innerHTML = '';

        if (!info) {
            accessBadge.className = 'badge rounded-pill badge-subtle-secondary';
            accessBadge.textContent = 'Rol: ' + roleName;
            accessSummary.textContent = roleDesc || 'Permisos configurados según este rol.';
            accessCount.textContent = '';
            restrictedBox.classList.add('d-none');
            return;
        }

        accessBadge.className = 'badge rounded-pill ' + (info.badgeClass || 'badge-subtle-primary');
        accessBadge.textContent = 'Rol: ' + roleName;
        accessSummary.textContent = info.summary || roleDesc;

        var areas = Array.isArray(info.areas) ? info.areas : [];
        accessCount.textContent = areas.length === 1 ? '1 área habilitada' : areas.length + ' áreas habilitadas';

        areas.forEach(function(item) {
            var col = document.createElement('div');
            col.className = 'col-md-6';

            var card = document.createElement('div');
            card.className = 'role-access-area-item';

            var top = document.createElement('div');
            top.className = 'd-flex flex-wrap align-items-center justify-content-between gap-1 mb-1';

            var titleWrap = document.createElement('div');
            titleWrap.className = 'd-flex align-items-center gap-1 fw-semibold small text-dark-emphasis';

            var checkIcon = document.createElement('span');
            checkIcon.className = 'text-success fw-bold';
            checkIcon.textContent = '✓';
            titleWrap.appendChild(checkIcon);

            var titleText = document.createElement('span');
            titleText.textContent = item.area || '';
            titleWrap.appendChild(titleText);

            var levelBadge = document.createElement('span');
            levelBadge.className = 'badge ' + (item.badgeClass || 'badge-subtle-secondary');
            levelBadge.textContent = item.access || '';

            top.appendChild(titleWrap);
            top.appendChild(levelBadge);

            var detail = document.createElement('div');
            detail.className = 'text-muted';
            detail.style.fontSize = '0.76rem';
            detail.textContent = item.detail || '';

            card.appendChild(top);
            card.appendChild(detail);
            col.appendChild(card);
            areasGrid.appendChild(col);
        });

        var restricted = Array.isArray(info.restricted) ? info.restricted : [];
        if (restricted.length > 0) {
            restrictedBox.textContent = '';
            var strong = document.createElement('strong');
            strong.textContent = 'Sin acceso: ';
            restrictedBox.appendChild(strong);
            restrictedBox.appendChild(document.createTextNode(restricted.join(' · ')));
            restrictedBox.classList.remove('d-none');
        } else {
            restrictedBox.classList.add('d-none');
        }
    }

    if (roleSelect) {
        roleSelect.addEventListener('change', renderRoleAccess);
        renderRoleAccess();
    }
});
</script>
