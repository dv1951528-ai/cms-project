<?php
// Incluir archivos necesarios
include 'config/db_connect.php';

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Obtener posts
    $stmt = $pdo->prepare("
        SELECT p.id, p.titulo, p.contenido, p.fecha_creacion, p.imagen_url, p.author_id,
               iv.thumbnail_path, iv.mobile_path, iv.tablet_path, iv.desktop_path,
               COALESCE(SUM(pa.views), 0) as total_views,
               u.username as author_name, u.full_name
        FROM posts p
        LEFT JOIN image_versions iv ON p.id = iv.post_id
        LEFT JOIN post_analytics pa ON p.id = pa.post_id
        LEFT JOIN users u ON p.author_id = u.id
        WHERE p.estado = 'publicado'
        GROUP BY p.id
        ORDER BY p.fecha_creacion DESC
    ");

    $stmt->execute();
    $posts = $stmt->fetchAll();

} catch (PDOException $e) {
    $posts = [];
    error_log("Error loading posts: " . $e->getMessage());
}

// Función para tiempo relativo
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

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiCMS - Inicio</title>
    <link rel="stylesheet" href="css/variables.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
</head>

<body>
    <?php include 'components/header.php'; ?>

    <div class="fb-container">
        <aside class="fb-sidebar-left">
            <nav class="sidebar-nav">
                <a href="index.php" class="sidebar-nav-item">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M9.005 16.545a2.997 2.997 0 0 1 2.997-2.997A2.997 2.997 0 0 1 15 16.545V22h7V11.543L12 2 2 11.543V22h7.005z" />
                        </svg>
                    </div>
                    <span>Inicio</span>
                </a>
                <a href="admin/dashboard.php" class="sidebar-nav-item">
                    <div class="nav-icon">⚙️</div>
                    <span>Administración</span>
                </a>
                <a href="admin/analytics.php" class="sidebar-nav-item">
                    <div class="nav-icon">📊</div>
                    <span>Estadísticas</span>
                </a>
                <a href="admin/crear_post.php" class="sidebar-nav-item">
                    <div class="nav-icon">✏️</div>
                    <span>Crear publicación</span>
                </a>
                <hr style="margin: 8px 0;">
                <a href="admin/manage_users.php" class="sidebar-nav-item">
                    <div class="nav-icon">👥</div>
                    <span>Usuarios</span>
                </a>
                <a href="admin/social_settings.php" class="sidebar-nav-item">
                    <div class="nav-icon">🌐</div>
                    <span>Redes Sociales</span>
                </a>
            </nav>
        </aside>

        <main class="fb-feed">
            <!-- Stories Section -->
            <div class="stories-section">
                <div class="stories-container">
                    <!-- Create Story Button -->
                    <div class="story-card create-story">
                        <div class="story-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="create-story-icon">+</div>
                        </div>
                        <div class="story-name">Crear historia</div>
                    </div>

                    <!-- Sample Stories -->
                    <div class="story-card">
                        <div class="story-avatar-ring">
                            <div class="story-avatar"></div>
                        </div>
                        <div class="story-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        </div>
                        <div class="story-name">Admin</div>
                    </div>

                    <div class="story-card">
                        <div class="story-avatar-ring">
                            <div class="story-avatar"></div>
                        </div>
                        <div class="story-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        </div>
                        <div class="story-name">Noticias CMS</div>
                    </div>

                    <div class="story-card">
                        <div class="story-avatar-ring">
                            <div class="story-avatar"></div>
                        </div>
                        <div class="story-image" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        </div>
                        <div class="story-name">Tecnología</div>
                    </div>

                    <div class="story-card">
                        <div class="story-avatar-ring">
                            <div class="story-avatar"></div>
                        </div>
                        <div class="story-image" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        </div>
                        <div class="story-name">Diseño</div>
                    </div>
                </div>
            </div>

            <div class="post-composer">
                <div class="composer-top">
                    <div class="composer-avatar"></div>
                    <div class="composer-input" onclick="window.location.href='admin/crear_post.php'">
                        ¿Qué estás pensando?
                    </div>
                </div>
                <div class="composer-actions">
                    <button class="composer-btn">
                        <span style="color: #f02849;">📷</span>
                        <span>Foto/Video</span>
                    </button>
                    <button class="composer-btn">
                        <span style="color: #f7b928;">😊</span>
                        <span>Sentimiento</span>
                    </button>
                </div>
            </div>

            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <div class="post-header">
                            <div class="post-avatar"></div>
                            <div class="post-info">
                                <a href="post.php?id=<?= $post->id ?>" class="post-author">
                                    <?= htmlspecialchars($post->full_name ?? $post->author_name ?? 'Usuario') ?>
                                </a>
                                <div class="post-meta">
                                    <?= timeAgo($post->fecha_creacion) ?> · 🌎
                                </div>
                            </div>
                            <div class="post-options">⋯</div>
                        </div>

                        <div class="post-content">
                            <strong><?= htmlspecialchars($post->titulo) ?></strong>
                            <br><br>
                            <?= nl2br(htmlspecialchars($post->contenido)) ?>
                        </div>

                        <?php if (!empty($post->imagen_url)): ?>
                            <div class="post-image-container">
                                <?php
                                    // Mostrar imagen directamente
                                    echo '<img src="' . htmlspecialchars($post->imagen_url) . '" alt="' . htmlspecialchars($post->titulo) . '">';
                                ?>
                            </div>
                        <?php endif; ?>

                        <div class="post-stats">
                            <div class="post-stats-left">
                                👍 <?= number_format($post->total_views) ?> vistas
                            </div>
                            <div class="post-stats-right">
                                <a href="post.php?id=<?= $post->id ?>">Ver detalles</a>
                            </div>
                        </div>

                        <div class="post-actions">
                            <button class="post-action-btn" onclick="likePost(<?= $post->id ?>)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3">
                                    </path>
                                </svg>
                                <span>Me gusta</span>
                            </button>
                            <button class="post-action-btn" onclick="showCommentForm(<?= $post->id ?>)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span>Comentar</span>
                            </button>
                            <button class="post-action-btn" onclick="sharePost(<?= $post->id ?>)">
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
                <div style="background: var(--fb-surface); padding: 40px; text-align: center; border-radius: 8px;">
                    <p style="color: var(--fb-text-secondary); font-size: 17px;">
                        No hay publicaciones aún. ¡Sé el primero en publicar!
                    </p>
                </div>
            <?php endif; ?>
        </main>

        <aside class="fb-sidebar-right">
            <div class="sidebar-section">
                <h3 class="sidebar-title">Contactos</h3>
                <div class="contact-item">
                    <div class="contact-avatar">
                        <div class="online-indicator"></div>
                    </div>
                    <span>Admin</span>
                </div>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-title">Enlaces</h3>
                <a href="admin/dashboard.php" class="sidebar-nav-item" style="font-size: 14px;">
                    Panel de Administración
                </a>
                <a href="admin/crear_post.php" class="sidebar-nav-item" style="font-size: 14px;">
                    Crear Nueva Publicación
                </a>
            </div>
        </aside>
    </div>

    <script>
        function likePost(postId) {
            const btn = event.target.closest('.post-action-btn');
            const statsDiv = btn.closest('article').querySelector('.post-stats-left');

            fetch('admin/api/like_post.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'post_id=' + postId + '&reaction_type=like'
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        if (data.action === 'added') {
                            btn.classList.add('liked');
                            btn.style.color = 'var(--fb-blue)';
                        } else {
                            btn.classList.remove('liked');
                            btn.style.color = '';
                        }
                        statsDiv.innerHTML = '👍 ' + data.total_likes + ' reacciones';
                    }
                });
        }

        function showCommentForm(postId) {
            const article = event.target.closest('article');
            let commentsSection = article.querySelector('.comments-section');

            if (!commentsSection) {
                commentsSection = document.createElement('div');
                commentsSection.className = 'comments-section';
                commentsSection.innerHTML = `
                    <div class="comment-form" style="padding: 12px 16px; border-top: 1px solid var(--fb-border);">
                        <div style="display: flex; gap: 12px; align-items: flex-start;">
                            <div class="comment-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: var(--fb-elevated); flex-shrink: 0;"></div>
                            <div style="flex: 1;">
                                <textarea id="comment-input-${postId}" placeholder="Escribe un comentario..." style="width: 100%; min-height: 40px; max-height: 120px; padding: 8px 12px; background: var(--fb-elevated); border: none; border-radius: 18px; color: var(--fb-text-primary); font-size: 15px; font-family: inherit; resize: none;" onkeypress="if(event.keyCode===13 && !event.shiftKey){event.preventDefault(); addComment(${postId});}"></textarea>
                                <div style="margin-top: 8px; display: flex; gap: 8px; justify-content: flex-end;">
                                    <button onclick="addComment(${postId})" class="btn-primary" style="padding: 6px 16px; font-size: 13px;">Publicar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="comments-list-${postId}" class="comments-list" style="padding: 12px 16px;"></div>
                `;
                article.appendChild(commentsSection);
                loadComments(postId);
            }

            document.getElementById('comment-input-' + postId).focus();
        }

        function loadComments(postId) {
            fetch('admin/api/get_comments.php?post_id=' + postId)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        const commentsList = document.getElementById('comments-list-' + postId);
                        if (data.comments.length > 0) {
                            commentsList.innerHTML = data.comments.map(comment => `
                            <div class="comment" style="margin-bottom: 12px;">
                                <div style="display: flex; gap: 8px;">
                                    <div class="comment-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: var(--fb-elevated); flex-shrink: 0;"></div>
                                    <div>
                                        <div style="background: var(--fb-elevated); border-radius: 18px; padding: 8px 12px; display: inline-block; max-width: 100%;">
                                            <div style="font-weight: 600; font-size: 13px; margin-bottom: 2px;">${escape Html(comment.author_name)}</div >
                            <div style="font-size: 15px;">${escapeHtml(comment.content)}</div>
                                        </div >
                            <div style="font-size: 12px; color: var(--fb-text-secondary); margin-top: 4px; padding-left: 12px;">
                                ${comment.time_ago}
                            </div>
                                    </div >
                                </div >
                            </div >
                        `).join('');
                    }
                }
            });
        }

        function addComment(postId) {
            const textarea = document.getElementById('comment-input-' + postId);
            const content = textarea.value.trim();

            if (!content) {
                alert('Escribe un comentario primero');
                return;
            }

            fetch('admin/api/add_comment.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'post_id=' + postId + '&content=' + encodeURIComponent(content)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    textarea.value = '';
                    loadComments(postId);
                } else {
                    alert(data.message || 'Error al agregar comentario');
                }
            });
        }

        function sharePost(postId) {
            fetch('admin/api/share_post.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'post_id=' + postId
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    navigator.clipboard.writeText(data.share_url).then(() => {
                        alert('Link copiado al portapapeles:\\n' + data.share_url);
                    }).catch(() => {
                        prompt('Copia este link:', data.share_url);
                    });
                }
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>

</html>
<!-- JavaScript Files -->
<script src="js/avatar-generator.js"></script>
<script src="js/main.js"></script>