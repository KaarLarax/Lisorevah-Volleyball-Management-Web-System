<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
require_role('admin');

$id_torneo = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id_torneo) {
    header('Location: gestionar_torneos.php');
    exit;
}

// Obtener información del torneo
$stmt = $pdo->prepare("SELECT * FROM torneos WHERE id = ?");
$stmt->execute([$id_torneo]);
$torneo = $stmt->fetch();

if (!$torneo) {
    header('Location: gestionar_torneos.php');
    exit;
}

// Obtener equipos del torneo
$stmt = $pdo->prepare("
    SELECT
        e.id,
        e.nombre_equipo,
        u.nombre_usuario as capitan,
        COUNT(DISTINCT j.id) as num_jugadores,
        COUNT(DISTINCT p.id) as num_partidos
    FROM equipos e
    LEFT JOIN usuarios u ON e.id_usuario_capitan = u.id
    LEFT JOIN jugadores j ON e.id = j.id_equipo
    LEFT JOIN partidos p ON (p.id_equipo_local = e.id OR p.id_equipo_visitante = e.id)
    LEFT JOIN jornadas jor ON p.id_jornada = jor.id AND jor.id_torneo = ?
    WHERE e.id_torneo = ?
    GROUP BY e.id
    ORDER BY e.nombre_equipo
");
$stmt->execute([$id_torneo, $id_torneo]);
$equipos = $stmt->fetchAll();

$titulo_pagina = 'Equipos del Torneo';
require_once __DIR__ . '/../includes/header.php';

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
        <div class="col-lg-11 mx-auto">
            <!-- Información del torneo -->
            <div class="card mb-4 shadow-purple">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-trophy-fill"></i>
                        <?= esc($torneo['nombre']) ?>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Tipo:</strong><br>
                            <?= $tipo_labels[$torneo['tipo']] ?? $torneo['tipo'] ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Estado:</strong><br>
                            <span class="badge bg-<?= $torneo['estado'] === 'en_curso' ? 'warning' : ($torneo['estado'] === 'finalizado' ? 'success' : 'secondary') ?>">
                                <?= ucfirst(str_replace('_', ' ', $torneo['estado'])) ?>
                            </span>
                        </div>
                        <div class="col-md-3">
                            <strong>Fechas:</strong><br>
                            <?= date('d/m/Y', strtotime($torneo['fecha_inicio'])) ?> -
                            <?= date('d/m/Y', strtotime($torneo['fecha_fin'])) ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Equipos:</strong><br>
                            <?= count($equipos) ?> / <?= $torneo['max_equipos'] ?>
                        </div>
                    </div>
                    <?php if ($torneo['descripcion']): ?>
                        <hr>
                        <p class="mb-0 text-muted"><em><?= esc($torneo['descripcion']) ?></em></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Lista de equipos -->
            <div class="card shadow-purple">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-people-fill"></i>
                        Equipos Participantes (<?= count($equipos) ?>)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (count($equipos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">ID</th>
                                        <th>Nombre del Equipo</th>
                                        <th>Capitán</th>
                                        <th class="text-center">Jugadores</th>
                                        <th class="text-center">Partidos</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($equipos as $equipo): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary">#<?= $equipo['id'] ?></span>
                                            </td>
                                            <td>
                                                <strong><?= esc($equipo['nombre_equipo']) ?></strong>
                                            </td>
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
                                                <span class="badge bg-primary">
                                                    <?= $equipo['num_partidos'] ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="gestionar_jugadores.php?equipo_id=<?= $equipo['id'] ?>"
                                                   class="btn btn-sm btn-info text-white me-1"
                                                   title="Ver jugadores">
                                                    <i class="bi bi-person-lines-fill"></i>
                                                </a>
                                                <a href="ver_estadisticas_equipo.php?id=<?= $equipo['id'] ?>&torneo=<?= $id_torneo ?>"
                                                   class="btn btn-sm btn-success"
                                                   title="Ver estadísticas">
                                                    <i class="bi bi-bar-chart-fill"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Aún no hay equipos inscritos en este torneo. Los equipos se asignan al momento de crearlos.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-3">
                <a href="gestionar_torneos.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver a Torneos
                </a>
                <a href="gestionar_jornadas.php?torneo=<?= $id_torneo ?>" class="btn btn-primary">
                    <i class="bi bi-calendar3"></i> Ver Jornadas
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
