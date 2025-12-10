<?php
// api/notifications/get.php - Obtener notificaciones
session_start();
header('Content-Type: application/json');
require_once '../../config/db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Obtener notificaciones
    $stmt = $pdo->prepare("
        SELECT n.*, u.username, u.full_name
        FROM notifications n
        LEFT JOIN users u ON n.actor_id = u.id
        WHERE n.user_id = :user_id
        ORDER BY n.created_at DESC
        LIMIT 20
    ");
    $stmt->execute(['user_id' => $user_id]);
    $notifications = $stmt->fetchAll();
    
    // Formatear notificaciones
    $formatted = array_map(function($notif) {
        $time_diff = time() - strtotime($notif->created_at);
        
        if ($time_diff < 60) {
            $time_ago = 'Justo ahora';
        } elseif ($time_diff < 3600) {
            $time_ago = floor($time_diff / 60) . ' min';
        } elseif ($time_diff < 86400) {
            $time_ago = floor($time_diff / 3600) . ' h';
        } else {
            $time_ago = floor($time_diff / 86400) . ' d';
        }
        
        return [
            'id' => $notif->id,
            'type' => $notif->type,
            'content' => ($notif->full_name ?? $notif->username) . ' ' . $notif->content,
            'is_read' => (bool)$notif->is_read,
            'time_ago' => $time_ago,
            'related_id' => $notif->related_id,
            'related_type' => $notif->related_type
        ];
    }, $notifications);
    
    echo json_encode([
        'success' => true,
        'notifications' => $formatted
    ]);
    
} catch (PDOException $e) {
    error_log("Get notifications error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al obtener notificaciones']);
}
