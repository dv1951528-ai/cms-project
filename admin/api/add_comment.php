<?php
// admin/api/add_comment.php
// API para agregar comentarios a posts

session_start();
header('Content-Type: application/json');

require_once '../../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$content = isset($_POST['content']) ? trim($_POST['content']) : '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$author_name = isset($_POST['author_name']) ? trim($_POST['author_name']) : 'Anónimo';

if ($post_id <= 0 || empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

if (strlen($content) > 5000) {
    echo json_encode(['success' => false, 'message' => 'Comentario muy largo']);
    exit;
}

try {
    // Verificar que el post existe
    $checkPost = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
    $checkPost->execute([$post_id]);
    if (!$checkPost->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Post no encontrado']);
        exit;
    }

    // Si está logueado, obtener su nombre
    if ($user_id) {
        $userStmt = $pdo->prepare("SELECT full_name, username FROM users WHERE id = ?");
        $userStmt->execute([$user_id]);
        $user = $userStmt->fetch();
        $author_name = $user->full_name ?? $user->username;
    }

    // Insertar comentario
    $stmt = $pdo->prepare("
        INSERT INTO comments (post_id, user_id, author_name, content) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$post_id, $user_id, $author_name, $content]);
    $comment_id = $pdo->lastInsertId();

    // Obtener total de comentarios
    $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM comments WHERE post_id = ?");
    $countStmt->execute([$post_id]);
    $result = $countStmt->fetch();
    $total_comments = $result->total;

    echo json_encode([
        'success' => true,
        'comment_id' => $comment_id,
        'author_name' => $author_name,
        'content' => $content,
        'total_comments' => $total_comments,
        'created_at' => 'Justo ahora',
        'message' => 'Comentario agregado'
    ]);

} catch (PDOException $e) {
    error_log("Error en add_comment: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al agregar comentario']);
}
?>