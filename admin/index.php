<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
require_role('admin');

require_once __DIR__ . '/../includes/db_connect.php';

// Verificar si hay un torneo seleccionado en la sesión
$torneo_actual = $_SESSION['torneo_actual'] ?? null;

// Si se seleccionó un torneo, guardarlo en sesión
if (isset($_GET['seleccionar_torneo'])) {
    $id_torneo = intval($_GET['seleccionar_torneo']);
    $stmt = $pdo->prepare('SELECT * FROM torneos WHERE id = ?');
    $stmt->execute([$id_torneo]);
    $torneo = $stmt->fetch();

    if ($torneo) {
        $_SESSION['torneo_actual'] = [
            'id' => $torneo['id'],
            'nombre' => $torneo['nombre'],
            'tipo' => $torneo['tipo'],
            'estado' => $torneo['estado']
        ];
        header('Location: index.php');
        exit;
    }
}

// Si se quiere cambiar de torneo
if (isset($_GET['cambiar_torneo'])) {
    unset($_SESSION['torneo_actual']);
    header('Location: index.php');
    exit;
}

$titulo_pagina = 'Panel de Administración';
require_once __DIR__ . '/../includes/header.php';

// Si no hay torneo seleccionado, mostrar selector
if (!$torneo_actual) {
    $torneos = $pdo->query('
        SELECT t.*,
               COUNT(DISTINCT e.id) as equipos_inscritos,
               COUNT(DISTINCT j.id) as num_jornadas,
               COUNT(DISTINCT p.id) as num_partidos
        FROM torneos t
        LEFT JOIN equipos e ON t.id = e.id_torneo
        LEFT JOIN jornadas j ON t.id = j.id_torneo
        LEFT JOIN partidos p ON j.id = p.id_jornada
        GROUP BY t.id
        ORDER BY t.fecha_inicio DESC
    ')->fetchAll();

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
                <div class="text-center mb-5">
                    <h1 class="display-4 mb-3">
                        <i class="bi bi-trophy-fill text-warning"></i>
                        Panel de Administración
                    </h1>
                    <p class="lead text-muted">
                        Selecciona un torneo para comenzar a administrar
                    </p>
                </div>

                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Importante:</strong> Todo el sistema de administración funciona por torneo.
                    Selecciona el torneo que deseas gestionar y podrás administrar sus equipos, jornadas y partidos.
                </div>

                <?php if (count($torneos) > 0): ?>
                    <div class="row g-4">
                        <?php foreach ($torneos as $torneo): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm hover-shadow border-0">
                                    <div class="card-header bg-gradient-primary text-white">
                                        <h5 class="mb-0">
                                            <i class="bi bi-trophy me-2"></i>
                                            <?= esc($torneo['nombre']) ?>
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Tipo:</strong><br>
                                            <span class="badge bg-info text-white">
                                                <?= $tipo_labels[$torneo['tipo']] ?? $torneo['tipo'] ?>
                                            </span>
                                        </div>

                                        <div class="mb-3">
                                            <strong>Estado:</strong><br>
                                            <span
                                                class="badge bg-<?= $torneo['estado'] === 'en_curso' ? 'warning' : ($torneo['estado'] === 'finalizado' ? 'success' : 'secondary') ?>">
                                                <?= ucfirst(str_replace('_', ' ', $torneo['estado'])) ?>
                                            </span>
                                        </div>

                                        <div class="mb-3">
                                            <strong>Fechas:</strong><br>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar-event"></i>
                                                <?= date('d/m/Y', strtotime($torneo['fecha_inicio'])) ?><br>
                                                <i class="bi bi-calendar-check"></i>
                                                <?= date('d/m/Y', strtotime($torneo['fecha_fin'])) ?>
                                            </small>
                                        </div>

                                        <hr>

                                        <div class="row text-center mb-3">
                                            <div class="col-4">
                                                <div class="text-primary fw-bold"><?= $torneo['equipos_inscritos'] ?></div>
                                                <small class="text-muted">Equipos</small>
                                            </div>
                                            <div class="col-4">
                                                <div class="text-success fw-bold"><?= $torneo['num_jornadas'] ?></div>
                                                <small class="text-muted">Jornadas</small>
                                            </div>
                                            <div class="col-4">
                                                <div class="text-info fw-bold"><?= $torneo['num_partidos'] ?></div>
                                                <small class="text-muted">Partidos</small>
                                            </div>
                                        </div>

                                        <a href="?seleccionar_torneo=<?= $torneo['id'] ?>" class="btn btn-primary w-100">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>
                                            Administrar este Torneo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="text-center mt-5">
                        <a href="gestionar_torneos.php" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>
                            Crear Nuevo Torneo
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        No hay torneos creados.
                        <a href="gestionar_torneos.php" class="alert-link">Crea tu primer torneo</a> para comenzar.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>

    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// Si hay torneo seleccionado, mostrar panel de administración
$stmt = $pdo->prepare('
    SELECT
        (SELECT COUNT(*) FROM equipos WHERE id_torneo = ?) as total_equipos,
        (SELECT COUNT(*) FROM jornadas WHERE id_torneo = ?) as total_jornadas,
        (SELECT COUNT(*) FROM partidos p
         JOIN jornadas j ON p.id_jornada = j.id
         WHERE j.id_torneo = ?) as total_partidos,
        (SELECT COUNT(*) FROM partidos p
         JOIN jornadas j ON p.id_jornada = j.id
         WHERE j.id_torneo = ? AND p.estado = "programado") as partidos_pendientes
');
$stmt->execute([$torneo_actual['id'], $torneo_actual['id'], $torneo_actual['id'], $torneo_actual['id']]);
$stats = $stmt->fetch();

// Próximos partidos
$stmt = $pdo->prepare('
    SELECT p.*, j.nombre_jornada, j.numero_jornada,
           el.nombre_equipo as equipo_local,
           ev.nombre_equipo as equipo_visitante,
           c.nombre_cancha,
           CONCAT(a.nombre, " ", a.apellido) as arbitro
    FROM partidos p
    JOIN jornadas j ON p.id_jornada = j.id
    JOIN equipos el ON p.id_equipo_local = el.id
    JOIN equipos ev ON p.id_equipo_visitante = ev.id
    LEFT JOIN canchas c ON p.id_cancha = c.id
    LEFT JOIN arbitros a ON p.id_arbitro = a.id
    WHERE j.id_torneo = ? AND p.estado = "programado"
    ORDER BY p.fecha_hora ASC
    LIMIT 5
');
$stmt->execute([$torneo_actual['id']]);
$proximos_partidos = $stmt->fetchAll();

$tipo_labels = [
    'femenil' => '🚺 Femenil',
    'varonil' => '🚹 Varonil',
    'mixto_familiar' => '👨‍👩‍👧‍👦 Mixto Familiar',
    'mixto_libre' => '⚧ Mixto Libre',
    'relampago' => '⚡ Relámpago'
];
?>

<div class="container-fluid py-4">
    <!-- Header del torneo actual -->
    <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body text-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2">
                        <i class="bi bi-trophy-fill me-2"></i>
                        <?= esc($torneo_actual['nombre']) ?>
                    </h2>
                    <p class="mb-0">
                        <span class="badge bg-white text-dark me-2">
                            <?= $tipo_labels[$torneo_actual['tipo']] ?? $torneo_actual['tipo'] ?>
                        </span>
                        <span
                            class="badge bg-<?= $torneo_actual['estado'] === 'en_curso' ? 'warning' : ($torneo_actual['estado'] === 'finalizado' ? 'success' : 'light') ?> text-dark">
                            <?= ucfirst(str_replace('_', ' ', $torneo_actual['estado'])) ?>
                        </span>
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="?cambiar_torneo=1" class="btn btn-light">
                        <i class="bi bi-arrow-left-right me-2"></i>
                        Cambiar Torneo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill text-primary" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0"><?= $stats['total_equipos'] ?></h3>
                    <p class="text-muted mb-0">Equipos</p>
                    <a href="gestionar_equipos.php?torneo=<?= $torneo_actual['id'] ?>"
                        class="btn btn-sm btn-outline-primary mt-2">
                        Ver Equipos
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-event-fill text-success" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0"><?= $stats['total_jornadas'] ?></h3>
                    <p class="text-muted mb-0">Jornadas</p>
                    <a href="gestionar_jornadas.php?torneo=<?= $torneo_actual['id'] ?>"
                        class="btn btn-sm btn-outline-success mt-2">
                        Ver Jornadas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-flag-fill text-info" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0"><?= $stats['total_partidos'] ?></h3>
                    <p class="text-muted mb-0">Partidos</p>
                    <a href="gestionar_jornadas.php?torneo=<?= $torneo_actual['id'] ?>"
                        class="btn btn-sm btn-outline-info mt-2">
                        Ver Calendario
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-clock-fill text-warning" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-3 mb-0"><?= $stats['partidos_pendientes'] ?></h3>
                    <p class="text-muted mb-0">Pendientes</p>
                    <a href="registrar_resultado.php" class="btn btn-sm btn-outline-warning mt-2">
                        Registrar Resultados
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Menú de acciones rápidas -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-people-fill text-primary me-2"></i>
                        Gestión de Equipos
                    </h5>
                    <p class="card-text text-muted">Administra los equipos de este torneo</p>
                    <a href="gestionar_equipos.php?torneo=<?= $torneo_actual['id'] ?>" class="btn btn-primary">
                        <i class="bi bi-box-arrow-right me-2"></i>Ir a Equipos
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-calendar-event-fill text-success me-2"></i>
                        Gestión de Jornadas
                    </h5>
                    <p class="card-text text-muted">Organiza las jornadas y partidos</p>
                    <a href="gestionar_jornadas.php?torneo=<?= $torneo_actual['id'] ?>" class="btn btn-success">
                        <i class="bi bi-box-arrow-right me-2"></i>Ir a Jornadas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-trophy-fill text-warning me-2"></i>
                        Configuración del Torneo
                    </h5>
                    <p class="card-text text-muted">Edita la información del torneo</p>
                    <a href="gestionar_torneos.php" class="btn btn-warning">
                        <i class="bi bi-box-arrow-right me-2"></i>Ir a Torneos
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de utilidades generales -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0">
                <i class="bi bi-gear-fill me-2"></i>
                Utilidades Generales (No vinculadas a torneo)
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="gestionar_canchas.php" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-geo-alt-fill me-2"></i>Gestionar Canchas
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="gestionar_arbitros.php" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-person-badge-fill me-2"></i>Gestionar Árbitros
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="gestionar_galeria.php" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-images me-2"></i>Gestionar Galería
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="crear_capitan.php" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-person-plus me-2"></i>Gestionar Capitanes
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Próximos partidos -->
    <?php if (count($proximos_partidos) > 0): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-check me-2"></i>
                    Próximos Partidos
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Jornada</th>
                                <th>Fecha y Hora</th>
                                <th>Partido</th>
                                <th>Cancha</th>
                                <th>Árbitro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proximos_partidos as $partido): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">
                                            Jornada <?= $partido['numero_jornada'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($partido['fecha_hora'])) ?>
                                    </td>
                                    <td>
                                        <strong><?= esc($partido['equipo_local']) ?></strong>
                                        vs
                                        <strong><?= esc($partido['equipo_visitante']) ?></strong>
                                    </td>
                                    <td><?= esc($partido['nombre_cancha'] ?? 'Sin asignar') ?></td>
                                    <td><?= esc($partido['arbitro'] ?? 'Sin asignar') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            No hay partidos programados próximamente en este torneo.
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>