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
$jornada_preseleccionada = isset($_GET['jornada']) ? (int)$_GET['jornada'] : 0;

// Procesar programación de partido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['programar'])) {
    $id_jornada = $_POST['id_jornada'] ?: null;
    $id_equipo_local = (int)$_POST['id_equipo_local'];
    $id_equipo_visitante = (int)$_POST['id_equipo_visitante'];
    $id_arbitro = $_POST['id_arbitro'] ?: null;
    $id_cancha = $_POST['id_cancha'] ?: null;
    $fecha_hora = $_POST['fecha_hora'];

    if ($id_equipo_local && $id_equipo_visitante && $fecha_hora && $id_equipo_local !== $id_equipo_visitante) {
        $stmt = $pdo->prepare('INSERT INTO partidos (id_jornada, id_equipo_local, id_equipo_visitante, id_arbitro, id_cancha, fecha_hora) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$id_jornada, $id_equipo_local, $id_equipo_visitante, $id_arbitro, $id_cancha, $fecha_hora]);
        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Partido programado exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    } else {
        $mensaje = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Error: Verifica que los equipos sean diferentes y la fecha sea válida.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
    }
}

// Obtener datos para los selects
$equipos = $pdo->query('SELECT id, nombre_equipo FROM equipos ORDER BY nombre_equipo')->fetchAll();
$canchas = $pdo->query('SELECT id, nombre_cancha FROM canchas ORDER BY nombre_cancha')->fetchAll();
$arbitros = $pdo->query('SELECT id, nombre, apellido FROM arbitros ORDER BY apellido, nombre')->fetchAll();
$jornadas = $pdo->query('SELECT j.id, j.nombre_jornada, t.nombre as torneo_nombre FROM jornadas j LEFT JOIN torneos t ON j.id_torneo = t.id ORDER BY j.id DESC')->fetchAll();

// Obtener partidos programados
$stmt = $pdo->query('
    SELECT p.*,
           el.nombre_equipo as equipo_local,
           ev.nombre_equipo as equipo_visitante,
           j.nombre_jornada,
           c.nombre_cancha,
           CONCAT(a.nombre, " ", a.apellido) as arbitro
    FROM partidos p
    LEFT JOIN equipos el ON p.id_equipo_local = el.id
    LEFT JOIN equipos ev ON p.id_equipo_visitante = ev.id
    LEFT JOIN jornadas j ON p.id_jornada = j.id
    LEFT JOIN canchas c ON p.id_cancha = c.id
    LEFT JOIN arbitros a ON p.id_arbitro = a.id
    ORDER BY p.fecha_hora DESC
    LIMIT 20
');
$partidos = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Programar Nuevo Partido</h5>
                </div>
                <div class="card-body">
                    <?php echo $mensaje; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="id_jornada" class="form-label">Jornada</label>
                            <select id="id_jornada" name="id_jornada" class="form-select">
                                <option value="">-- Sin jornada asignada --</option>
                                <?php foreach ($jornadas as $jornada): ?>
                                    <option value="<?php echo $jornada['id']; ?>" <?php echo ($jornada_preseleccionada == $jornada['id']) ? 'selected' : ''; ?>>
                                        <?php echo esc($jornada['nombre_jornada']); ?>
                                        <?php if ($jornada['torneo_nombre']): ?>
                                            - <?php echo esc($jornada['torneo_nombre']); ?>
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_equipo_local" class="form-label">Equipo Local</label>
                                <select id="id_equipo_local" name="id_equipo_local" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                    <?php foreach ($equipos as $equipo): ?>
                                        <option value="<?php echo $equipo['id']; ?>"><?php echo esc($equipo['nombre_equipo']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="id_equipo_visitante" class="form-label">Equipo Visitante</label>
                                <select id="id_equipo_visitante" name="id_equipo_visitante" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                    <?php foreach ($equipos as $equipo): ?>
                                        <option value="<?php echo $equipo['id']; ?>"><?php echo esc($equipo['nombre_equipo']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="id_cancha" class="form-label">Cancha</label>
                            <select id="id_cancha" name="id_cancha" class="form-select">
                                <option value="">-- Sin cancha asignada --</option>
                                <?php foreach ($canchas as $cancha): ?>
                                    <option value="<?php echo $cancha['id']; ?>"><?php echo esc($cancha['nombre_cancha']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_arbitro" class="form-label">Árbitro</label>
                            <select id="id_arbitro" name="id_arbitro" class="form-select">
                                <option value="">-- Sin árbitro asignado --</option>
                                <?php foreach ($arbitros as $arbitro): ?>
                                    <option value="<?php echo $arbitro['id']; ?>"><?php echo esc($arbitro['nombre'] . ' ' . $arbitro['apellido']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_hora" class="form-label">Fecha y Hora</label>
                            <input type="datetime-local" id="fecha_hora" name="fecha_hora" class="form-control" required>
                        </div>

                        <button type="submit" name="programar" class="btn btn-primary w-100">
                            <i class="bi bi-calendar-check me-2"></i>Programar Partido
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Últimos Partidos Programados</h5>
                </div>
                <div class="card-body">
                    <?php if (count($partidos) > 0): ?>
                        <div class="list-group">
                            <?php foreach ($partidos as $partido): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                <span class="badge bg-primary"><?php echo esc($partido['equipo_local']); ?></span>
                                                vs
                                                <span class="badge bg-info text-dark"><?php echo esc($partido['equipo_visitante']); ?></span>
                                            </h6>
                                            <p class="mb-1 small">
                                                <i class="bi bi-calendar3 me-1"></i><?php echo date('d/m/Y H:i', strtotime($partido['fecha_hora'])); ?>
                                                <?php if ($partido['nombre_jornada']): ?>
                                                    | <i class="bi bi-bookmark me-1"></i><?php echo esc($partido['nombre_jornada']); ?>
                                                <?php endif; ?>
                                            </p>
                                            <?php if ($partido['nombre_cancha'] || $partido['arbitro']): ?>
                                                <p class="mb-0 small text-muted">
                                                    <?php if ($partido['nombre_cancha']): ?>
                                                        <i class="bi bi-geo-alt me-1"></i><?php echo esc($partido['nombre_cancha']); ?>
                                                    <?php endif; ?>
                                                    <?php if ($partido['arbitro']): ?>
                                                        | <i class="bi bi-whistle me-1"></i><?php echo esc($partido['arbitro']); ?>
                                                    <?php endif; ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge bg-<?php echo $partido['estado'] === 'programado' ? 'warning' : ($partido['estado'] === 'en_juego' ? 'success' : 'secondary'); ?>">
                                            <?php echo esc($partido['estado']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-info-circle me-2"></i>No hay partidos programados aún.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Validación: evitar que se seleccione el mismo equipo como local y visitante
document.addEventListener('DOMContentLoaded', function() {
    const local = document.getElementById('id_equipo_local');
    const visitante = document.getElementById('id_equipo_visitante');

    function validarEquipos() {
        if (local.value && visitante.value && local.value === visitante.value) {
            alert('❌ No puedes seleccionar el mismo equipo como local y visitante.');
            visitante.value = '';
        }
    }

    if (local && visitante) {
        local.addEventListener('change', validarEquipos);
        visitante.addEventListener('change', validarEquipos);
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
