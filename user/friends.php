<?php
// user/friends.php - Placeholder para página de amigos
session_start();
require_once '../config/db_connect.php';

if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: ../admin/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amigos - MiCMS</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/profile.css">
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="container" style="max-width: 1200px; margin: 32px auto; padding: 0 16px;">
        <div style="background: var(--fb-bg-secondary); border-radius: 12px; padding: 40px; text-align: center;">
            <h1 style="font-size: 32px; margin-bottom: 16px;">👥 Amigos</h1>
            <p style="color: var(--fb-text-secondary); font-size: 17px; margin-bottom: 24px;">
                Esta funcionalidad está en desarrollo
            </p>

            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 32px;">
                <a href="../index.php"
                    style="padding: 12px 24px; background: var(--fb-blue-primary); color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Ir al Feed
                </a>
                <a href="profile.php?id=<?= $_SESSION['user_id'] ?>"
                    style="padding: 12px 24px; background: var(--fb-bg-elevated); color: var(--fb-text-primary); border: 1px solid var(--fb-border-light); border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Ver Mi Perfil
                </a>
            </div>
        </div>
    </div>
</body>

</html>