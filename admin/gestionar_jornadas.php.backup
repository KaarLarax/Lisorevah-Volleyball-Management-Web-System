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

// Procesar creación de jornada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_jornada'])) {
    $nombre = trim($_POST['nombre_jornada']);
    $fecha_inicio = $_POST['fecha_inicio'] ?: null;
    $fecha_fin = $_POST['fecha_fin'] ?: null;
    $id_torneo = !empty($_POST['id_torneo']) ? (int)$_POST['id_torneo'] : null;
    $numero_jornada = !empty($_POST['numero_jornada']) ? (int)$_POST['numero_jornada'] : 1;

    if ($nombre) {
        $stmt = $pdo->prepare('INSERT INTO jornadas (nombre_jornada, fecha_inicio, fecha_fin, id_torneo, numero_jornada) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $fecha_inicio, $fecha_fin, $id_torneo, $numero_jornada]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Jornada creada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    try {
        $stmt = $pdo->prepare('DELETE FROM jornadas WHERE id = ?');
        $stmt->execute([$id]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-trash-fill me-2"></i>Jornada eliminada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    } catch (PDOException $e) {
        $mensaje = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Error: No se puede eliminar esta jornada (tiene partidos asociados).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Obtener torneos para el select
$torneos = $pdo->query('SELECT id, nombre, tipo FROM torneos ORDER BY fecha_inicio DESC')->fetchAll();

// Obtener jornadas con información del torneo
$stmt = $pdo->query('
    SELECT j.*, t.nombre as torneo_nombre, t.tipo as torneo_tipo
    FROM jornadas j
    LEFT JOIN torneos t ON j.id_torneo = t.id
    ORDER BY j.id DESC
');
$jornadas = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-calendar-event text-primary me-2"></i>Gestionar Jornadas</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearJornada">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Jornada
                </button>
            </div>

            <?php echo $mensaje; ?>

            <!-- Tabla de jornadas -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Jornadas Registradas</h5>
                </div>
                <div class="card-body">
                    <?php if (count($jornadas) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">ID</th>
                                        <th>Nombre</th>
                                        <th>Torneo</th>
                                        <th style="width: 80px;" class="text-center"># Jornada</th>
                                        <th style="width: 130px;">Fecha Inicio</th>
                                        <th style="width: 130px;">Fecha Fin</th>
                                        <th style="width: 150px;" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jornadas as $jornada): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary">#<?php echo esc($jornada['id']); ?></span></td>
                                            <td><strong><?php echo esc($jornada['nombre_jornada']); ?></strong></td>
                                            <td>
                                                <?php if ($jornada['torneo_nombre']): ?>
                                                    <span class="badge bg-info text-dark">
                                                        <?php echo esc($jornada['torneo_nombre']); ?>
                                                        <small>(<?php echo esc($jornada['torneo_tipo']); ?>)</small>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin torneo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary"><?php echo esc($jornada['numero_jornada'] ?? 1); ?></span>
                                            </td>
                                            <td><?php echo $jornada['fecha_inicio'] ? date('d/m/Y', strtotime($jornada['fecha_inicio'])) : '-'; ?></td>
                                            <td><?php echo $jornada['fecha_fin'] ? date('d/m/Y', strtotime($jornada['fecha_fin'])) : '-'; ?></td>
                                            <td class="text-center">
                                                <a href="programar_partido.php?jornada=<?php echo $jornada['id']; ?>"
                                                   class="btn btn-sm btn-success me-1"
                                                   title="Programar Partido">
                                                    <i class="bi bi-calendar-plus"></i>
                                                </a>
                                                <a href="?eliminar=<?php echo $jornada['id']; ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Eliminar jornada <?php echo esc($jornada['nombre_jornada']); ?>?')"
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
                            <i class="bi bi-info-circle me-2"></i>No hay jornadas registradas aún.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Jornada -->
<div class="modal fade" id="modalCrearJornada" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Crear Nueva Jornada</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="nombre_jornada" class="form-label">Nombre de la Jornada</label>
                            <input type="text" class="form-control" id="nombre_jornada" name="nombre_jornada"
                                   placeholder="Ej: Jornada 1, Semifinales" required autofocus>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="numero_jornada" class="form-label">Número de Jornada</label>
                            <input type="number" class="form-control" id="numero_jornada" name="numero_jornada"
                                   value="1" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="id_torneo" class="form-label">Torneo (Opcional)</label>
                        <select class="form-select" id="id_torneo" name="id_torneo">
                            <option value="">Sin torneo específico</option>
                            <?php foreach ($torneos as $torneo): ?>
                                <option value="<?php echo $torneo['id']; ?>">
                                    <?php echo esc($torneo['nombre']); ?> (<?php echo esc($torneo['tipo']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Asocia esta jornada con un torneo existente</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_fin" class="form-label">Fecha de Fin</label>
                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="crear_jornada" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Crear Jornada
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
