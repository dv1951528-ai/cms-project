<?php
// Incluye la conexión a la base de datos
include 'config/db_connect.php';
// Incluye la plantilla de cabecera
include 'includes/header.php';
// Clases necesarias
require_once 'includes/ImageOptimizer.php';
require_once 'includes/Analytics.php';

$post = null;
$image_versions = null;

// Obtener el ID de la URL y asegurar que es un número entero
$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    try {
        // Consulta para obtener post con versiones de imagen
        $stmt = $pdo->prepare("
            SELECT p.titulo, p.contenido, p.fecha_creacion, p.imagen_url, p.video_url,
                   iv.thumbnail_path, iv.mobile_path, iv.tablet_path, iv.desktop_path
            FROM posts p
            LEFT JOIN image_versions iv ON p.id = iv.post_id
            WHERE p.id = :id AND p.estado = 'publicado'
        ");
        $stmt->execute(['id' => $id]);
        $post = $stmt->fetch();

        if ($post) {
            // Registrar vista en analytics
            $analytics = new Analytics($pdo);
            $analytics->trackView($id);

            // Obtener total de vistas
            $totalViews = $analytics->getTotalViews($id);

            // Preparar versiones de imagen si existen
            if (!empty($post->desktop_path) || !empty($post->tablet_path) || !empty($post->mobile_path)) {
                $image_versions = [
                    'original' => $post->imagen_url,
                    'desktop' => $post->desktop_path,
                    'tablet' => $post->tablet_path,
                    'mobile' => $post->mobile_path
                ];
            }
        }
    } catch (PDOException $e) {
        $post = null;
    }
}
?>

<?php if ($post): ?>
    <article>
        <h1><?= htmlspecialchars($post->titulo) ?></h1>
        <p style="font-style: italic;">
            Publicado el: <?= date('d/m/Y H:i', strtotime($post->fecha_creacion)) ?> |
            👁️ <?= number_format($totalViews ?? 0) ?> vistas
        </p>
        <hr>

        <?php if (!empty($post->imagen_url)): ?>
            <?php if ($image_versions): ?>
                <?= ImageOptimizer::generatePictureHtml($image_versions, htmlspecialchars($post->titulo), 'post-featured-image') ?>
            <?php else: ?>
                <img src="<?= htmlspecialchars($post->imagen_url) ?>" alt="<?= htmlspecialchars($post->titulo) ?>"
                    class="post-featured-image"
                    style="max-width: 100%; height: auto; margin: 15px auto; display: block; border-radius: 8px;">
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($post->video_url)): ?>
            <div class="video-container" style="margin: 20px 0;">
                <?php
                // Detectar si es YouTube y convertir a embed
                if (strpos($post->video_url, 'youtube.com') !== false || strpos($post->video_url, 'youtu.be') !== false) {
                    // Extraer ID de YouTube
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $post->video_url, $matches);
                    $youtube_id = $matches[1] ?? null;
                    if ($youtube_id) {
                        echo '<iframe width="100%" height="400" src="https://www.youtube.com/embed/' . htmlspecialchars($youtube_id) . '" frameborder="0" allowfullscreen style="border-radius: 8px;"></iframe>';
                    }
                } else {
                    // Mostrar link si no es YouTube
                    echo '<a href="' . htmlspecialchars($post->video_url) . '" target="_blank">Ver Video</a>';
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="content-body">
            <?= nl2br($post->contenido) ?>
        </div>

        <hr>
        <a href="index.php">← Volver a la lista de posts</a>
    </article>
<?php else: ?>
    <p>Lo sentimos, esta entrada no existe, no está publicada o es una ID inválida.</p>
    <a href="index.php">← Volver a la lista de posts</a>
<?php endif; ?>

</div>
</body>

</html>