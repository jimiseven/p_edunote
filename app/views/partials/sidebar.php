<nav id="sidebarMenu" class="sidebar p-0" :class="{ collapsed: collapsed }">
    <div class="sidebar-wrapper">
        <!-- Header -->
        <?php
        $sidebarLogoPath = BASE_PATH . '/public/assets/img/info1.png';
        $sidebarLogoVer = is_file($sidebarLogoPath) ? (string) filemtime($sidebarLogoPath) : '3.0';
        ?>
        <div class="sidebar-brand">
            <a href="<?= e(base_url('/dashboard')) ?>" class="sidebar-brand-link" title="Ir al panel principal">
                <span class="logo-icon logo-icon-img">
                    <img src="<?= e(base_url('/assets/img/info1.png?v=' . $sidebarLogoVer)) ?>" alt="EduFile" class="sidebar-logo-img">
                </span>
                <span class="brand-text">
                    <span class="brand-title">EDUFILE</span>
                    <small class="brand-subtitle">Gestión Académica</small>
                </span>
            </a>
            <button class="sidebar-toggle-btn" @click="toggle()" title="Colapsar/Expandir sidebar">
                <span x-cloak x-show="!collapsed">&times;</span>
                <span x-cloak x-show="collapsed">&#9776;</span>
            </button>
        </div>

        <!-- Menu -->
        <div class="sidebar-menu-wrapper">
            <?php if (empty($sections)): ?>
                <div class="text-muted small px-3 py-2">No hay menú disponible</div>
            <?php else: ?>
                <?php foreach ($sections as $key => $section): ?>
                    <div class="sidebar-section-title <?= ($section['open'] ?? false) ? '' : 'collapsed' ?>" data-target="<?= e($key) ?>" data-accordion="toggle">
                        <?= e($section['title']) ?>
                        <span class="accordion-arrow">&#9660;</span>
                    </div>
                    <div class="sidebar-group-list <?= ($section['open'] ?? false) ? 'sidebar-group-open' : '' ?>" id="group-<?= e($key) ?>">
                        <ul class="nav flex-column">
                            <?php foreach ($section['links'] as $link): ?>
                                <li>
                                    <?php $shortcut = $link['shortcut'] ?? null; ?>
                                    <a class="nav-link <?= ($link['active'] ?? false) ? 'active' : '' ?>"
                                       href="<?= e(base_url($link['url'])) ?>"
                                       <?php if ($shortcut): ?>
                                           data-area-shortcut="<?= e($shortcut) ?>"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="right"
                                           data-bs-trigger="hover"
                                           title="<?= e('Ir a ' . $link['label'] . ' (' . $shortcut . ')') ?>"
                                       <?php endif; ?>>
                                        <span class="feather"><?= \App\Helpers\SidebarHelper::icon($link['icon'] ?? '') ?></span>
                                        <span class="nav-label"><?= e($link['label']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="sidebar-bottom">
            <!-- Theme Toggle -->
            <div class="theme-toggle" @click="toggleTheme()" :title="theme === 'dark' ? 'Cambiar a Modo Día (Colores Normales)' : 'Cambiar a Modo Oscuro'">
                <span class="theme-toggle-icon" x-text="theme === 'dark' ? '🌙' : '☀️'"></span>
                <div class="theme-toggle-track" :class="{ active: theme === 'dark' }">
                    <div class="theme-toggle-thumb"></div>
                </div>
                <span class="toggle-label" style="flex:1;" x-text="theme === 'dark' ? 'Modo Oscuro' : 'Modo Día'">Modo Día</span>
            </div>

            <?php if ($user_name): ?>
                <div class="sidebar-user">
                    <span class="feather"><?= \App\Helpers\SidebarHelper::icon('user') ?></span>
                    <span class="nav-label"><?= e($user_name) ?></span>
                </div>
            <?php endif; ?>
            <div class="sidebar-logout">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <span class="feather"><?= \App\Helpers\SidebarHelper::icon('log-out') ?></span>
                            <span class="nav-label">Cerrar Sesión</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
