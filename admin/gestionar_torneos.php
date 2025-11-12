<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
require_role('admin');

$mensaje = '';
$tipo_mensaje = '';

// Crear torneo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $nombre = trim($_POST['nombre']);
    $tipo = $_POST['tipo'];
    $descripcion = trim($_POST['descripcion']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $max_equipos = intval($_POST['max_equipos']);

    $stmt = $pdo->prepare("INSERT INTO torneos (nombre, tipo, descripcion, fecha_inicio, fecha_fin, max_equipos) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $tipo, $descripcion, $fecha_inicio, $fecha_fin, $max_equipos]);

    $mensaje = 'Torneo creado exitosamente.';
    $tipo_mensaje = 'success';
}

// Editar torneo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $tipo = $_POST['tipo'];
    $descripcion = trim($_POST['descripcion']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $estado = $_POST['estado'];
    $max_equipos = intval($_POST['max_equipos']);

    $stmt = $pdo->prepare("UPDATE torneos SET nombre = ?, tipo = ?, descripcion = ?, fecha_inicio = ?, fecha_fin = ?, estado = ?, max_equipos = ? WHERE id = ?");
    $stmt->execute([$nombre, $tipo, $descripcion, $fecha_inicio, $fecha_fin, $estado, $max_equipos, $id]);

    $mensaje = 'Torneo actualizado exitosamente.';
    $tipo_mensaje = 'success';
}

// Eliminar torneo
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $pdo->prepare("DELETE FROM torneos WHERE id = ?");
    $stmt->execute([$id]);

    $mensaje = 'Torneo eliminado exitosamente.';
    $tipo_mensaje = 'success';
}

// Obtener todos los torneos
$torneos = $pdo->query("
    SELECT t.*,
           COUNT(DISTINCT e.id) as equipos_inscritos,
           COUNT(DISTINCT j.id) as num_jornadas
    FROM torneos t
    LEFT JOIN equipos e ON t.id = e.id_torneo
    LEFT JOIN jornadas j ON t.id = j.id_torneo
    GROUP BY t.id
    ORDER BY t.fecha_inicio DESC, t.id DESC
")->fetchAll();

$titulo_pagina = 'Gestionar Torneos';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-11 mx-auto">
            <h2 class="mb-4"><i class="bi bi-trophy-fill"></i> Gestionar Torneos</h2>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
                    <?= $mensaje ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Formulario crear torneo -->
            <div class="card mb-4 shadow-purple">
                <div class="card-header">
                    <i class="bi bi-plus-circle"></i> Crear Nuevo Torneo
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nombre" class="form-label">Nombre del Torneo *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                       placeholder="Ej: Torneo Verano 2024" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="tipo" class="form-label">Tipo de Torneo *</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="">-- Seleccionar --</option>
                                    <option value="femenil">🚺 Femenil</option>
                                    <option value="varonil">🚹 Varonil</option>
                                    <option value="mixto_familiar">👨‍👩‍👧‍👦 Mixto Familiar</option>
                                    <option value="mixto_libre">⚧ Mixto Libre</option>
                                    <option value="relampago">⚡ Relámpago</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="2"
                                      placeholder="Reglas especiales, formato del torneo, etc."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="fecha_inicio" class="form-label">Fecha Inicio *</label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="fecha_fin" class="form-label">Fecha Fin *</label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="max_equipos" class="form-label">Máximo de Equipos *</label>
                                <input type="number" class="form-control" id="max_equipos" name="max_equipos"
                                       value="16" min="2" max="64" required>
                            </div>
                        </div>

                        <button type="submit" name="crear" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> Crear Torneo
                        </button>
                    </form>
                </div>
            </div>
            <!-- Lista de torneos -->
            <div class="card shadow-purple">
                <div class="card-header">
                    <i class="bi bi-list-ul"></i> Torneos Registrados (<?= count($torneos) ?>)
                </div>
                <div class="card-body">
                    <?php if (count($torneos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Fechas</th>
                                        <th>Estado</th>
                                        <th class="text-center">Equipos</th>
                                        <th class="text-center">Jornadas</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $tipo_labels = [
                                        'femenil' => '🚺 Femenil',
                                        'varonil' => '🚹 Varonil',
                                        'mixto_familiar' => '👨‍👩‍👧‍👦 Mixto Familiar',
                                        'mixto_libre' => '⚧ Mixto Libre',
                                        'relampago' => '⚡ Relámpago'
                                    ];
                                    $estado_badges = [
                                        'planificado' => 'secondary',
                                        'en_curso' => 'warning',
                                        'finalizado' => 'success'
                                    ];

                                    foreach ($torneos as $t):
                                    ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($t['nombre']) ?></strong>
                                                <?php if ($t['descripcion']): ?>
                                                    <br><small class="text-muted"><?= esc(substr($t['descripcion'], 0, 50)) ?>...</small>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $tipo_labels[$t['tipo']] ?? $t['tipo'] ?></td>
                                            <td class="small">
                                                <i class="bi bi-calendar-event"></i>
                                                <?= date('d/m/Y', strtotime($t['fecha_inicio'])) ?>
                                                <br>
                                                <i class="bi bi-calendar-check"></i>
                                                <?= date('d/m/Y', strtotime($t['fecha_fin'])) ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $estado_badges[$t['estado']] ?? 'secondary' ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $t['estado'])) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">
                                                    <?= $t['equipos_inscritos'] ?> / <?= $t['max_equipos'] ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">
                                                    <?= $t['num_jornadas'] ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="ver_equipos_torneo.php?id=<?= $t['id'] ?>"
                                                   class="btn btn-sm btn-info text-white"
                                                   title="Ver equipos">
                                                    <i class="bi bi-people-fill"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-warning"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal<?= $t['id'] ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <a href="?eliminar=<?= $t['id'] ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Eliminar torneo <?= esc($t['nombre']) ?>?\n\nEsto eliminará todas sus jornadas y partidos.')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No hay torneos registrados. Crea el primero usando el formulario de arriba.</p>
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

<!-- Modales de edición (fuera del contenedor principal) -->
<?php foreach ($torneos as $torneo): ?>
<div class="modal fade" id="editModal<?= $torneo['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $torneo['id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editModalLabel<?= $torneo['id'] ?>">
                    <i class="bi bi-pencil-square"></i> Editar Torneo: <?= esc($torneo['nombre']) ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $torneo['id'] ?>">

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nombre del Torneo *</label>
                            <input type="text" class="form-control" name="nombre"
                                   value="<?= esc($torneo['nombre']) ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipo *</label>
                            <select class="form-select" name="tipo" required>
                                <option value="femenil" <?= $torneo['tipo'] === 'femenil' ? 'selected' : '' ?>>🚺 Femenil</option>
                                <option value="varonil" <?= $torneo['tipo'] === 'varonil' ? 'selected' : '' ?>>🚹 Varonil</option>
                                <option value="mixto_familiar" <?= $torneo['tipo'] === 'mixto_familiar' ? 'selected' : '' ?>>👨‍👩‍👧‍👦 Mixto Familiar</option>
                                <option value="mixto_libre" <?= $torneo['tipo'] === 'mixto_libre' ? 'selected' : '' ?>>⚧ Mixto Libre</option>
                                <option value="relampago" <?= $torneo['tipo'] === 'relampago' ? 'selected' : '' ?>>⚡ Relámpago</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="2"><?= esc($torneo['descripcion']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Inicio *</label>
                            <input type="date" class="form-control" name="fecha_inicio"
                                   value="<?= $torneo['fecha_inicio'] ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha Fin *</label>
                            <input type="date" class="form-control" name="fecha_fin"
                                   value="<?= $torneo['fecha_fin'] ?>" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Estado *</label>
                            <select class="form-select" name="estado" required>
                                <option value="planificado" <?= $torneo['estado'] === 'planificado' ? 'selected' : '' ?>>Planificado</option>
                                <option value="en_curso" <?= $torneo['estado'] === 'en_curso' ? 'selected' : '' ?>>En Curso</option>
                                <option value="finalizado" <?= $torneo['estado'] === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Máximo de Equipos *</label>
                        <input type="number" class="form-control" name="max_equipos"
                               value="<?= $torneo['max_equipos'] ?>" min="2" max="64" required>
                        <div class="form-text">Actualmente hay <?= $torneo['equipos_inscritos'] ?> equipo(s) inscrito(s)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" name="editar" class="btn btn-warning">
                        <i class="bi bi-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
