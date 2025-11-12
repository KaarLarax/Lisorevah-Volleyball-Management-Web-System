<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Página actual (basename) para poder marcar elementos activos en el menú
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo_pagina ?? 'LISOREVAH - Liga Social Recreativa de Voleibol de Actopan Hidalgo' ?></title>
    <meta name="description"
        content="LISOREVAH - Liga Social Recreativa de Voleibol de Actopan Hidalgo. Sistema de gestión de torneos y resultados.">
    <meta name="keywords" content="voleibol, actopan, hidalgo, lisorevah, liga, deporte, recreativo, social">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary-purple sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/index.php">
                <img src="/src/img/logos/logo lisorevah 2.1.png" alt="LISOREVAH Logo" height="40" class="me-2">
                LISOREVAH
            </a>
            <!-- Imagen 'osito' tomada desde la carpeta itzi: mostrarse entre el logo y los botones -->
            <img src="/itzi/img/logo/logo.png" alt="Osito" height="36"
                class="osito-img mx-2 d-none d-md-inline-block" />
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/index.php"><i class="bi bi-house-door"></i> Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/acerca.php"><i class="bi bi-info-circle"></i> Acerca de</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/galeria.php"><i class="bi bi-images"></i> Galería</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page ?? '') === 'explorar.php' ? 'active' : '' ?>"
                            href="/explorar.php"><i class="bi bi-compass"></i> Explorar</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (($_SESSION['user_rol'] ?? '') === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin/index.php"><i class="bi bi-speedometer2"></i> Panel Admin</a>
                            </li>
                        <?php elseif (($_SESSION['user_rol'] ?? '') === 'equipo'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/equipo/index.php"><i class="bi bi-shield-fill"></i> Mi Equipo</a>
                            </li>
                        <?php elseif (($_SESSION['user_rol'] ?? '') === 'arbitro'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/arbitro/index.php"><i class="bi bi-whistle"></i> Mis Partidos</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/auth/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Salir
                                (<?php echo htmlspecialchars($_SESSION['username'] ?? 'Usuario'); ?>)
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/login.php"><i class="bi bi-box-arrow-in-right"></i> Iniciar
                                Sesión</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-4">