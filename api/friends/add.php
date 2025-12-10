<?php
// api/friends/add.php - Agregar amigo
session_start();
header('Content-Type: application/json');
require_once '../../config/db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $friend_id = $_POST['friend_id'] ?? null;
    $user_id = $_SESSION['user_id'];
    
    if (!$friend_id || $friend_id == $user_id) {
        echo json_encode(['success' => false, 'message' => 'ID de amigo inválido']);
        exit;
    }
    
    try {
        // Verificar si ya existe la relación
        $stmt = $pdo->prepare("
            SELECT * FROM friendships 
            WHERE (user_id = :user_id AND friend_id = :friend_id)
            OR (user_id = :friend_id AND friend_id = :user_id)
        ");
        $stmt->execute(['user_id' => $user_id, 'friend_id' => $friend_id]);
        
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Ya existe una solicitud']);
            exit;
        }
        
        // Crear solicitud de amistad
        $stmt = $pdo->prepare("
            INSERT INTO friendships (user_id, friend_id, status, created_at)
            VALUES (:user_id, :friend_id, 'pending', NOW())
        ");
        $stmt->execute(['user_id' => $user_id, 'friend_id' => $friend_id]);
        
        // Crear notificación
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, type, content, related_id, related_type, actor_id, created_at)
            VALUES (:user_id, 'friend_request', :content, :related_id, 'user', :actor_id, NOW())
        ");
        
        $stmt->execute([
            'user_id' => $friend_id,
            'content' => 'Te envió una solicitud de amistad',
            'related_id' => $user_id,
            'actor_id' => $user_id
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Solicitud enviada']);
        
    } catch (PDOException $e) {
        error_log("Add friend error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error al enviar solicitud']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
