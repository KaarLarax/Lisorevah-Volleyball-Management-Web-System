<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
require_role('equipo');

// Obtener el equipo del capitán
$stmt = $pdo->prepare("SELECT * FROM equipos WHERE id_usuario_capitan = ?");
$stmt->execute([$_SESSION['user_id']]);
$mi_equipo = $stmt->fetch();

if (!$mi_equipo) {
    die('Error: No se encontró el equipo asociado a tu usuario.');
}

$id_equipo = $mi_equipo['id'];

// Obtener todos los partidos del equipo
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
    WHERE p.id_equipo_local = ? OR p.id_equipo_visitante = ?
    ORDER BY p.fecha_hora DESC
");
$stmt->execute([$id_equipo, $id_equipo, $id_equipo]);
$todos_partidos = $stmt->fetchAll();

// Separar por estado
$programados = [];
$en_juego = [];
$finalizados = [];

foreach ($todos_partidos as $partido) {
    if ($partido['estado'] === 'programado') {
        $programados[] = $partido;
    } elseif ($partido['estado'] === 'en_juego') {
        $en_juego[] = $partido;
    } else {
        $finalizados[] = $partido;
    }
}

$titulo_pagina = 'Mis Partidos';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-calendar3"></i> Partidos de <?= esc($mi_equipo['nombre_equipo']) ?></h2>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>

            <!-- Tabs de navegación -->
            <ul class="nav nav-tabs mb-4" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#programados" type="button">
                        <i class="bi bi-clock"></i> Programados (<?= count($programados) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#en-juego" type="button">
                        <i class="bi bi-play-circle"></i> En Juego (<?= count($en_juego) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#finalizados" type="button">
                        <i class="bi bi-trophy"></i> Finalizados (<?= count($finalizados) ?>)
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Partidos Programados -->
                <div class="tab-pane fade show active" id="programados">
                    <?php if (count($programados) > 0): ?>
                        <div class="row g-3">
                            <?php foreach ($programados as $p): ?>
                                <div class="col-md-6">
                                    <div class="partido-card">
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="badge estado-programado">Programado</span>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i>
                                                <?= date('d/m/Y H:i', strtotime($p['fecha_hora'])) ?>
                                            </small>
                                        </div>

                                        <div class="text-center mb-3">
                                            <div class="h5 mb-2 <?= $p['tipo_equipo'] === 'local' ? 'text-primary-purple' : '' ?>">
                                                <?= esc($p['equipo_local']) ?>
                                            </div>
                                            <div class="text-muted my-2">vs</div>
                                            <div class="h5 mb-0 <?= $p['tipo_equipo'] === 'visitante' ? 'text-primary-purple' : '' ?>">
                                                <?= esc($p['equipo_visitante']) ?>
                                            </div>
                                        </div>

                                        <div class="small text-muted text-center">
                                            <?php if ($p['nombre_jornada']): ?>
                                                <div><i class="bi bi-trophy"></i> <?= esc($p['nombre_jornada']) ?></div>
                                            <?php endif; ?>
                                            <?php if ($p['nombre_cancha']): ?>
                                                <div><i class="bi bi-geo-alt"></i> <?= esc($p['nombre_cancha']) ?></div>
                                            <?php endif; ?>
                                            <?php if ($p['nombre_arbitro']): ?>
                                                <div><i class="bi bi-person-badge"></i> <?= esc($p['nombre_arbitro']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> No hay partidos programados.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Partidos En Juego -->
                <div class="tab-pane fade" id="en-juego">
                    <?php if (count($en_juego) > 0): ?>
                        <div class="row g-3">
                            <?php foreach ($en_juego as $p): ?>
                                <div class="col-md-6">
                                    <div class="partido-card border-warning">
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="badge estado-en-juego">En Juego</span>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i>
                                                <?= date('d/m/Y H:i', strtotime($p['fecha_hora'])) ?>
                                            </small>
                                        </div>

                                        <div class="text-center mb-3">
                                            <div class="h5 mb-2"><?= esc($p['equipo_local']) ?></div>
                                            <div class="partido-score mb-2">
                                                <?= $p['sets_local'] ?> - <?= $p['sets_visitante'] ?>
                                            </div>
                                            <div class="h5 mb-0"><?= esc($p['equipo_visitante']) ?></div>
                                        </div>

                                        <div class="small text-muted text-center">
                                            Puntos: <?= $p['puntos_local'] ?> - <?= $p['puntos_visitante'] ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> No hay partidos en juego actualmente.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Partidos Finalizados -->
                <div class="tab-pane fade" id="finalizados">
                    <?php if (count($finalizados) > 0): ?>
                        <div class="row g-3">
                            <?php foreach ($finalizados as $p): ?>
                                <?php
                                $ganamos = ($p['tipo_equipo'] === 'local' && $p['sets_local'] > $p['sets_visitante']) ||
                                          ($p['tipo_equipo'] === 'visitante' && $p['sets_visitante'] > $p['sets_local']);
                                ?>
                                <div class="col-md-6">
                                    <div class="partido-card <?= $ganamos ? 'border-success' : 'border-danger' ?>"
                                         style="border-left-width: 5px !important;">
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="badge <?= $ganamos ? 'bg-success' : 'bg-danger' ?>">
                                                <?= $ganamos ? '✓ Victoria' : '✗ Derrota' ?>
                                            </span>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i>
                                                <?= date('d/m/Y', strtotime($p['fecha_hora'])) ?>
                                            </small>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="text-end flex-fill">
                                                <strong><?= esc($p['equipo_local']) ?></strong>
                                            </div>
                                            <div class="px-4">
                                                <div class="partido-score">
                                                    <?= $p['sets_local'] ?> - <?= $p['sets_visitante'] ?>
                                                </div>
                                            </div>
                                            <div class="flex-fill">
                                                <strong><?= esc($p['equipo_visitante']) ?></strong>
                                            </div>
                                        </div>

                                        <div class="text-center small text-muted">
                                            Puntos: <?= $p['puntos_local'] ?> - <?= $p['puntos_visitante'] ?>
                                            <?php if ($p['nombre_jornada']): ?>
                                                | <?= esc($p['nombre_jornada']) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> No hay partidos finalizados aún.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
