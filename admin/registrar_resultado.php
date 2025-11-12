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
$partido_id = isset($_GET['partido_id']) ? (int) $_GET['partido_id'] : 0;

// Procesar actualización de resultado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_resultado'])) {
    $id = (int) $_POST['partido_id'];
    $sets_local = (int) $_POST['sets_local'];
    $sets_visitante = (int) $_POST['sets_visitante'];
    $puntos_local = (int) $_POST['puntos_local'];
    $puntos_visitante = (int) $_POST['puntos_visitante'];
    $estado = $_POST['estado'];

    $stmt = $pdo->prepare('UPDATE partidos SET sets_local = ?, sets_visitante = ?, puntos_local = ?, puntos_visitante = ?, estado = ? WHERE id = ?');
    $stmt->execute([$sets_local, $sets_visitante, $puntos_local, $puntos_visitante, $estado, $id]);
    $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>✅ Resultado actualizado exitosamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    $partido_id = $id;
}

// Obtener partidos (filtrar por programados o todos)
$stmt = $pdo->query('
    SELECT p.*,
           el.nombre_equipo as equipo_local,
           ev.nombre_equipo as equipo_visitante,
           c.nombre_cancha,
           a.nombre as arbitro_nombre,
           a.apellido as arbitro_apellido,
           j.nombre_jornada
    FROM partidos p
    LEFT JOIN equipos el ON p.id_equipo_local = el.id
    LEFT JOIN equipos ev ON p.id_equipo_visitante = ev.id
    LEFT JOIN canchas c ON p.id_cancha = c.id
    LEFT JOIN arbitros a ON p.id_arbitro = a.id
    LEFT JOIN jornadas j ON p.id_jornada = j.id
    ORDER BY p.fecha_hora DESC
');
$partidos = $stmt->fetchAll();

// Si se seleccionó un partido específico
$partido_seleccionado = null;
if ($partido_id > 0) {
    foreach ($partidos as $p) {
        if ($p['id'] == $partido_id) {
            $partido_seleccionado = $p;
            break;
        }
    }
}
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="bi bi-card-list text-primary me-2"></i>Registrar Resultados</h2>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>

            <?php echo $mensaje; ?>

            <?php if ($partido_seleccionado): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <strong>Actualizar Resultado del Partido</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <p class="mb-1"><strong>Jornada:</strong>
                                <?php echo esc($partido_seleccionado['nombre_jornada'] ?: 'Sin jornada'); ?></p>
                            <p class="mb-1"><strong>Fecha:</strong> <?php echo esc($partido_seleccionado['fecha_hora']); ?>
                            </p>
                            <p class="mb-0"><strong>Equipos:</strong>
                                <?php echo esc($partido_seleccionado['equipo_local']); ?> <span class="text-muted">vs</span>
                                <?php echo esc($partido_seleccionado['equipo_visitante']); ?></p>
                        </div>

                        <form method="POST" class="row g-3">
                            <input type="hidden" name="partido_id" value="<?php echo $partido_seleccionado['id']; ?>">

                            <div class="col-md-3">
                                <label for="sets_local" class="form-label">Sets
                                    <?php echo esc($partido_seleccionado['equipo_local']); ?></label>
                                <input type="number" class="form-control" id="sets_local" name="sets_local" min="0" max="5"
                                    value="<?php echo $partido_seleccionado['sets_local']; ?>" required>
                            </div>

                            <div class="col-md-3">
                                <label for="sets_visitante" class="form-label">Sets
                                    <?php echo esc($partido_seleccionado['equipo_visitante']); ?></label>
                                <input type="number" class="form-control" id="sets_visitante" name="sets_visitante" min="0"
                                    max="5" value="<?php echo $partido_seleccionado['sets_visitante']; ?>" required>
                            </div>

                            <div class="col-md-3">
                                <label for="puntos_local" class="form-label">Puntos totales
                                    <?php echo esc($partido_seleccionado['equipo_local']); ?></label>
                                <input type="number" class="form-control" id="puntos_local" name="puntos_local" min="0"
                                    value="<?php echo $partido_seleccionado['puntos_local']; ?>">
                            </div>

                            <div class="col-md-3">
                                <label for="puntos_visitante" class="form-label">Puntos totales
                                    <?php echo esc($partido_seleccionado['equipo_visitante']); ?></label>
                                <input type="number" class="form-control" id="puntos_visitante" name="puntos_visitante"
                                    min="0" value="<?php echo $partido_seleccionado['puntos_visitante']; ?>">
                            </div>

                            <div class="col-md-4">
                                <label for="estado" class="form-label">Estado del Partido</label>
                                <select id="estado" name="estado" class="form-select" required>
                                    <option value="programado" <?php echo $partido_seleccionado['estado'] === 'programado' ? 'selected' : ''; ?>>Programado</option>
                                    <option value="en_juego" <?php echo $partido_seleccionado['estado'] === 'en_juego' ? 'selected' : ''; ?>>En Juego</option>
                                    <option value="finalizado" <?php echo $partido_seleccionado['estado'] === 'finalizado' ? 'selected' : ''; ?>>Finalizado</option>
                                </select>
                            </div>

                            <div class="col-12 mt-2">
                                <button type="submit" name="actualizar_resultado" class="btn btn-primary me-2">
                                    <i class="bi bi-save me-1"></i>Actualizar Resultado
                                </button>
                                <a href="registrar_resultado.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <h5 class="mb-3">Seleccionar Partido para Registrar Resultado</h5>
                <?php if (count($partidos) > 0): ?>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Jornada</th>
                                            <th>Partido</th>
                                            <th>Resultado</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($partidos as $partido): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y H:i', strtotime($partido['fecha_hora'])); ?></td>
                                                <td><?php echo esc($partido['nombre_jornada'] ?: '-'); ?></td>
                                                <td><?php echo esc($partido['equipo_local']); ?> <strong>vs</strong>
                                                    <?php echo esc($partido['equipo_visitante']); ?></td>
                                                <td><?php echo $partido['sets_local']; ?> -
                                                    <?php echo $partido['sets_visitante']; ?></td>
                                                <td>
                                                    <?php if ($partido['estado'] === 'finalizado'): ?>
                                                        <span class="badge bg-success">Finalizado</span>
                                                    <?php elseif ($partido['estado'] === 'en_juego'): ?>
                                                        <span class="badge bg-warning text-dark">En Juego</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Programado</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="?partido_id=<?php echo $partido['id']; ?>"
                                                        class="btn btn-sm btn-outline-primary">Editar</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No hay partidos programados aún.</div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>