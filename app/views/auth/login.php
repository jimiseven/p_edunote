<div class="container-fluid p-0 min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="card shadow-lg" style="max-width: 800px; width: 95%; border: 0; border-radius: 24px; overflow: hidden;">
        <div class="row g-0">
            <!-- Left: Image / Branding -->
            <div class="col-md-5 d-none d-md-flex flex-column align-items-center justify-content-center p-4 position-relative"
                 style="background: #ffffff; border-right: 1px solid rgba(0, 0, 0, 0.06); min-height: 420px;">
                <div class="text-center p-4">
                    <img src="<?= e(base_url('/assets/img/info1.png?v=' . (file_exists(BASE_PATH . '/public/assets/img/info1.png') ? filemtime(BASE_PATH . '/public/assets/img/info1.png') : '3.0'))) ?>" alt="EduFile"
                         class="img-fluid"
                         style="max-height: 220px; max-width: 100%; object-fit: contain; mix-blend-mode: multiply;">
                </div>
            </div>

            <!-- Right: Form -->
            <div class="col-md-7 d-flex align-items-center justify-content-center p-4 p-md-5"
                 style="background: #fff;">
                <div class="w-100" style="max-width: 340px;">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 56px; height: 56px; border-radius: 16px;
                                    background: linear-gradient(135deg, #388cff, #4abff9);
                                    color: #fff; font-size: 1.5rem; font-weight: 700;">E</div>
                        <h4 class="fw-bold mb-1">Bienvenido</h4>
                        <p class="text-muted small mb-0">Inicia sesión para continuar</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger py-2 small"> <?= e($error) ?> </div>
                    <?php endif; ?>

                    <form action="<?= e(base_url('/login')) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-medium text-secondary">Usuario</label>
                            <input type="text" class="form-control form-control-lg" name="username" required autofocus
                                   placeholder="Ingrese su usuario">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-medium text-secondary">Contraseña</label>
                            <input type="password" class="form-control form-control-lg" name="password" required
                                   placeholder="Ingrese su contraseña">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold"
                                    style="background: linear-gradient(135deg, #388cff, #4abff9); border: 0;">
                                Ingresar
                            </button>
                        </div>
                    </form>

                    <p class="text-center text-muted small mt-4 mb-0">
                        Usuario inicial: <strong>admin</strong> | Clave: <strong>admin123</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>