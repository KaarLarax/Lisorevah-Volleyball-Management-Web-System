<?php
$titulo_pagina = 'Iniciar Sesión';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="login-container">
        <div class="card shadow-purple">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-person-circle display-1 text-primary-purple"></i>
                    <h2 class="mt-3">Iniciar Sesión</h2>
                    <p class="text-muted">Accede al panel de administración</p>
                </div>

                <form id="loginForm" action="auth/procesar_login.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">
                            <i class="bi bi-person"></i> Usuario
                        </label>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Contraseña
                        </label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Entrar
                        </button>
                    </div>
                </form>

                <div id="error-message" class="alert alert-danger mt-3" style="display: none;"></div>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>