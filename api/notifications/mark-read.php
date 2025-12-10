<?php
// api/notifications/mark-read.php - Marcar notificaciones como leídas
session_start();
header('Content-Type: application/json');
require_once '../../config/db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notification_id = $_POST['notification_id'] ?? 'all';
    $user_id = $_SESSION['user_id'];
    
    try {
        if ($notification_id === 'all') {
            // Marcar todas como leídas
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = :user_id");
            $stmt->execute(['user_id' => $user_id]);
        } else {
            // Marcar una específica
            $stmt = $pdo->prepare("
                UPDATE notifications 
                SET is_read = TRUE 
                WHERE id = :id AND user_id = :user_id
            ");
            $stmt->execute(['id' => $notification_id, 'user_id' => $user_id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Notificaciones actualizadas']);
        
    } catch (PDOException $e) {
        error_log("Mark read error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
