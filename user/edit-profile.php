<?php
// user/edit-profile.php - Editar perfil de usuario
session_start();
require_once '../config/db_connect.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../admin/login.php');
    exit;
}

$success_message = '';
$error_message = '';

// Obtener datos del usuario
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    error_log("User fetch error: " . $e->getMessage());
    header('Location: profile.php');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $website = trim($_POST['website'] ?? '');

    if (!empty($full_name)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE users 
                SET full_name = :full_name,
                    bio = :bio,
                    location = :location,
                    website = :website,
                    updated_at = NOW()
                WHERE id = :id
            ");

            $stmt->execute([
                'full_name' => $full_name,
                'bio' => $bio,
                'location' => $location,
                'website' => $website,
                'id' => $_SESSION['user_id']
            ]);

            $success_message = 'Perfil actualizado exitosamente!';

            // Recargar datos del usuario
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $_SESSION['user_id']]);
            $user = $stmt->fetch();

        } catch (PDOException $e) {
            $error_message = 'Error al actualizar el perfil: ' . $e->getMessage();
            error_log("Edit profile error: " . $e->getMessage());
        }
    } else {
        $error_message = 'El nombre completo es obligatorio';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - MiCMS</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/profile.css">
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="container" style="max-width: 680px; margin: 32px auto; padding: 0 16px;">
        <div class="admin-card">
            <div class="card-header">
                <h2>Editar Perfil</h2>
            </div>

            <div class="card-content">
                <?php if ($success_message): ?>
                    <div class="success-message" style="margin-bottom: 16px;">
                        <?= htmlspecialchars($success_message) ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="error-message" style="margin-bottom: 16px;">
                        <?= htmlspecialchars($error_message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit-profile.php">
                    <!-- Avatar Preview -->
                    <div style="text-align: center; margin-bottom: 24px;">
                        <div class="avatar-circle"
                            style="width: 120px; height: 120px; font-size: 48px; margin: 0 auto; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <?= strtoupper(substr($user->full_name ?? $user->username, 0, 1)) ?>
                        </div>
                        <p style="margin-top: 12px; color: var(--fb-text-secondary); font-size: 14px;">
                            Cambiar avatar próximamente disponible
                        </p>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="full_name">Nombre Completo *</label>
                        <input type="text" id="full_name" name="full_name" required
                            value="<?= htmlspecialchars($user->full_name ?? '') ?>" style="margin-top: 8px;">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="bio">Bio</label>
                        <textarea id="bio" name="bio" placeholder="Cuéntanos sobre ti..."
                            style="margin-top: 8px; min-height: 120px;"><?= htmlspecialchars($user->bio ?? '') ?></textarea>
                        <p style="margin-top: 4px; font-size: 13px; color: var(--fb-text-secondary);">
                            Máximo 300 caracteres
                        </p>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="location">Ubicación</label>
                        <input type="text" id="location" name="location"
                            value="<?= htmlspecialchars($user->location ?? '') ?>" placeholder="Ciudad, País"
                            style="margin-top: 8px;">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label for="website">Sitio Web</label>
                        <input type="url" id="website" name="website"
                            value="<?= htmlspecialchars($user->website ?? '') ?>" placeholder="https://ejemplo.com"
                            style="margin-top: 8px;">
                    </div>

                    <hr style="margin: 24px 0;">

                    <div
                        style="background: var(--fb-bg-elevated); padding: 16px; border-radius: 8px; margin-bottom: 24px;">
                        <h3 style="font-size: 15px; margin-bottom: 8px;">Información de Cuenta</h3>
                        <p style="font-size: 14px; color: var(--fb-text-secondary); margin-bottom: 4px;">
                            <strong>Usuario:</strong> <?= htmlspecialchars($user->username) ?>
                        </p>
                        <p style="font-size: 14px; color: var(--fb-text-secondary); margin-bottom: 4px;">
                            <strong>Email:</strong> <?= htmlspecialchars($user->email) ?>
                        </p>
                        <p style="font-size: 14px; color: var(--fb-text-secondary);">
                            <strong>Rol:</strong> <span
                                class="role-badge role-<?= $user->role ?>"><?= strtoupper($user->role) ?></span>
                        </p>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" class="btn-secondary"
                            onclick="window.location.href='profile.php?id=<?= $user->id ?>'">
                            Cancelar
                        </button>
                        <button type="submit" class="btn-primary">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../js/avatar-generator.js"></script>
    <script src="../js/main.js"></script>
    <script>
        // Character counter for bio
        const bioTextarea = document.getElementById('bio');
        bioTextarea.addEventListener('input', function () {
            if (this.value.length > 300) {
                this.value = this.value.substring(0, 300);
            }
        });
    </script>
</body>

</html>