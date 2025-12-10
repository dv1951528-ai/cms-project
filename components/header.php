<?php
// components/header.php
// Header global reutilizable para todo el sitio

// Detectar BASE_URL dinámicamente para que funcione en cualquier carpeta
$base_url = '';  // Para servidor PHP en la raíz del proyecto

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_user = null;
$is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;

if ($is_logged_in) {
    // Obtener datos del usuario actual
    require_once __DIR__ . '/../config/db_connect.php';
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $current_user = $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching user: " . $e->getMessage());
    }

    // Obtener cantidad de notificaciones no leídas
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = :user_id AND is_read = FALSE");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $notifications_count = $stmt->fetch()->unread_count ?? 0;
    } catch (PDOException $e) {
        $notifications_count = 0;
    }
}

// Determinar la página actual
$current_page = basename($_SERVER['PHP_SELF']);
?>

<header class="fb-header-global">
    <div class="header-container">
        <!-- Left Section: Logo + Search -->
        <div class="header-left">
            <a href="<?= $is_logged_in ? '/cms-project/index.php' : '/cms-project/admin/login.php' ?>" class="logo">
                <h1>MiCMS</h1>
            </a>

            <div class="search-bar">
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
                </svg>
                <input type="search" placeholder="Buscar en MiCMS" id="global-search">
            </div>
        </div>

        <!-- Center Section: Main Navigation -->
        <?php if ($is_logged_in): ?>
            <nav class="header-center">
                <a href="<?= $base_url ?>/index.php" class="nav-item <?= $current_page === 'index.php' ? 'active' : '' ?>">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M9.005 16.545a2.997 2.997 0 0 1 2.997-2.997A2.997 2.997 0 0 1 15 16.545V22h7V11.543L12 2 2 11.543V22h7.005z" />
                    </svg>
                    <span class="nav-label">Inicio</span>
                </a>

                <a href="<?= $base_url ?>/user/friends.php"
                    class="nav-item <?= strpos($current_page, 'friends') !== false ? 'active' : '' ?>">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 12.75c1.63 0 3.07.39 4.24.9 1.08.48 1.76 1.56 1.76 2.73V18H6v-1.61c0-1.18.68-2.26 1.76-2.73 1.17-.52 2.61-.91 4.24-.91zM4 13c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm1.13 1.1c-.37-.06-.74-.1-1.13-.1-.99 0-1.93.21-2.78.58A2.01 2.01 0 0 0 0 16.43V18h4.5v-1.61c0-.83.23-1.61.63-2.29zM20 13c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm4 3.43c0-.81-.48-1.53-1.22-1.85A6.95 6.95 0 0 0 20 14c-.39 0-.76.04-1.13.1.4.68.63 1.46.63 2.29V18H24v-1.57zM12 6c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3z" />
                    </svg>
                    <span class="nav-label">Amigos</span>
                </a>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?= $base_url ?>/admin/dashboard.php"
                        class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'admin') !== false ? 'active' : '' ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span class="nav-label">Admin</span>
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <!-- Right Section: Actions + User Menu -->
        <div class="header-right">
            <?php if ($is_logged_in): ?>
                <!-- Create Button -->
                <button class="icon-btn" onclick="window.location.href='<?= $base_url ?>/user/create-post.php'"
                    title="Crear publicación">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 4c-4.41 0-8 3.59-8 8s3.59 8 8 8 8-3.59 8-8-3.59-8-8-8zm4 9h-3v3c0 .55-.45 1-1 1s-1-.45-1-1v-3H8c-.55 0-1-.45-1-1s.45-1 1-1h3V8c0-.55.45-1 1-1s1 .45 1 1v3h3c.55 0 1 .45 1 1s-.45 1-1 1z" />
                    </svg>
                </button>

                <!-- Notifications -->
                <button class="icon-btn notifications-btn" onclick="toggleNotifications()" title="Notificaciones">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z" />
                    </svg>
                    <?php if ($notifications_count > 0): ?>
                        <span class="badge"><?= $notifications_count > 99 ? '99+' : $notifications_count ?></span>
                    <?php endif; ?>
                </button>

                <!-- User Menu -->
                <div class="user-menu-wrapper">
                    <button class="user-menu-btn" onclick="toggleUserMenu()">
                        <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 13px;">
                            <?= strtoupper(substr($current_user->full_name ?? $current_user->username, 0, 1)) ?>
                        </div>
                        <svg class="dropdown-arrow" width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 10l5 5 5-5z" />
                        </svg>
                    </button>

                    <div class="user-dropdown" id="userDropdown" style="display: none;">
                        <div class="dropdown-header">
                            <div class="user-info-dropdown">
                                <div class="avatar-circle" style="width: 40px; height: 40px; font-size: 16px;">
                                    <?= strtoupper(substr($current_user->full_name ?? $current_user->username, 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="user-name">
                                        <?= htmlspecialchars($current_user->full_name ?? $current_user->username) ?>
                                    </div>
                                    <div class="user-role"><?= htmlspecialchars($current_user->role) ?></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <a href="<?= $base_url ?>/user/profile.php?id=<?= $current_user->id ?>" class="dropdown-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                            </svg>
                            Ver perfil
                        </a>
                        <a href="<?= $base_url ?>/user/edit-profile.php" class="dropdown-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                            </svg>
                            Editar perfil
                        </a>
                        <a href="<?= $base_url ?>/user/settings.php" class="dropdown-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z" />
                            </svg>
                            Configuración
                        </a>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <hr>
                            <a href="<?= $base_url ?>/admin/dashboard.php" class="dropdown-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                Panel Admin
                            </a>
                        <?php endif; ?>
                        <hr>
                        <a href="<?= $base_url ?>/admin/login.php?logout=true" class="dropdown-item text-error">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z" />
                            </svg>
                            Cerrar sesión
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= $base_url ?>/admin/login.php" class="btn-primary">Iniciar Sesión</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notifications Dropdown (Hidden by default) -->
    <?php if ($is_logged_in): ?>
        <div class="notifications-dropdown" id="notificationsDropdown" style="display: none;">
            <div class="dropdown-header">
                <h3>Notificaciones</h3>
                <?php if ($notifications_count > 0): ?>
                    <button class="text-link" onclick="markAllAsRead()">Marcar todo como leído</button>
                <?php endif; ?>
            </div>
            <div class="notifications-list" id="notificationsList">
                <div class="loading">Cargando...</div>
            </div>
        </div>
    <?php endif; ?>
</header>

<script>
    // Toggle User Menu
    function toggleUserMenu() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }

    // Toggle Notifications
    function toggleNotifications() {
        const dropdown = document.getElementById('notificationsDropdown');
        const isVisible = dropdown.style.display !== 'none';
        dropdown.style.display = isVisible ? 'none' : 'block';

        if (!isVisible) {
            loadNotifications();
        }
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.user-menu-wrapper')) {
            document.getElementById('userDropdown').style.display = 'none';
        }
        if (!e.target.closest('.notifications-btn') && !e.target.closest('.notifications-dropdown')) {
            document.getElementById('notificationsDropdown').style.display = 'none';
        }
    });

    // Load Notifications (placeholder)
    function loadNotifications() {
        const list = document.getElementById('notificationsList');
        list.innerHTML = '<div style="padding: 20px; text-align: center; color: var(--fb-text-secondary);">No tienes notificaciones nuevas</div>';
    }

    // Mark all as read (placeholder)
    function markAllAsRead() {
        console.log('Mark all as read');
    }
</script>