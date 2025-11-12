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
$id_torneo = isset($_GET['torneo']) ? intval($_GET['torneo']) : 0;

// Si no hay torneo seleccionado, mostrar selector
if (!$id_torneo) {
    $torneos = $pdo->query('SELECT id, nombre, tipo, estado, fecha_inicio, fecha_fin FROM torneos ORDER BY fecha_inicio DESC')->fetchAll();

    $tipo_labels = [
        'femenil' => '🚺 Femenil',
        'varonil' => '🚹 Varonil',
        'mixto_familiar' => '👨‍👩‍👧‍👦 Mixto Familiar',
        'mixto_libre' => '⚧ Mixto Libre',
        'relampago' => '⚡ Relámpago'
    ];
    ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <h2 class="mb-4"><i class="bi bi-people-fill text-primary me-2"></i>Gestionar Equipos</h2>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Selecciona un torneo</strong> para gestionar sus equipos.
                    Recuerda que cada equipo pertenece a un solo torneo.
                </div>

                <?php if (count($torneos) > 0): ?>
                    <div class="row g-4">
                        <?php foreach ($torneos as $torneo): ?>
                            <div class="col-md-6">
                                <div class="card h-100 shadow-sm hover-shadow">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">
                                            <i class="bi bi-trophy-fill me-2"></i>
                                            <?= esc($torneo['nombre']) ?>
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Tipo:</strong>
                                            <?= $tipo_labels[$torneo['tipo']] ?? $torneo['tipo'] ?>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Estado:</strong>
                                            <span class="badge bg-<?= $torneo['estado'] === 'en_curso' ? 'warning' : ($torneo['estado'] === 'finalizado' ? 'success' : 'secondary') ?>">
                                                <?= ucfirst(str_replace('_', ' ', $torneo['estado'])) ?>
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Fechas:</strong><br>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar-event"></i>
                                                <?= date('d/m/Y', strtotime($torneo['fecha_inicio'])) ?> -
                                                <?= date('d/m/Y', strtotime($torneo['fecha_fin'])) ?>
                                            </small>
                                        </div>
                                        <a href="?torneo=<?= $torneo['id'] ?>" class="btn btn-primary w-100">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>
                                            Gestionar Equipos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        No hay torneos creados. <a href="gestionar_torneos.php" class="alert-link">Crea un torneo primero</a>.
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al Panel
                    </a>
                    <a href="gestionar_torneos.php" class="btn btn-outline-primary">
                        <i class="bi bi-trophy"></i> Gestionar Torneos
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
    .hover-shadow {
        transition: box-shadow 0.3s ease;
    }
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    </style>

    <?php
    include __DIR__ . '/../includes/footer.php';
    exit;
}

// Verificar que el torneo existe
$stmt = $pdo->prepare('SELECT * FROM torneos WHERE id = ?');
$stmt->execute([$id_torneo]);
$torneo = $stmt->fetch();

if (!$torneo) {
    header('Location: gestionar_equipos.php');
    exit;
}

// Procesar creación de equipo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_equipo'])) {
    $nombre = trim($_POST['nombre_equipo']);

    if ($nombre !== '') {
        $stmt = $pdo->prepare('INSERT INTO equipos (nombre_equipo, id_torneo) VALUES (?, ?)');
        $stmt->execute([$nombre, $id_torneo]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Equipo creado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Procesar eliminación
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    try {
        $stmt = $pdo->prepare('DELETE FROM equipos WHERE id = ? AND id_torneo = ?');
        $stmt->execute([$id, $id_torneo]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-trash-fill me-2"></i>Equipo eliminado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    } catch (PDOException $e) {
        $mensaje = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Error: No se puede eliminar un equipo con jugadores asignados.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Obtener equipos del torneo seleccionado
$stmt = $pdo->prepare('
    SELECT e.*, u.nombre_usuario as capitan,
           COUNT(DISTINCT j.id) as num_jugadores
    FROM equipos e
    LEFT JOIN usuarios u ON e.id_usuario_capitan = u.id
    LEFT JOIN jugadores j ON e.id = j.id_equipo
    WHERE e.id_torneo = ?
    GROUP BY e.id
    ORDER BY e.nombre_equipo
');
$stmt->execute([$id_torneo]);
$equipos = $stmt->fetchAll();

$tipo_labels = [
    'femenil' => '🚺 Femenil',
    'varonil' => '🚹 Varonil',
    'mixto_familiar' => '👨‍👩‍👧‍👦 Mixto Familiar',
    'mixto_libre' => '⚧ Mixto Libre',
    'relampago' => '⚡ Relámpago'
];
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Breadcrumb del torneo -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Panel Admin</a></li>
                    <li class="breadcrumb-item"><a href="gestionar_equipos.php">Seleccionar Torneo</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= esc($torneo['nombre']) ?>
                    </li>
                </ol>
            </nav>

            <!-- Información del torneo -->
            <div class="alert alert-info mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="mb-2">
                            <i class="bi bi-trophy-fill me-2"></i>
                            <strong><?= esc($torneo['nombre']) ?></strong>
                        </h5>
                        <span class="me-3"><?= $tipo_labels[$torneo['tipo']] ?? $torneo['tipo'] ?></span>
                        <span class="badge bg-<?= $torneo['estado'] === 'en_curso' ? 'warning' : ($torneo['estado'] === 'finalizado' ? 'success' : 'secondary') ?>">
                            <?= ucfirst(str_replace('_', ' ', $torneo['estado'])) ?>
                        </span>
                    </div>
                    <div class="col-md-4 text-md-end mt-2 mt-md-0">
                        <a href="gestionar_equipos.php" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left-circle"></i> Cambiar Torneo
                        </a>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-people-fill text-primary me-2"></i>Equipos del Torneo</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearEquipo">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Equipo
                </button>
            </div>

            <?php echo $mensaje; ?>

            <!-- Tabla de equipos -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul me-2"></i>
                        Equipos Registrados (<?= count($equipos) ?>)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (count($equipos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Nombre del Equipo</th>
                                        <th>Capitán</th>
                                        <th class="text-center">Jugadores</th>
                                        <th style="width: 250px;" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($equipos as $equipo): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary">#<?= esc($equipo['id']) ?></span></td>
                                            <td><strong><?= esc($equipo['nombre_equipo']) ?></strong></td>
                                            <td>
                                                <?php if ($equipo['capitan']): ?>
                                                    <i class="bi bi-person-badge-fill text-primary"></i>
                                                    <?= esc($equipo['capitan']) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin asignar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">
                                                    <?= $equipo['num_jugadores'] ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="gestionar_jugadores.php?equipo_id=<?= $equipo['id'] ?>&torneo=<?= $id_torneo ?>"
                                                   class="btn btn-sm btn-info text-white me-1"
                                                   title="Ver Jugadores">
                                                    <i class="bi bi-person-lines-fill"></i> Jugadores
                                                </a>
                                                <a href="?torneo=<?= $id_torneo ?>&eliminar=<?= $equipo['id'] ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Estás seguro de eliminar este equipo?\n\nSe eliminarán también todos sus jugadores.')"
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
                            <i class="bi bi-info-circle me-2"></i>
                            No hay equipos registrados en este torneo. ¡Crea el primer equipo!
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-3">
                <a href="gestionar_equipos.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Cambiar Torneo
                </a>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-house-door"></i> Panel Admin
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Equipo -->
<div class="modal fade" id="modalCrearEquipo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Crear Nuevo Equipo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="?torneo=<?= $id_torneo ?>">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Torneo:</strong> <?= esc($torneo['nombre']) ?><br>
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i>
                            El equipo se creará automáticamente para este torneo
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="nombre_equipo" class="form-label">Nombre del Equipo *</label>
                        <input type="text" class="form-control" id="nombre_equipo" name="nombre_equipo"
                               required autofocus placeholder="Ej: Águilas Doradas">
                        <small class="form-text text-muted">
                            Si el mismo grupo quiere participar en otro torneo, deberá crear otro equipo
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="crear_equipo" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Crear Equipo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
