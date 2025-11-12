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

// Procesar creación de cancha
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_cancha'])) {
    $nombre = trim($_POST['nombre_cancha']);
    $ubicacion = trim($_POST['ubicacion']);

    if ($nombre) {
        $stmt = $pdo->prepare('INSERT INTO canchas (nombre_cancha, ubicacion) VALUES (?, ?)');
        $stmt->execute([$nombre, $ubicacion]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Cancha creada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    try {
        $stmt = $pdo->prepare('DELETE FROM canchas WHERE id = ?');
        $stmt->execute([$id]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-trash-fill me-2"></i>Cancha eliminada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    } catch (PDOException $e) {
        $mensaje = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Error: No se puede eliminar esta cancha.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Obtener canchas
$stmt = $pdo->query('SELECT * FROM canchas ORDER BY id DESC');
$canchas = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-geo-alt-fill text-primary me-2"></i>Gestionar Canchas</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearCancha">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Cancha
                </button>
            </div>

            <?php echo $mensaje; ?>

            <!-- Tabla de canchas -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Canchas Registradas</h5>
                </div>
                <div class="card-body">
                    <?php if (count($canchas) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Nombre</th>
                                        <th>Ubicación</th>
                                        <th style="width: 120px;" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($canchas as $cancha): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary">#<?php echo esc($cancha['id']); ?></span></td>
                                            <td><strong><?php echo esc($cancha['nombre_cancha']); ?></strong></td>
                                            <td><i class="bi bi-pin-map text-muted me-2"></i><?php echo esc($cancha['ubicacion']); ?></td>
                                            <td class="text-center">
                                                <a href="?eliminar=<?php echo $cancha['id']; ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Eliminar cancha <?php echo esc($cancha['nombre_cancha']); ?>?')"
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
                            <i class="bi bi-info-circle me-2"></i>No hay canchas registradas aún.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Cancha -->
<div class="modal fade" id="modalCrearCancha" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Agregar Nueva Cancha</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre_cancha" class="form-label">Nombre de la Cancha</label>
                        <input type="text" class="form-control" id="nombre_cancha" name="nombre_cancha" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="ubicacion" class="form-label">Ubicación</label>
                        <input type="text" class="form-control" id="ubicacion" name="ubicacion" placeholder="Ej: Gimnasio Central">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="crear_cancha" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Crear Cancha
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
