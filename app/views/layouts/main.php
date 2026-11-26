<!DOCTYPE html>
<html lang="es" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? config('name')) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/app.css?v=' . (defined('BASE_PATH') && file_exists(BASE_PATH . '/public/assets/css/app.css') ? filemtime(BASE_PATH . '/public/assets/css/app.css') : '2.1'))) ?>">
    <script>
    (function() {
        const key = 'edunote-theme';
        const stored = localStorage.getItem(key);
        // Por defecto modo normal/de día ('light')
        const theme = stored || 'light';
        document.documentElement.setAttribute('data-bs-theme', theme);
    })();
    </script>
</head>
<body>
    <?php
        $sidebar = \App\Helpers\SidebarHelper::data();
        $sections = $sidebar['sections'];
        $user_name = $sidebar['user_name'];
    ?>
    <div class="app-layout">
        <div class="sidebar-scope" x-data="sidebarScope()" x-init="init()">
            <?= view_partial('partials/sidebar', ['sections' => $sections, 'user_name' => $user_name]) ?>
        </div>

        <main class="main-content">
            <?= $content ?>
        </main>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:10px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Cerrar sesión</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Realmente desea cerrar sesión?
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="<?= e(base_url('/logout')) ?>" class="btn btn-primary">Confirmar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= e(base_url('/assets/js/bootstrap.bundle.min.js')) ?>"></script>
    <script>
    function syncGlobalThemeButtons(theme) {
        document.querySelectorAll('.app-theme-toggle-btn').forEach(function(btn) {
            var icon = btn.querySelector('.theme-icon');
            var label = btn.querySelector('.theme-label');
            if (theme === 'dark') {
                if (icon) icon.textContent = '🌙';
                if (label) label.textContent = 'Modo Oscuro';
                btn.setAttribute('title', 'Cambiar a Modo Día (Colores Normales)');
            } else {
                if (icon) icon.textContent = '☀️';
                if (label) label.textContent = 'Modo Día';
                btn.setAttribute('title', 'Cambiar a Modo Oscuro');
            }
        });
    }

    function toggleAppTheme() {
        var themeKey = 'edunote-theme';
        var current = document.documentElement.getAttribute('data-bs-theme') || 'light';
        var next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem(themeKey, next);

        var alpineScope = document.querySelector('.sidebar-scope');
        if (alpineScope && window.Alpine) {
            try {
                var alpineData = Alpine.$data(alpineScope);
                if (alpineData) alpineData.theme = next;
            } catch (e) {}
        }

        if (typeof updateTabColors === 'function') {
            updateTabColors();
        }
        syncGlobalThemeButtons(next);
    }

    function sidebarScope() {
        const themeKey = 'edunote-theme';
        const sidebarKey = 'edunote-sidebar';

        return {
            theme: document.documentElement.getAttribute('data-bs-theme') || 'light',
            collapsed: localStorage.getItem(sidebarKey) === 'true',

            init() {
                // Asegurar que el body/html reflejen el estado inicial del sidebar
                if (this.collapsed) {
                    document.documentElement.classList.add('sidebar-collapsed');
                } else {
                    document.documentElement.classList.remove('sidebar-collapsed');
                }
                syncGlobalThemeButtons(this.theme);
            },

            toggleTheme() {
                this.theme = this.theme === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', this.theme);
                localStorage.setItem(themeKey, this.theme);
                if (typeof updateTabColors === 'function') {
                    updateTabColors();
                }
                syncGlobalThemeButtons(this.theme);
            },

            toggle() {
                this.collapsed = !this.collapsed;
                document.documentElement.classList.toggle('sidebar-collapsed', this.collapsed);
                localStorage.setItem(sidebarKey, this.collapsed);
            }
        };
    }
    </script>
    <script defer src="<?= e(base_url('/assets/js/alpine.min.js')) ?>"></script>
    <script>
    // Dynamic tab colors based on gradient and theme
    var tabs = document.querySelectorAll('.card-header .nav-pills .nav-link[data-default-bg], .report-tabs-nav .nav-link[data-default-bg]');
    function updateTabColors() {
        var isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        tabs = document.querySelectorAll('.card-header .nav-pills .nav-link[data-default-bg], .report-tabs-nav .nav-link[data-default-bg]');
        tabs.forEach(function(t) {
            var gradient = t.getAttribute('data-default-bg');
            if (t.classList.contains('active')) {
                if (gradient) {
                    t.style.setProperty('background', gradient, 'important');
                    t.style.setProperty('color', '#ffffff', 'important');
                    t.style.boxShadow = '0 6px 20px rgba(0,0,0,0.15)';
                } else {
                    t.style.setProperty('background', '#2563eb', 'important');
                    t.style.setProperty('color', '#ffffff', 'important');
                }
            } else {
                var inactiveBg = isDark ? '#1e293b' : '#ffffff';
                var inactiveColor = isDark ? '#cbd5e1' : '#334155';
                t.style.setProperty('background', inactiveBg, 'important');
                t.style.setProperty('color', inactiveColor, 'important');
                t.style.boxShadow = '0 1px 2px rgba(0,0,0,0.04)';
            }
        });
    }

    // Sidebar accordion (vanilla, lightweight)
    document.addEventListener('DOMContentLoaded', function() {
        var titles = document.querySelectorAll('#sidebarMenu .sidebar-section-title[data-accordion="toggle"]');
        titles.forEach(function(title) {
            var group = document.getElementById('group-' + title.dataset.target);
            if (!group || !group.classList.contains('sidebar-group-list')) return;

            title.addEventListener('click', function() {
                var isOpen = group.classList.contains('sidebar-group-open');

                document.querySelectorAll('#sidebarMenu .sidebar-group-list').forEach(function(ul) {
                    ul.classList.remove('sidebar-group-open');
                });
                document.querySelectorAll('#sidebarMenu .sidebar-section-title[data-accordion="toggle"]').forEach(function(t) {
                    t.classList.add('collapsed');
                });

                if (!isOpen) {
                    group.classList.add('sidebar-group-open');
                    title.classList.remove('collapsed');
                }
            });
        });

        tabs = document.querySelectorAll('.card-header .nav-pills .nav-link[data-default-bg]');
        tabs.forEach(function(tab) {
            tab.addEventListener('shown.bs.tab', updateTabColors);
        });
        updateTabColors();
        syncGlobalThemeButtons(document.documentElement.getAttribute('data-bs-theme') || 'light');

        // Inicializar tooltips de Bootstrap
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (el) {
                new bootstrap.Tooltip(el, { container: 'body' });
            });
        }
    });
    </script>
</body>
</html>
