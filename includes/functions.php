<?php
// Funciones comunes para el sistema VLMS

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escapar HTML para prevenir XSS
 */
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Verificar si hay un usuario logueado
 */
function check_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Requerir login (redirige a login.php si no está logueado)
 */
function require_login() {
    if (!check_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Requerir un rol específico (admin, equipo, arbitro)
 */
function require_role($role) {
    if (!check_logged_in() || ($_SESSION['user_rol'] ?? '') !== $role) {
        header('Location: /login.php');
        exit;
    }
}
?>
