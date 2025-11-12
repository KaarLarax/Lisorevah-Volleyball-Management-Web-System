<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

if (($_SESSION['user_rol'] ?? '') !== 'admin') {
    header('Location: /login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

$mensaje = '';

// Procesar creación de árbitro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_arbitro'])) {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);

    if ($nombre && $apellido) {
        $stmt = $pdo->prepare('INSERT INTO arbitros (nombre, apellido) VALUES (?, ?)');
        $stmt->execute([$nombre, $apellido]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Árbitro agregado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    try {
        $stmt = $pdo->prepare('DELETE FROM arbitros WHERE id = ?');
        $stmt->execute([$id]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-trash-fill me-2"></i>Árbitro eliminado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    } catch (PDOException $e) {
        $mensaje = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Error: No se puede eliminar este árbitro.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Obtener árbitros
$stmt = $pdo->query('SELECT * FROM arbitros ORDER BY apellido, nombre');
$arbitros = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-whistle text-primary me-2"></i>Gestionar Árbitros</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearArbitro">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Árbitro
                </button>
            </div>

            <?php echo $mensaje; ?>

            <!-- Tabla de árbitros -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Árbitros Registrados</h5>
                </div>
                <div class="card-body">
                    <?php if (count($arbitros) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th style="width: 120px;" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($arbitros as $arbitro): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary">#<?php echo esc($arbitro['id']); ?></span></td>
                                            <td><?php echo esc($arbitro['nombre']); ?></td>
                                            <td><strong><?php echo esc($arbitro['apellido']); ?></strong></td>
                                            <td class="text-center">
                                                <a href="?eliminar=<?php echo $arbitro['id']; ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Eliminar a <?php echo esc($arbitro['nombre'] . ' ' . $arbitro['apellido']); ?>?')"
                                                   title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-info-circle me-2"></i>No hay árbitros registrados aún.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Árbitro -->
<div class="modal fade" id="modalCrearArbitro" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Agregar Nuevo Árbitro</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="crear_arbitro" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Agregar Árbitro
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
