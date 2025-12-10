<?php
// admin/crear_post.php - ACTUALIZADO
include 'auth_check.php';
include '../config/db_connect.php';

$mensaje = "";
$titulo = '';
$contenido = '';
$estado = 'publicado';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $estado = $_POST['estado'] ?? 'publicado';
    $author_id = getCurrentUserId();

    if (empty($titulo) || empty($contenido)) {
        $mensaje = "<p class='error-message'>El título y el contenido son obligatorios.</p>";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO posts (titulo, contenido, estado, author_id, fecha_creacion)
                VALUES (:titulo, :contenido, :estado, :author_id, NOW())
            ");

            $stmt->execute([
                'titulo' => $titulo,
                'contenido' => $contenido,
                'estado' => $estado,
                'author_id' => $author_id
            ]);

            $mensaje = "<p class='success-message'>✅ ¡Entrada creada exitosamente! <a href='dashboard.php'>Volver al Dashboard</a></p>";
            $titulo = '';
            $contenido = '';

        } catch (PDOException $e) {
            $mensaje = "<p class='error-message'>Error al guardar: " . $e->getMessage() . "</p>";
        }
    }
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
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .crear-post-container {
            max-width: 800px;
            margin: 32px auto;
            padding: 0 16px;
        }

        .admin-card {
            background: var(--fb-bg-secondary);
            border: 1px solid var(--fb-border-light);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--fb-border-light);
        }

        .card-header h2 {
            margin: 0;
            font-size: 24px;
            color: var(--fb-text-primary);
        }

        .card-content {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--fb-text-primary);
            font-weight: 600;
            font-size: 15px;
        }

        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            background: var(--fb-bg-elevated);
            border: 1px solid var(--fb-border-light);
            border-radius: 8px;
            color: var(--fb-text-primary);
            font-size: 15px;
            font-family: inherit;
            transition: all 0.2s;
        }

        .form-group textarea {
            min-height: 200px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--fb-blue-primary);
            box-shadow: 0 0 0 3px rgba(35, 116, 225, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn-primary {
            padding: 12px 24px;
            background: var(--fb-blue-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: var(--fb-blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(35, 116, 225, 0.3);
        }

        .btn-secondary {
            padding: 12px 24px;
            background: var(--fb-bg-elevated);
            color: var(--fb-text-primary);
            border: 1px solid var(--fb-border-light);
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: var(--fb-bg-hover);
        }

        .success-message {
            background: rgba(49, 162, 76, 0.15);
            border: 1px solid rgba(49, 162, 76, 0.3);
            color: #4caf50;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message {
            background: rgba(237, 73, 86, 0.15);
            border: 1px solid rgba(237, 73, 86, 0.3);
            color: #ff6b7a;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .preview-card {
            background: var(--fb-bg-primary);
            padding: 20px;
            border-radius: 8px;
            margin-top: 16px;
        }

        .preview-title {
            font-size: 13px;
            color: var(--fb-text-secondary);
            margin-bottom: 12px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .preview-content {
            background: var(--fb-bg-secondary);
            border: 1px solid var(--fb-border-light);
            border-radius: 8px;
            padding: 16px;
        }

        .preview-content h3 {
            margin: 0 0 8px 0;
            color: var(--fb-text-primary);
        }

        .preview-content p {
            margin: 0;
            color: var(--fb-text-secondary);
            white-space: pre-wrap;
        }
    </style>
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="crear-post-container">
        <div class="admin-card">
            <div class="card-header">
                <h2>✍️ Crear Nueva Publicación</h2>
            </div>

            <div class="card-content">
                <?= $mensaje ?>

                <form method="POST" action="crear_post.php">
                    <div class="form-group">
                        <label for="titulo">Título</label>
                        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($titulo) ?>"
                            placeholder="Escribe un título atractivo..." required>
                    </div>

                    <div class="form-group">
                        <label for="contenido">Contenido</label>
                        <textarea id="contenido" name="contenido" placeholder="¿Qué quieres compartir?"
                            required><?= htmlspecialchars($contenido) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado">
                            <option value="publicado" <?= $estado == 'publicado' ? 'selected' : '' ?>>🌎 Publicado</option>
                            <option value="borrador" <?= $estado == 'borrador' ? 'selected' : '' ?>>📝 Borrador</option>
                        </select>
                    </div>

                    <div class="preview-card">
                        <div class="preview-title">Vista Previa</div>
                        <div class="preview-content">
                            <h3 id="preview-titulo">Tu título aquí...</h3>
                            <p id="preview-contenido">Tu contenido aquí...</p>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="dashboard.php" class="btn-secondary">Cancelar</a>
                        <button type="submit" class="btn-primary">Publicar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Live preview
        const tituloInput = document.getElementById('titulo');
        const contenidoInput = document.getElementById('contenido');
        const previewTitulo = document.getElementById('preview-titulo');
        const previewContenido = document.getElementById('preview-contenido');

        tituloInput.addEventListener('input', function () {
            previewTitulo.textContent = this.value || 'Tu título aquí...';
        });

        contenidoInput.addEventListener('input', function () {
            previewContenido.textContent = this.value || 'Tu contenido aquí...';
        });
    </script>
</body>

</html>