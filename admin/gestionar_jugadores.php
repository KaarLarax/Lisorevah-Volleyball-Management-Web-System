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
$equipo_seleccionado = isset($_GET['equipo_id']) ? (int)$_GET['equipo_id'] : 0;

// Procesar creación de jugador
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_jugador'])) {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $id_equipo = (int)$_POST['id_equipo'];
    $numero_camiseta = (int)$_POST['numero_camiseta'];
    $posicion = trim($_POST['posicion']);

    if ($nombre && $apellido && $id_equipo) {
        $stmt = $pdo->prepare('INSERT INTO jugadores (nombre, apellido, id_equipo, numero_camiseta, posicion) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $apellido, $id_equipo, $numero_camiseta, $posicion]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Jugador agregado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
        $equipo_seleccionado = $id_equipo;
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare('DELETE FROM jugadores WHERE id = ?');
    $stmt->execute([$id]);
    $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-trash-fill me-2"></i>Jugador eliminado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}

// Obtener equipos
$stmt = $pdo->query('SELECT id, nombre_equipo FROM equipos ORDER BY nombre_equipo');
$equipos = $stmt->fetchAll();

// Obtener jugadores (filtrados o todos)
if ($equipo_seleccionado > 0) {
    $stmt = $pdo->prepare('SELECT j.*, e.nombre_equipo FROM jugadores j LEFT JOIN equipos e ON j.id_equipo = e.id WHERE j.id_equipo = ? ORDER BY j.numero_camiseta, j.apellido');
    $stmt->execute([$equipo_seleccionado]);
} else {
    $stmt = $pdo->query('SELECT j.*, e.nombre_equipo FROM jugadores j LEFT JOIN equipos e ON j.id_equipo = e.id ORDER BY e.nombre_equipo, j.numero_camiseta, j.apellido');
}
$jugadores = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-person-lines-fill text-primary me-2"></i>Gestionar Jugadores</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearJugador">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Jugador
                </button>
            </div>

            <?php echo $mensaje; ?>

            <!-- Filtro -->
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="filtro_equipo" class="form-label">Filtrar por equipo</label>
                            <select id="filtro_equipo" name="equipo_id" class="form-select" onchange="this.form.submit()">
                                <option value="0">Todos los equipos</option>
                                <?php foreach ($equipos as $equipo): ?>
                                    <option value="<?php echo $equipo['id']; ?>" <?php echo $equipo_seleccionado == $equipo['id'] ? 'selected' : ''; ?>>
                                        <?php echo esc($equipo['nombre_equipo']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de jugadores -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Jugadores Registrados</h5>
                </div>
                <div class="card-body">
                    <?php if (count($jugadores) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">ID</th>
                                        <th>Equipo</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th style="width: 100px;" class="text-center">Número</th>
                                        <th>Posición</th>
                                        <th style="width: 100px;" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jugadores as $jugador): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary">#<?php echo esc($jugador['id']); ?></span></td>
                                            <td><strong><?php echo esc($jugador['nombre_equipo']); ?></strong></td>
                                            <td><?php echo esc($jugador['nombre']); ?></td>
                                            <td><?php echo esc($jugador['apellido']); ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-primary rounded-circle p-2" style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                                    <?php echo esc($jugador['numero_camiseta']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo esc($jugador['posicion']); ?></td>
                                            <td class="text-center">
                                                <a href="?eliminar=<?php echo $jugador['id']; ?>&equipo_id=<?php echo $equipo_seleccionado; ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Eliminar a <?php echo esc($jugador['nombre'] . ' ' . $jugador['apellido']); ?>?')"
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
                            <i class="bi bi-info-circle me-2"></i>No hay jugadores registrados<?php echo $equipo_seleccionado > 0 ? ' en este equipo' : ''; ?>.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Jugador -->
<div class="modal fade" id="modalCrearJugador" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Agregar Nuevo Jugador</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_equipo" class="form-label">Equipo</label>
                        <select id="id_equipo" name="id_equipo" class="form-select" required>
                            <option value="">Seleccione un equipo</option>
                            <?php foreach ($equipos as $equipo): ?>
                                <option value="<?php echo $equipo['id']; ?>" <?php echo $equipo_seleccionado == $equipo['id'] ? 'selected' : ''; ?>>
                                    <?php echo esc($equipo['nombre_equipo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="numero_camiseta" class="form-label">Número de Camiseta</label>
                            <input type="number" class="form-control" id="numero_camiseta" name="numero_camiseta" min="1" max="99">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="posicion" class="form-label">Posición</label>
                            <input type="text" class="form-control" id="posicion" name="posicion" placeholder="Ej: Armador">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="crear_jugador" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Agregar Jugador
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
