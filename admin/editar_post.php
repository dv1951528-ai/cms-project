<?php
// admin/editar_post.php

// Asegura que el usuario haya iniciado sesión
include 'auth_check.php';
// Conexión a la base de datos
include '../config/db_connect.php';

$mensaje = "";
$post = null; // Inicializa la variable del post
$upload_dir = '../uploads/';

// --- 1. OBTENER EL ID Y CARGAR LOS DATOS INICIALES ---
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        // MODIFICACIÓN: Incluir 'imagen_url' en el SELECT
        $stmt = $pdo->prepare("SELECT id, titulo, contenido, estado, imagen_url FROM posts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $post = $stmt->fetch();

        if (!$post) {
            die("Error: Entrada no encontrada.");
        }
    } catch (PDOException $e) {
        die("Error al cargar la entrada: " . $e->getMessage());
    }
} else {
    // Si no hay ID en la URL, redirigir al dashboard
    header('Location: dashboard.php');
    exit;
}

// --- 2. PROCESAR LA ACTUALIZACIÓN DEL FORMULARIO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $post) {
    // Obtener y sanear los datos del POST
    $titulo_nuevo = trim($_POST['titulo'] ?? '');
    $contenido_nuevo = $_POST['contenido'] ?? ''; // Contenido HTML/video
    $estado_nuevo = $_POST['estado'] ?? 'borrador';
    $eliminar_imagen = isset($_POST['eliminar_imagen']);

    $imagen_url = $post->imagen_url; // Mantener la URL existente por defecto
    $update_fields = ['titulo', 'contenido', 'estado'];
    $update_params = [
        'titulo' => $titulo_nuevo,
        'contenido' => $contenido_nuevo,
        'estado' => $estado_nuevo,
        'id' => $post->id
    ];

    // Lógica para ELIMINAR imagen existente
    if ($eliminar_imagen && !empty($post->imagen_url)) {
        // Corrección de ruta: usamos el directorio base para buscar el archivo
        $path_to_delete = '../' . $post->imagen_url;

        if (file_exists($path_to_delete) && !is_dir($path_to_delete)) {
            unlink($path_to_delete); // Elimina el archivo físico
        }

        $imagen_url = null; // Marca la DB para eliminar la referencia
        $update_fields[] = 'imagen_url';
        $update_params['imagen_url'] = $imagen_url;
    }

    // Lógica para SUBIR NUEVA imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['imagen']['tmp_name'];
        $file_extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_extension, $allowed_extensions)) {
            // Eliminar imagen vieja antes de subir la nueva
            if (!empty($post->imagen_url) && file_exists('../' . $post->imagen_url) && !is_dir('../' . $post->imagen_url)) {
                unlink('../' . $post->imagen_url);
            }

            $new_file_name = uniqid() . '.' . $file_extension;
            $dest_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                $imagen_url = 'uploads/' . $new_file_name;
                $update_fields[] = 'imagen_url';
                $update_params['imagen_url'] = $imagen_url;
            } else {
                $mensaje = "<p class='error-message'>Error al mover la imagen subida.</p>";
            }
        } else {
            $mensaje = "<p class='error-message'>Solo se permiten imágenes JPG, JPEG, PNG y GIF.</p>";
        }
    }


    // Validación y Ejecución de la Actualización
    if (empty($titulo_nuevo) || empty($contenido_nuevo)) {
        $mensaje = "<p class='error-message'>El título y el contenido son obligatorios.</p>";
    } else if (!preg_match("/error/", $mensaje)) { // Si no hay errores de subida
        try {
            // Construir la sentencia UPDATE dinámicamente
            $set_clauses = [];
            foreach ($update_fields as $field) {
                $set_clauses[] = "{$field} = :{$field}";
            }
            $sql = "UPDATE posts SET " . implode(', ', $set_clauses) . " WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($update_params);

            $mensaje = "<p class='success-message'>✅ ¡Entrada actualizada exitosamente!</p>";

            // Actualizar la variable $post para que el formulario muestre los datos recién guardados
            $post->titulo = $titulo_nuevo;
            $post->contenido = $contenido_nuevo;
            $post->estado = $estado_nuevo;
            $post->imagen_url = $imagen_url;

        } catch (PDOException $e) {
            $mensaje = "<p class='error-message'>Error al actualizar la base de datos: " . $e->getMessage() . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Entrada - <?= htmlspecialchars($post->titulo ?? 'CMS') ?></title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="container" style="max-width: 800px; margin: 32px auto; padding: 0 16px;">
        <h2>Editar Entrada: <?= htmlspecialchars($post->titulo ?? '') ?></h2>

        <?= $mensaje ?>

        <form method="POST" action="editar_post.php?id=<?= $post->id ?>" enctype="multipart/form-data">
            <div>
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($post->titulo) ?>" required>
            </div>

            <div style="border: 1px solid #c9b078; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                <label>Imagen Destacada Actual:</label>
                <?php if (!empty($post->imagen_url)): ?>
                    <img src="../<?= htmlspecialchars($post->imagen_url) ?>" alt="Imagen Actual"
                        style="max-width: 200px; display: block; margin-bottom: 10px; border-radius: 4px;">
                    <input type="checkbox" id="eliminar_imagen" name="eliminar_imagen">
                    <label for="eliminar_imagen" style="display: inline; font-weight: normal;">Eliminar imagen
                        actual</label>
                <?php else: ?>
                    <p>No hay imagen destacada actualmente.</p>
                <?php endif; ?>

                <label for="imagen" style="margin-top: 15px;">Subir Nueva Foto:</label>
                <input type="file" id="imagen" name="imagen" accept="image/png, image/jpeg, image/gif">
            </div>
            <div>
                <label for="contenido">Contenido (Videos, Emojis, Texto Enriquecido):</label>
                <textarea id="contenido" name="contenido" required><?= $post->contenido ?></textarea>
                <small>Pega el código HTML de *iframe* para videos y usa emojis directamente.</small>
            </div>

            <div>
                <label for="estado">Estado:</label>
                <select id="estado" name="estado">
                    <option value="borrador" <?= ($post->estado == 'borrador') ? 'selected' : '' ?>>Borrador</option>
                    <option value="publicado" <?= ($post->estado == 'publicado') ? 'selected' : '' ?>>Publicado</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Actualizar Entrada</button>
        </form>
    </div>
</body>

</html>