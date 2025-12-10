<?php
// admin/auth_check.php

// Inicia la sesión si no está iniciada (importante para todas las páginas admin)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica si la sesión de 'loggedin' existe y es verdadera
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Si no está logueado, redirige a la página de login
    header('Location: login.php');
    exit;
}

/**
 * Verifica si el usuario tiene un rol específico
 * @param string $role Rol requerido ('admin', 'editor', 'viewer')
 * @return bool True si el usuario tiene el rol
 */
function checkRole($role)
{
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Verifica si el usuario es administrador
 * @return bool True si es admin
 */
function isAdmin()
{
    return checkRole('admin');
}

/**
 * Requiere un rol específico, redirige si no lo tiene
 * @param string $role Rol requerido
 * @param string $redirectUrl URL de redirección (default: dashboard.php)
 */
function requireRole($role, $redirectUrl = 'dashboard.php')
{
    if (!checkRole($role)) {
        header('Location: ' . $redirectUrl . '?error=insufficient_permissions');
        exit;
    }
}

/**
 * Obtiene el nombre de usuario actual
 * @return string Nombre de usuario
 */
function getCurrentUsername()
{
    return $_SESSION['username'] ?? 'Usuario';
}

/**
 * Obtiene el rol actual del usuario
 * @return string Rol del usuario
 */
function getCurrentRole()
{
    return $_SESSION['role'] ?? 'viewer';
}

/**
 * Obtiene el ID del usuario actual
 * @return int|null ID del usuario
 */
function getCurrentUserId()
{
    return $_SESSION['user_id'] ?? null;
}

// Si la ejecución llega aquí, el usuario está autenticado.
?>