<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
require_role('admin');

$mensaje = '';
$tipo_mensaje = '';

// Procesar creación de capitán
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $password = trim($_POST['password']);
    $id_equipo = intval($_POST['id_equipo']);

    // Validaciones
    if (empty($nombre_usuario) || empty($password) || $id_equipo == 0) {
        $mensaje = 'Todos los campos son obligatorios.';
        $tipo_mensaje = 'danger';
    } else {
        // Verificar que el usuario no exista
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_usuario = ?");
        $stmt->execute([$nombre_usuario]);

        if ($stmt->fetch()) {
            $mensaje = 'El nombre de usuario ya existe. Elige otro.';
            $tipo_mensaje = 'danger';
        } else {
            // Verificar que el equipo no tenga ya un capitán
            $stmt = $pdo->prepare("SELECT id_usuario_capitan FROM equipos WHERE id = ?");
            $stmt->execute([$id_equipo]);
            $equipo = $stmt->fetch();

            if ($equipo && $equipo['id_usuario_capitan']) {
                $mensaje = 'Este equipo ya tiene un capitán asignado. Primero elimínalo o elige otro equipo.';
                $tipo_mensaje = 'warning';
            } else {
                // Crear el usuario
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                try {
                    $pdo->beginTransaction();

                    // Insertar usuario
                    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_usuario, password_hash, rol) VALUES (?, ?, 'equipo')");
                    $stmt->execute([$nombre_usuario, $password_hash]);
                    $id_usuario = $pdo->lastInsertId();

                    // Vincular con equipo
                    $stmt = $pdo->prepare("UPDATE equipos SET id_usuario_capitan = ? WHERE id = ?");
                    $stmt->execute([$id_usuario, $id_equipo]);

                    $pdo->commit();

                    $mensaje = "Capitán creado exitosamente. Usuario: <strong>{$nombre_usuario}</strong>";
                    $tipo_mensaje = 'success';

                    // Limpiar campos
                    $_POST = [];

                } catch (Exception $e) {
                    $pdo->rollBack();
                    $mensaje = 'Error al crear el capitán: ' . $e->getMessage();
                    $tipo_mensaje = 'danger';
                }
            }
        }
    }
}

// Eliminar vinculación de capitán
if (isset($_GET['desvincular'])) {
    $id_equipo = intval($_GET['desvincular']);

    try {
        // Obtener el ID del usuario capitán
        $stmt = $pdo->prepare("SELECT id_usuario_capitan FROM equipos WHERE id = ?");
        $stmt->execute([$id_equipo]);
        $equipo = $stmt->fetch();

        if ($equipo && $equipo['id_usuario_capitan']) {
            $pdo->beginTransaction();

            // Desvincular equipo
            $stmt = $pdo->prepare("UPDATE equipos SET id_usuario_capitan = NULL WHERE id = ?");
            $stmt->execute([$id_equipo]);

            // Eliminar usuario
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$equipo['id_usuario_capitan']]);

            $pdo->commit();

            $mensaje = 'Capitán desvinculado y eliminado exitosamente.';
            $tipo_mensaje = 'success';
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $mensaje = 'Error al desvincular: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}

// Obtener equipos sin capitán
$equipos_sin_capitan = $pdo->query("SELECT id, nombre_equipo FROM equipos WHERE id_usuario_capitan IS NULL ORDER BY nombre_equipo")->fetchAll();

// Obtener equipos con capitán
$equipos_con_capitan = $pdo->query("
    SELECT e.id, e.nombre_equipo, u.nombre_usuario, u.id as id_usuario
    FROM equipos e
    INNER JOIN usuarios u ON e.id_usuario_capitan = u.id
    ORDER BY e.nombre_equipo
")->fetchAll();

$titulo_pagina = 'Crear Capitán de Equipo';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h2 class="mb-4">
                <i class="bi bi-person-plus-fill"></i> Gestionar Capitanes de Equipo
            </h2>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
                    <?= $mensaje ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Formulario de creación -->
            <div class="card mb-4 shadow-purple">
                <div class="card-header">
                    <i class="bi bi-person-badge"></i> Crear Nuevo Capitán
                </div>
                <div class="card-body">
                    <?php if (count($equipos_sin_capitan) > 0): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="id_equipo" class="form-label">Equipo *</label>
                                    <select class="form-select" id="id_equipo" name="id_equipo" required>
                                        <option value="">-- Seleccionar Equipo --</option>
                                        <?php foreach ($equipos_sin_capitan as $equipo): ?>
                                            <option value="<?= $equipo['id'] ?>">
                                                <?= esc($equipo['nombre_equipo']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">Equipos que aún no tienen capitán asignado</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nombre_usuario" class="form-label">Nombre de Usuario *</label>
                                    <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario"
                                           placeholder="ej: capitan_aguilas" required>
                                    <div class="form-text">Este será el usuario para iniciar sesión</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña *</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       minlength="6" required>
                                <div class="form-text">Mínimo 6 caracteres</div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirmar Contraseña *</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                       minlength="6" required>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i>
                                <strong>Nota:</strong> El capitán podrá iniciar sesión con estas credenciales y tendrá acceso a gestionar su equipo.
                            </div>

                            <button type="submit" name="crear" class="btn btn-primary">
                                <i class="bi bi-person-plus"></i> Crear Capitán
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle"></i>
                            No hay equipos disponibles sin capitán. Primero crea un equipo o desvincula un capitán existente.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Lista de capitanes existentes -->
            <div class="card shadow-purple">
                <div class="card-header">
                    <i class="bi bi-people"></i> Capitanes Registrados (<?= count($equipos_con_capitan) ?>)
                </div>
                <div class="card-body">
                    <?php if (count($equipos_con_capitan) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Equipo</th>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($equipos_con_capitan as $eq): ?>
                                        <tr>
                                            <td>
                                                <i class="bi bi-shield-fill text-primary-purple"></i>
                                                <strong><?= esc($eq['nombre_equipo']) ?></strong>
                                            </td>
                                            <td>
                                                <i class="bi bi-person-circle"></i>
                                                <?= esc($eq['nombre_usuario']) ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">Capitán</span>
                                            </td>
                                            <td>
                                                <a href="?desvincular=<?= $eq['id'] ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Estás seguro de desvincular y eliminar este capitán?\n\nEquipo: <?= esc($eq['nombre_equipo']) ?>\nUsuario: <?= esc($eq['nombre_usuario']) ?>\n\nEsta acción eliminará el usuario del sistema.')">
                                                    <i class="bi bi-trash"></i> Desvincular
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No hay capitanes registrados aún.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-3">
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al Panel
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Validar que las contraseñas coincidan
document.querySelector('form')?.addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirm').value;

    if (password !== passwordConfirm) {
        e.preventDefault();
        alert('Las contraseñas no coinciden. Por favor verifícalas.');
        document.getElementById('password_confirm').focus();
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
