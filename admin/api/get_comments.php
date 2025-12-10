<?php
// admin/api/get_comments.php
// API para obtener comentarios de un post

header('Content-Type: application/json');

require_once '../../config/db_connect.php';

$post_id = isset($_GET['post_id']) ? (int) $_GET['post_id'] : 0;

if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Post ID inválido']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, author_name, content, created_at
        FROM comments 
        WHERE post_id = ? 
        ORDER BY created_at ASC
    ");
    $stmt->execute([$post_id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatear fechas
    foreach ($comments as &$comment) {
        $diff = time() - strtotime($comment['created_at']);
        if ($diff < 60)
            $comment['time_ago'] = 'Justo ahora';
        elseif ($diff < 3600)
            $comment['time_ago'] = floor($diff / 60) . ' min';
        elseif ($diff < 86400)
            $comment['time_ago'] = floor($diff / 3600) . ' h';
        else
            $comment['time_ago'] = floor($diff / 86400) . ' d';
    }

    echo json_encode([
        'success' => true,
        'comments' => $comments,
        'total' => count($comments)
    ]);

} catch (PDOException $e) {
    error_log("Error en get_comments: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al obtener comentarios']);
}
?>