<?php
// user/create-post.php - Crear publicación desde perfil de usuario
session_start();
require_once '../config/db_connect.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../admin/login.php');
    exit;
}

$success_message = '';
$error_message = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $privacy = $_POST['privacy'] ?? 'public';
    $author_id = $_SESSION['user_id'];

    if (!empty($titulo) && !empty($contenido)) {
        try {
            // Insertar post
            $stmt = $pdo->prepare("
                INSERT INTO posts (author_id, titulo, contenido, estado, privacy, fecha_creacion)
                VALUES (:author_id, :titulo, :contenido, 'publicado', :privacy, NOW())
            ");

            $stmt->execute([
                'author_id' => $author_id,
                'titulo' => $titulo,
                'contenido' => $contenido,
                'privacy' => $privacy
            ]);

            $success_message = '¡Publicación creada exitosamente!';

            // Redirigir al perfil después de 2 segundos
            header("refresh:2;url=profile.php?id=" . $author_id);

        } catch (PDOException $e) {
            $error_message = 'Error al crear la publicación: ' . $e->getMessage();
            error_log("Create post error: " . $e->getMessage());
        }
    } else {
        $error_message = 'Por favor completa todos los campos';
    }
}

// Obtener datos del usuario
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $current_user = $stmt->fetch();
} catch (PDOException $e) {
    error_log("User fetch error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Publicación - MiCMS</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/profile.css">
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="container" style="max-width: 680px; margin: 32px auto; padding: 0 16px;">
        <div class="admin-card">
            <div class="card-header">
                <h2>Crear Publicación</h2>
            </div>

            <div class="card-content">
                <?php if ($success_message): ?>
                    <div class="success-message" style="margin-bottom: 16px;">
                        <?= htmlspecialchars($success_message) ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="error-message" style="margin-bottom: 16px;">
                        <?= htmlspecialchars($error_message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="create-post.php">
                    <div style="margin-bottom: 16px;">
                        <label for="titulo">Título</label>
                        <input type="text" id="titulo" name="titulo" required placeholder="¿Qué estás pensando?"
                            style="margin-top: 8px;">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="contenido">Contenido</label>
                        <textarea id="contenido" name="contenido" required placeholder="Escribe algo..."
                            style="margin-top: 8px; min-height: 200px;"></textarea>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label for="privacy">Privacidad</label>
                        <select id="privacy" name="privacy" style="margin-top: 8px;">
                            <option value="public">🌎 Público</option>
                            <option value="friends">👥 Amigos</option>
                            <option value="private">🔒 Solo yo</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" class="btn-secondary" onclick="window.history.back()">
                            Cancelar
                        </button>
                        <button type="submit" class="btn-primary">
                            Publicar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="admin-card" style="margin-top: 24px;">
            <div class="card-header">
                <h3>Vista Previa</h3>
            </div>
            <div class="card-content">
                <article class="post-card">
                    <div class="post-header">
                        <div class="post-avatar">
                            <div class="avatar-circle" style="width: 40px; height: 40px; font-size: 16px;">
                                <?= strtoupper(substr($current_user->full_name ?? $current_user->username, 0, 1)) ?>
                            </div>
                        </div>
                        <div class="post-info">
                            <div class="post-author">
                                <?= htmlspecialchars($current_user->full_name ?? $current_user->username) ?></div>
                            <div class="post-meta">Justo ahora · <span id="privacy-icon">🌎</span></div>
                        </div>
                    </div>

                    <div class="post-content">
                        <strong id="preview-titulo">Tu título aquí...</strong><br><br>
                        <span id="preview-contenido">Tu contenido aquí...</span>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <script src="../js/avatar-generator.js"></script>
    <script src="../js/main.js"></script>
    <script>
        // Live preview
        const tituloInput = document.getElementById('titulo');
        const contenidoInput = document.getElementById('contenido');
        const privacySelect = document.getElementById('privacy');

        const previewTitulo = document.getElementById('preview-titulo');
        const previewContenido = document.getElementById('preview-contenido');
        const privacyIcon = document.getElementById('privacy-icon');

        tituloInput.addEventListener('input', function () {
            previewTitulo.textContent = this.value || 'Tu título aquí...';
        });

        contenidoInput.addEventListener('input', function () {
            previewContenido.textContent = this.value || 'Tu contenido aquí...';
        });

        privacySelect.addEventListener('change', function () {
            const icons = { public: '🌎', friends: '👥', private: '🔒' };
            privacyIcon.textContent = icons[this.value];
        });
    </script>
</body>

</html>