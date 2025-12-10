<?php
// Admin Dashboard Mejorado - Facebook Style
include 'auth_check.php';
include '../config/db_connect.php';

// Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

try {
    // Estadísticas principales
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $total_users = $stmt->fetch()->total;

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM posts");
    $total_posts = $stmt->fetch()->total;

    $stmt = $pdo->query("SELECT SUM(views) as total FROM post_analytics");
    $total_views = $stmt->fetch()->total ?? 0;

    $stmt = $pdo->query("SELECT COUNT(*) as total FROM comments");
    $total_comments = $stmt->fetch()->total;

    // Posts recientes
    $stmt = $pdo->prepare("
        SELECT p.*, u.username, u.full_name,
               COALESCE(SUM(pa.views), 0) as views,
               COUNT(DISTINCT c.id) as comments_count
        FROM posts p
        LEFT JOIN users u ON p.author_id = u.id
        LEFT JOIN post_analytics pa ON p.id = pa.post_id
        LEFT JOIN comments c ON p.id = c.post_id
        GROUP BY p.id
        ORDER BY p.fecha_creacion DESC
        LIMIT 10
    ");
    $stmt->execute();
    $recent_posts = $stmt->fetchAll();

    // Usuarios más activos
    $stmt = $pdo->prepare("
        SELECT u.id, u.username, u.full_name, u.role,
               COUNT(DISTINCT p.id) as posts_count,
               COALESCE(SUM(pa.views), 0) as total_views
        FROM users u
        LEFT JOIN posts p ON u.id = p.author_id
        LEFT JOIN post_analytics pa ON p.id = pa.post_id
        GROUP BY u.id
        ORDER BY posts_count DESC, total_views DESC
        LIMIT 5
    ");
    $stmt->execute();
    $top_users = $stmt->fetchAll();

    // Actividad reciente
    $stmt = $pdo->prepare("
        SELECT 'post' as type, p.id, p.titulo as title, p.fecha_creacion as date, u.full_name as user
        FROM posts p
        JOIN users u ON p.author_id = u.id
        UNION ALL
        SELECT 'comment' as type, c.id, SUBSTRING(c.content, 1, 50) as title, c.created_at as date, u.full_name as user
        FROM comments c
        LEFT JOIN users u ON c.user_id = u.id
        ORDER BY date DESC
        LIMIT 10
    ");
    $stmt->execute();
    $recent_activity = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $total_users = $total_posts = $total_views = $total_comments = 0;
    $recent_posts = $top_users = $recent_activity = [];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MiCMS</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body class="admin-body">
    <?php include '../components/header.php'; ?>

    <div class="admin-container">
        <!-- Sidebar Admin -->
        <aside class="admin-sidebar">
            <div class="sidebar-section">
                <h3 class="sidebar-title">Panel</h3>
                <nav class="admin-nav">
                    <a href="dashboard.php" class="admin-nav-item active">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        Dashboard
                    </a>
                    <a href="crear_post.php" class="admin-nav-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                        </svg>
                        Crear Post
                    </a>
                    <a href="manage_users.php" class="admin-nav-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                        Usuarios
                    </a>
                    <a href="analytics.php" class="admin-nav-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
                        </svg>
                        Estadísticas
                    </a>
                    <a href="social_settings.php" class="admin-nav-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
                        </svg>
                        Redes Sociales
                    </a>
                </nav>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-title">Acciones Rápidas</h3>
                <button class="btn-admin-primary" onclick="window.location.href='crear_post.php'">
                    ➕ Nueva Publicación
                </button>
                <button class="btn-admin-secondary" onclick="window.location.href='manage_users.php?action=create'">
                    👤 Nuevo Usuario
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header-section">
                <div>
                    <h1>Dashboard</h1>
                    <p class="text-secondary">Bienvenido, <?= htmlspecialchars($_SESSION['username']) ?></p>
                </div>
                <div class="admin-header-actions">
                    <button class="btn-outline" onclick="window.location.href='../index.php'">
                        Ver Sitio
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?= number_format($total_users) ?></div>
                        <div class="stat-label">Usuarios</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                            <path
                                d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?= number_format($total_posts) ?></div>
                        <div class="stat-label">Publicaciones</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                            <path
                                d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?= number_format($total_views) ?></div>
                        <div class="stat-label">Vistas Totales</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?= number_format($total_comments) ?></div>
                        <div class="stat-label">Comentarios</div>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="admin-content-grid">
                <!-- Recent Posts -->
                <div class="admin-card">
                    <div class="card-header">
                        <h2>Publicaciones Recientes</h2>
                        <a href="crear_post.php" class="text-link">Ver todas →</a>
                    </div>
                    <div class="card-content">
                        <div class="posts-list">
                            <?php if (!empty($recent_posts)): ?>
                                <?php foreach ($recent_posts as $post): ?>
                                    <div class="list-item">
                                        <div class="list-item-content">
                                            <div class="list-item-title"><?= htmlspecialchars($post->titulo) ?></div>
                                            <div class="list-item-meta">
                                                Por <?= htmlspecialchars($post->full_name ?? $post->username) ?> •
                                                <?= number_format($post->views) ?> vistas •
                                                <?= $post->comments_count ?> comentarios
                                            </div>
                                        </div>
                                        <div class="list-item-actions">
                                            <a href="editar_post.php?id=<?= $post->id ?>" class="btn-sm">Editar</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-secondary">No hay publicaciones aún</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Top Users -->
                <div class="admin-card">
                    <div class="card-header">
                        <h2>Usuarios Destacados</h2>
                        <a href="manage_users.php" class="text-link">Ver todos →</a>
                    </div>
                    <div class="card-content">
                        <?php if (!empty($top_users)): ?>
                            <?php foreach ($top_users as $user): ?>
                                <div class="user-item">
                                    <div class="avatar-circle" style="width: 40px; height: 40px; font-size: 16px;">
                                        <?= strtoupper(substr($user->full_name ?? $user->username, 0, 1)) ?>
                                    </div>
                                    <div class="user-info">
                                        <div class="user-name"><?= htmlspecialchars($user->full_name ?? $user->username) ?>
                                        </div>
                                        <div class="user-stats">
                                            <?= $user->posts_count ?> posts • <?= number_format($user->total_views) ?> vistas
                                        </div>
                                    </div>
                                    <span class="role-badge role-<?= $user->role ?>"><?= $user->role ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-secondary">No hay usuarios</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="admin-card">
                <div class="card-header">
                    <h2>Actividad Reciente</h2>
                </div>
                <div class="card-content">
                    <div class="activity-list">
                        <?php if (!empty($recent_activity)): ?>
                            <?php foreach ($recent_activity as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <?= $activity->type === 'post' ? '📝' : '💬' ?>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-text">
                                            <strong><?= htmlspecialchars($activity->user) ?></strong>
                                            <?= $activity->type === 'post' ? 'publicó' : 'comentó' ?>
                                            "<?= htmlspecialchars($activity->title) ?>"
                                        </div>
                                        <div class="activity-time"><?= timeAgo($activity->date) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-secondary">No hay actividad reciente</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/avatar-generator.js"></script>
    <script src="../js/main.js"></script>
</body>

</html>

<?php
function timeAgo($timestamp)
{
    $diff = time() - strtotime($timestamp);
    if ($diff < 60)
        return 'Justo ahora';
    if ($diff < 3600)
        return floor($diff / 60) . ' min';
    if ($diff < 86400)
        return floor($diff / 3600) . ' h';
    if ($diff < 604800)
        return floor($diff / 86400) . ' d';
    return date('j M', strtotime($timestamp));
}
?>