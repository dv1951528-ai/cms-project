<?php
// admin/manage_users.php
// Gestión de usuarios (solo para administradores)

include 'auth_check.php';
include '../config/db_connect.php';

// Verificar que solo administradores pueden acceder
requireRole('admin');

$mensaje = '';

// --- CREAR NUEVO USUARIO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'viewer';

    if (!empty($username) && !empty($email) && !empty($password)) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (:username, :password, :email, :role)");
            $stmt->execute([
                'username' => $username,
                'password' => $hashedPassword,
                'email' => $email,
                'role' => $role
            ]);
            $mensaje = "<p class='success-message'>✅ Usuario creado exitosamente</p>";
        } catch (PDOException $e) {
            $mensaje = "<p class='error-message'>Error: " . $e->getMessage() . "</p>";
        }
    } else {
        $mensaje = "<p class='error-message'>Todos los campos son obligatorios</p>";
    }
}

// --- ELIMINAR USUARIO ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    // No permitir eliminar el propio usuario
    if ($id == getCurrentUserId()) {
        $mensaje = "<p class='error-message'>No puedes eliminar tu propio usuario</p>";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $mensaje = "<p class='success-message'>✅ Usuario eliminado</p>";
        } catch (PDOException $e) {
            $mensaje = "<p class='error-message'>Error al eliminar: " . $e->getMessage() . "</p>";
        }
    }
}

// --- CAMBIAR ROL ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'change_role') {
    $userId = $_POST['user_id'] ?? '';
    $newRole = $_POST['new_role'] ?? '';

    // No permitir cambiar el propio rol
    if ($userId == getCurrentUserId()) {
        $mensaje = "<p class='error-message'>No puedes cambiar tu propio rol</p>";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
            $stmt->execute(['role' => $newRole, 'id' => $userId]);
            $mensaje = "<p class='success-message'>✅ Rol actualizado</p>";
        } catch (PDOException $e) {
            $mensaje = "<p class='error-message'>Error: " . $e->getMessage() . "</p>";
        }
    }
}

// --- OBTENER TODOS LOS USUARIOS ---
try {
    $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
    $mensaje = "<p class='error-message'>Error al cargar usuarios</p>";
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - CMS</title>
    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .user-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .user-form div {
            margin-bottom: 15px;
        }

        .role-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .role-badge.role-admin {
            background: #4caf50;
            color: white;
        }

        .role-badge.role-editor {
            background: #2196f3;
            color: white;
        }

        .role-badge.role-viewer {
            background: #9e9e9e;
            color: white;
        }
    </style>
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="container" style="max-width: 1200px; margin: 32px auto; padding: 0 16px;">
        <h2>👥 Gestión de Usuarios</h2>

        <?= $mensaje ?>

        <!-- Formulario para crear nuevo usuario -->
        <div class="user-form">
            <h3>Crear Nuevo Usuario</h3>
            <form method="POST" action="manage_users.php">
                <input type="hidden" name="action" value="create">

                <div>
                    <label for="username">Nombre de Usuario:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div>
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div>
                    <label for="role">Rol:</label>
                    <select id="role" name="role">
                        <option value="viewer">Viewer (Solo lectura)</option>
                        <option value="editor">Editor (Crear borradores)</option>
                        <option value="admin">Admin (Control total)</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Crear Usuario</button>
            </form>
        </div>

        <!-- Lista de usuarios -->
        <h3>Usuarios Existentes</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha Creación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user->id ?></td>
                        <td><?= htmlspecialchars($user->username) ?></td>
                        <td><?= htmlspecialchars($user->email) ?></td>
                        <td>
                            <span class="role-badge role-<?= $user->role ?>">
                                <?= strtoupper($user->role) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($user->created_at)) ?></td>
                        <td>
                            <?php if ($user->id != getCurrentUserId()): ?>
                                <!-- Cambiar rol -->
                                <form method="POST" action="manage_users.php" style="display: inline;">
                                    <input type="hidden" name="action" value="change_role">
                                    <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                    <select name="new_role" onchange="this.form.submit()">
                                        <option value="">Cambiar rol...</option>
                                        <option value="admin">Admin</option>
                                        <option value="editor">Editor</option>
                                        <option value="viewer">Viewer</option>
                                    </select>
                                </form>
                                |
                                <a href="?action=delete&id=<?= $user->id ?>"
                                    onclick="return confirm('¿Eliminar usuario <?= htmlspecialchars($user->username) ?>?')">
                                    Eliminar
                                </a>
                            <?php else: ?>
                                <em style="color: #999;">Tu cuenta</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>