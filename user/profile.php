<?php
// user/profile.php - Perfil de usuario tipo Facebook
session_start();
require_once '../config/db_connect.php';

// Obtener ID del usuario a mostrar
$profile_user_id = $_GET['id'] ?? $_SESSION['user_id'] ?? null;

if (!$profile_user_id) {
    header('Location: ../admin/login.php');
    exit;
}

$is_own_profile = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $profile_user_id;

try {
    // Obtener datos del usuario
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $profile_user_id]);
    $profile_user = $stmt->fetch();

    if (!$profile_user) {
        header('Location: ../index.php');
        exit;
    }

    // Obtener posts del usuario
    $stmt = $pdo->prepare("
        SELECT p.*, 
               COALESCE(SUM(pa.views), 0) as total_views,
               COUNT(DISTINCT c.id) as comments_count,
               COUNT(DISTINCT pr.id) as reactions_count
        FROM posts p
        LEFT JOIN post_analytics pa ON p.id = pa.post_id
        LEFT JOIN comments c ON p.id = c.post_id
        LEFT JOIN post_reactions pr ON p.id = pr.post_id
        WHERE p.author_id = :author_id
        GROUP BY p.id
        ORDER BY p.fecha_creacion DESC
        LIMIT 20
    ");
    $stmt->execute(['author_id' => $profile_user_id]);
    $user_posts = $stmt->fetchAll();

    // Contar amigos
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as friends_count 
        FROM friendships 
        WHERE (user_id = :user_id OR friend_id = :user_id) 
        AND status = 'accepted'
    ");
    $stmt->execute(['user_id' => $profile_user_id]);
    $friends_count = $stmt->fetch()->friends_count ?? 0;

    // Contar posts
    $stmt = $pdo->prepare("SELECT COUNT(*) as posts_count FROM posts WHERE author_id = :author_id");
    $stmt->execute(['author_id' => $profile_user_id]);
    $posts_count = $stmt->fetch()->posts_count ?? 0;

} catch (PDOException $e) {
    error_log("Profile error: " . $e->getMessage());
    $user_posts = [];
    $friends_count = $posts_count = 0;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile_user->full_name ?? $profile_user->username) ?> - MiCMS</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/profile.css">
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="profile-container">
        <!-- Cover Photo & Avatar -->
        <div class="profile-header">
            <div class="cover-photo" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <!-- Aquí iría la foto de portada -->
            </div>

            <div class="profile-info-section">
                <div class="profile-info-container">
                    <div class="profile-avatar-wrapper">
                        <div class="profile-avatar"
                            style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <span style="font-size: 48px; color: white; font-weight: bold;">
                                <?= strtoupper(substr($profile_user->full_name ?? $profile_user->username, 0, 1)) ?>
                            </span>
                        </div>
                    </div>

                    <div class="profile-info-main">
                        <h1 class="profile-name">
                            <?= htmlspecialchars($profile_user->full_name ?? $profile_user->username) ?></h1>
                        <div class="profile-stats">
                            <span><strong><?= $friends_count ?></strong> amigos</span>
                            <span><strong><?= $posts_count ?></strong> publicaciones</span>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <?php if ($is_own_profile): ?>
                            <a href="edit-profile.php" class="btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                                </svg>
                                Editar perfil
                            </a>
                        <?php else: ?>
                            <button class="btn-primary" onclick="addFriend(<?= $profile_user_id ?>)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" />
                                </svg>
                                Agregar amigo
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Content -->
        <div class="profile-content">
            <!-- Left Sidebar: Info -->
            <aside class="profile-sidebar">
                <div class="profile-card">
                    <h3>Intro</h3>
                    <?php if ($profile_user->bio): ?>
                        <p class="profile-bio"><?= nl2br(htmlspecialchars($profile_user->bio)) ?></p>
                    <?php endif; ?>

                    <div class="profile-details">
                        <?php if ($profile_user->location): ?>
                            <div class="detail-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                </svg>
                                <span>Vive en <strong><?= htmlspecialchars($profile_user->location) ?></strong></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($profile_user->website): ?>
                            <div class="detail-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z" />
                                </svg>
                                <a href="<?= htmlspecialchars($profile_user->website) ?>" target="_blank"
                                    rel="noopener"><?= htmlspecialchars($profile_user->website) ?></a>
                            </div>
                        <?php endif; ?>

                        <div class="detail-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                            </svg>
                            <span>Miembro desde <?= date('F Y', strtotime($profile_user->created_at)) ?></span>
                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h3>Amigos</h3>
                    <p class="text-secondary"><?= $friends_count ?> amigos</p>
                    <!-- Aquí irían los avatares de amigos -->
                </div>
            </aside>

            <!-- Main: Posts -->
            <main class="profile-main">
                <?php if ($is_own_profile): ?>
                    <div class="post-composer">
                        <div class="composer-top">
                            <div class="composer-avatar"></div>
                            <div class="composer-input" onclick="window.location.href='create-post.php'">
                                ¿Qué estás pensando,
                                <?= htmlspecialchars(explode(' ', $profile_user->full_name ?? $profile_user->username)[0]) ?>?
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="profile-posts">
                    <h2>Publicaciones</h2>

                    <?php if (!empty($user_posts)): ?>
                        <?php foreach ($user_posts as $post): ?>
                            <article class="post-card">
                                <div class="post-header">
                                    <div class="post-avatar"></div>
                                    <div class="post-info">
                                        <div class="post-author">
                                            <?= htmlspecialchars($profile_user->full_name ?? $profile_user->username) ?></div>
                                        <div class="post-meta">
                                            <?= date('j M, Y', strtotime($post->fecha_creacion)) ?> · 🌎
                                        </div>
                                    </div>
                                </div>

                                <div class="post-content">
                                    <strong><?= htmlspecialchars($post->titulo) ?></strong><br><br>
                                    <?= nl2br(htmlspecialchars($post->contenido)) ?>
                                </div>

                                <?php if ($post->imagen_url): ?>
                                    <div class="post-image-container">
                                        <img src="<?= htmlspecialchars($post->imagen_url) ?>"
                                            alt="<?= htmlspecialchars($post->titulo) ?>">
                                    </div>
                                <?php endif; ?>

                                <div class="post-stats">
                                    <div class="post-stats-left">
                                        👍 <?= number_format($post->reactions_count) ?> reacciones
                                    </div>
                                    <div class="post-stats-right">
                                        <?= $post->comments_count ?> comentarios · <?= number_format($post->total_views) ?>
                                        vistas
                                    </div>
                                </div>

                                <div class="post-actions">
                                    <button class="post-action-btn">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path
                                                d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3">
                                            </path>
                                        </svg>
                                        <span>Me gusta</span>
                                    </button>
                                    <button class="post-action-btn">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                        <span>Comentar</span>
                                    </button>
                                    <button class="post-action-btn">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <circle cx="18" cy="5" r="3"></circle>
                                            <circle cx="6" cy="12" r="3"></circle>
                                            <circle cx="18" cy="19" r="3"></circle>
                                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                                        </svg>
                                        <span>Compartir</span>
                                    </button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p><?= $is_own_profile ? 'Aún no has publicado nada' : htmlspecialchars($profile_user->full_name) . ' aún no ha publicado nada' ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <script src="../js/avatar-generator.js"></script>
    <script src="../js/main.js"></script>
    <script>
        function addFriend(userId) {
            // Placeholder for add friend functionality
            alert('Solicitud de amistad enviada (funcionalidad en desarrollo)');
        }
    </script>
</body>

</html>