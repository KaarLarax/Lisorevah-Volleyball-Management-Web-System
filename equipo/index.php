<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
require_role('equipo');

// Obtener información del equipo del capitán
$stmt = $pdo->prepare("
    SELECT e.*
    FROM equipos e
    WHERE e.id_usuario_capitan = ?
");
$stmt->execute([$_SESSION['user_id']]);
$mi_equipo = $stmt->fetch();

if (!$mi_equipo) {
    die('Error: No se encontró el equipo asociado a tu usuario.');
}

$id_equipo = $mi_equipo['id'];

// Obtener jugadores del equipo
$stmt = $pdo->prepare("
    SELECT * FROM jugadores
    WHERE id_equipo = ?
    ORDER BY numero_camiseta
");
$stmt->execute([$id_equipo]);
$jugadores = $stmt->fetchAll();

// Obtener próximos partidos del equipo
$stmt = $pdo->prepare("
    SELECT p.*,
           CASE
               WHEN p.id_equipo_local = ? THEN 'local'
               ELSE 'visitante'
           END as tipo_equipo,
           el.nombre_equipo AS equipo_local,
           ev.nombre_equipo AS equipo_visitante,
           c.nombre_cancha,
           j.nombre_jornada,
           CONCAT(a.nombre, ' ', a.apellido) AS nombre_arbitro
    FROM partidos p
    LEFT JOIN equipos el ON p.id_equipo_local = el.id
    LEFT JOIN equipos ev ON p.id_equipo_visitante = ev.id
    LEFT JOIN canchas c ON p.id_cancha = c.id
    LEFT JOIN jornadas j ON p.id_jornada = j.id
    LEFT JOIN arbitros a ON p.id_arbitro = a.id
    WHERE (p.id_equipo_local = ? OR p.id_equipo_visitante = ?)
      AND p.estado != 'finalizado'
    ORDER BY p.fecha_hora ASC
    LIMIT 5
");
$stmt->execute([$id_equipo, $id_equipo, $id_equipo]);
$proximos_partidos = $stmt->fetchAll();

// Obtener últimos resultados
$stmt = $pdo->prepare("
    SELECT p.*,
           CASE
               WHEN p.id_equipo_local = ? THEN 'local'
               ELSE 'visitante'
           END as tipo_equipo,
           el.nombre_equipo AS equipo_local,
           ev.nombre_equipo AS equipo_visitante,
           c.nombre_cancha,
           j.nombre_jornada
    FROM partidos p
    LEFT JOIN equipos el ON p.id_equipo_local = el.id
    LEFT JOIN equipos ev ON p.id_equipo_visitante = ev.id
    LEFT JOIN canchas c ON p.id_cancha = c.id
    LEFT JOIN jornadas j ON p.id_jornada = j.id
    WHERE (p.id_equipo_local = ? OR p.id_equipo_visitante = ?)
      AND p.estado = 'finalizado'
    ORDER BY p.fecha_hora DESC
    LIMIT 5
");
$stmt->execute([$id_equipo, $id_equipo, $id_equipo]);
$resultados = $stmt->fetchAll();

// Estadísticas básicas
$total_jugadores = count($jugadores);
$partidos_jugados = count($resultados);
$partidos_pendientes = count($proximos_partidos);

$titulo_pagina = 'Panel de Capitán';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2><i class="bi bi-shield-fill text-primary-purple"></i> <?= esc($mi_equipo['nombre_equipo']) ?></h2>
                    <p class="text-muted mb-0">Bienvenido, <strong><?= esc($_SESSION['username']) ?></strong> (Capitán)</p>
                </div>
                <div>
                    <a href="../auth/logout.php" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjetas de estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-purple">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Jugadores</h6>
                            <h3 class="mb-0"><?= $total_jugadores ?></h3>
                        </div>
                        <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white shadow-purple">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Partidos Jugados</h6>
                            <h3 class="mb-0"><?= $partidos_jugados ?></h3>
                        </div>
                        <i class="bi bi-trophy-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-purple">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-dark-50 mb-1">Próximos Partidos</h6>
                            <h3 class="mb-0"><?= $partidos_pendientes ?></h3>
                        </div>
                        <i class="bi bi-calendar-event-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Próximos partidos -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-purple">
                <div class="card-header">
                    <i class="bi bi-calendar-check"></i> Próximos Partidos
                </div>
                <div class="card-body">
                    <?php if (count($proximos_partidos) > 0): ?>
                        <?php foreach ($proximos_partidos as $partido): ?>
                            <div class="partido-card mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge <?= $partido['estado'] === 'programado' ? 'estado-programado' : 'estado-en-juego' ?>">
                                        <?= ucfirst(str_replace('_', ' ', $partido['estado'])) ?>
                                    </span>
                                    <small class="text-muted">
                                        <i class="bi bi-clock"></i>
                                        <?= date('d/m/Y H:i', strtotime($partido['fecha_hora'])) ?>
                                    </small>
                                </div>

                                <div class="text-center mb-2">
                                    <strong class="<?= $partido['tipo_equipo'] === 'local' ? 'text-primary-purple' : '' ?>">
                                        <?= esc($partido['equipo_local']) ?>
                                    </strong>
                                    <span class="mx-2">vs</span>
                                    <strong class="<?= $partido['tipo_equipo'] === 'visitante' ? 'text-primary-purple' : '' ?>">
                                        <?= esc($partido['equipo_visitante']) ?>
                                    </strong>
                                </div>

                                <div class="text-center small text-muted">
                                    <?php if ($partido['nombre_cancha']): ?>
                                        <i class="bi bi-geo-alt"></i> <?= esc($partido['nombre_cancha']) ?>
                                    <?php endif; ?>
                                    <?php if ($partido['nombre_jornada']): ?>
                                        | <?= esc($partido['nombre_jornada']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <a href="mis_partidos.php" class="btn btn-sm btn-outline-primary w-100">
                            Ver todos los partidos <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No hay partidos programados</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Últimos resultados -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-purple">
                <div class="card-header">
                    <i class="bi bi-trophy"></i> Últimos Resultados
                </div>
                <div class="card-body">
                    <?php if (count($resultados) > 0): ?>
                        <?php foreach ($resultados as $partido): ?>
                            <?php
                            $ganamos = ($partido['tipo_equipo'] === 'local' && $partido['sets_local'] > $partido['sets_visitante']) ||
                                      ($partido['tipo_equipo'] === 'visitante' && $partido['sets_visitante'] > $partido['sets_local']);
                            ?>
                            <div class="partido-card mb-3 <?= $ganamos ? 'border-success' : 'border-danger' ?>"
                                 style="border-left-width: 4px !important;">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge <?= $ganamos ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $ganamos ? 'Victoria' : 'Derrota' ?>
                                    </span>
                                    <small class="text-muted">
                                        <?= date('d/m/Y', strtotime($partido['fecha_hora'])) ?>
                                    </small>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-end flex-fill">
                                        <strong><?= esc($partido['equipo_local']) ?></strong>
                                    </div>
                                    <div class="px-3 text-center">
                                        <span class="h5 mb-0">
                                            <?= $partido['sets_local'] ?> - <?= $partido['sets_visitante'] ?>
                                        </span>
                                    </div>
                                    <div class="flex-fill">
                                        <strong><?= esc($partido['equipo_visitante']) ?></strong>
                                    </div>
                                </div>

                                <div class="text-center small text-muted mt-1">
                                    Puntos: <?= $partido['puntos_local'] ?> - <?= $partido['puntos_visitante'] ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No hay resultados registrados</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Plantel de jugadores -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-purple">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people"></i> Plantel de Jugadores</span>
                    <span class="text-muted small">
                        <i class="bi bi-info-circle"></i> Solo el administrador puede gestionar jugadores
                    </span>
                </div>
                <div class="card-body">
                    <?php if (count($jugadores) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Posición</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jugadores as $jugador): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary-purple">
                                                    <?= $jugador['numero_camiseta'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong><?= esc($jugador['nombre'] . ' ' . $jugador['apellido']) ?></strong>
                                            </td>
                                            <td><?= esc($jugador['posicion'] ?: 'Sin posición') ?></td>
                                            <td>
                                                <span class="badge bg-success">Activo</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center mb-0">
                            <i class="bi bi-info-circle"></i>
                            No hay jugadores registrados. El administrador debe agregar jugadores desde el panel de administración.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>