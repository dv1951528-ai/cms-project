<?php
// admin/api/like_post.php
// API para manejar likes/reacciones en posts

session_start();
header('Content-Type: application/json');

require_once '../../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$reaction_type = isset($_POST['reaction_type']) ? $_POST['reaction_type'] : 'like';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$ip_address = $_SERVER['REMOTE_ADDR'];

if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Post ID inválido']);
    exit;
}

try {
    // Verificar si el post existe
    $checkPost = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
    $checkPost->execute([$post_id]);
    if (!$checkPost->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Post no encontrado']);
        exit;
    }

    // Verificar si ya existe una reacción
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT id FROM post_reactions WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$post_id, $user_id]);
        $existing = $stmt->fetch();
    } else {
        $stmt = $pdo->prepare("SELECT id FROM post_reactions WHERE post_id = ? AND ip_address = ?");
        $stmt->execute([$post_id, $ip_address]);
        $existing = $stmt->fetch();
    }

    if ($existing) {
        // Ya tiene reacción, eliminarla (toggle)
        if ($user_id) {
            $deleteStmt = $pdo->prepare("DELETE FROM post_reactions WHERE post_id = ? AND user_id = ?");
            $deleteStmt->execute([$post_id, $user_id]);
        } else {
            $deleteStmt = $pdo->prepare("DELETE FROM post_reactions WHERE post_id = ? AND ip_address = ?");
            $deleteStmt->execute([$post_id, $ip_address]);
        }
        $action = 'removed';
    } else {
        // Agregar nueva reacción
        $insertStmt = $pdo->prepare("
            INSERT INTO post_reactions (post_id, user_id, ip_address, reaction_type) 
            VALUES (?, ?, ?, ?)
        ");
        $insertStmt->execute([$post_id, $user_id, $ip_address, $reaction_type]);
        $action = 'added';
    }

    // Obtener total de likes
    $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM post_reactions WHERE post_id = ?");
    $countStmt->execute([$post_id]);
    $result = $countStmt->fetch();
    $total_likes = $result->total;

    echo json_encode([
        'success' => true,
        'action' => $action,
        'total_likes' => $total_likes,
        'message' => $action === 'added' ? 'Reacción agregada' : 'Reacción eliminada'
    ]);

} catch (PDOException $e) {
    error_log("Error en like_post: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor']);
}
?>