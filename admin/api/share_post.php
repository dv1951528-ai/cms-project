<?php
// admin/api/share_post.php
// API para registrar que un post fue compartido

session_start();
header('Content-Type: application/json');

require_once '../../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$share_type = isset($_POST['share_type']) ? $_POST['share_type'] : 'link'; // link, facebook, twitter, etc

if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Post ID inválido']);
    exit;
}

try {
    // Generar URL para compartir
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $share_url = $protocol . $host . '/cms-project/post.php?id=' . $post_id;

    // Aquí podrías registrar el share en una tabla si quieres estadísticas
    // Por ahora solo retornamos la URL

    echo json_encode([
        'success' => true,
        'share_url' => $share_url,
        'message' => 'Link generado'
    ]);

} catch (Exception $e) {
    error_log("Error en share_post: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al generar link']);
}
?>