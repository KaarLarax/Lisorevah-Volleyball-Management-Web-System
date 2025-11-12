<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

// Obtener filtros
$filtro_tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'todas';
$filtro_referencia = isset($_GET['ref']) ? intval($_GET['ref']) : null;

// Construir query con filtros
$sql = "SELECT f.*,
        CASE
            WHEN f.tipo = 'jornada' THEN j.nombre_jornada
            WHEN f.tipo = 'equipo' THEN e.nombre_equipo
            ELSE 'General'
        END as nombre_referencia
        FROM fotos f
        LEFT JOIN jornadas j ON f.tipo = 'jornada' AND f.id_referencia = j.id
        LEFT JOIN equipos e ON f.tipo = 'equipo' AND f.id_referencia = e.id
        WHERE 1=1";

if ($filtro_tipo !== 'todas' && in_array($filtro_tipo, ['jornada', 'equipo', 'torneo', 'general'])) {
    $sql .= " AND f.tipo = :tipo";
}

if ($filtro_referencia) {
    $sql .= " AND f.id_referencia = :ref";
}

$sql .= " ORDER BY f.fecha_subida DESC";

$stmt = $pdo->prepare($sql);
if ($filtro_tipo !== 'todas' && in_array($filtro_tipo, ['jornada', 'equipo', 'torneo', 'general'])) {
    $stmt->bindParam(':tipo', $filtro_tipo);
}
if ($filtro_referencia) {
    $stmt->bindParam(':ref', $filtro_referencia);
}
$stmt->execute();
$fotos = $stmt->fetchAll();

// Obtener jornadas y equipos para filtros
$jornadas = $pdo->query("SELECT id, nombre_jornada AS nombre FROM jornadas ORDER BY nombre_jornada")->fetchAll();
$equipos = $pdo->query("SELECT id, nombre_equipo AS nombre FROM equipos ORDER BY nombre_equipo")->fetchAll();

$titulo_pagina = 'Galería de Fotos';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-5">
    <h1 class="text-center mb-4"><i class="bi bi-images"></i> Galería de Fotos</h1>

    <!-- Filtros -->
    <div class="card mb-4 shadow-purple">
        <div class="card-header">
            <i class="bi bi-funnel"></i> Filtros
        </div>
        <div class="card-body">
            <form method="GET" action="galeria.php" class="row g-3">
                <div class="col-md-4">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select">
                        <option value="todas" <?= $filtro_tipo === 'todas' ? 'selected' : '' ?>>Todas</option>
                        <option value="jornada" <?= $filtro_tipo === 'jornada' ? 'selected' : '' ?>>Jornadas</option>
                        <option value="equipo" <?= $filtro_tipo === 'equipo' ? 'selected' : '' ?>>Equipos</option>
                        <option value="torneo" <?= $filtro_tipo === 'torneo' ? 'selected' : '' ?>>Torneos</option>
                        <option value="general" <?= $filtro_tipo === 'general' ? 'selected' : '' ?>>General</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="ref" class="form-label">Específico</label>
                    <select name="ref" id="ref" class="form-select">
                        <option value="">Todos</option>
                        <optgroup label="Jornadas">
                            <?php foreach ($jornadas as $jornada): ?>
                                <option value="<?= $jornada['id'] ?>"
                                    <?= $filtro_referencia == $jornada['id'] ? 'selected' : '' ?>>
                                    <?= esc($jornada['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Equipos">
                            <?php foreach ($equipos as $equipo): ?>
                                <option value="<?= $equipo['id'] ?>"
                                    <?= $filtro_referencia == $equipo['id'] ? 'selected' : '' ?>>
                                    <?= esc($equipo['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (count($fotos) > 0): ?>
        <!-- Grid de fotos -->
        <div class="row g-4">
            <?php foreach ($fotos as $foto): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#modalFoto<?= $foto['id'] ?>">
                        <img src="<?= esc($foto['ruta_archivo']) ?>"
                             alt="<?= esc($foto['titulo']) ?>"
                             class="img-fluid">
                        <div class="gallery-overlay">
                            <h5 class="mb-1"><?= esc($foto['titulo']) ?></h5>
                            <p class="mb-0 small">
                                <span class="badge bg-light text-dark">
                                    <?= ucfirst($foto['tipo']) ?>
                                </span>
                                <?php if ($foto['nombre_referencia']): ?>
                                    - <?= esc($foto['nombre_referencia']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Modal para foto -->
                <div class="modal fade" id="modalFoto<?= $foto['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-primary-purple text-white">
                                <h5 class="modal-title"><?= esc($foto['titulo']) ?></h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="<?= esc($foto['ruta_archivo']) ?>"
                                     alt="<?= esc($foto['titulo']) ?>"
                                     class="img-fluid mb-3"
                                     style="max-height: 500px;">
                                <?php if ($foto['descripcion']): ?>
                                    <p class="text-muted"><?= nl2br(esc($foto['descripcion'])) ?></p>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="badge bg-secondary"><?= ucfirst($foto['tipo']) ?></span>
                                    <?php if ($foto['nombre_referencia']): ?>
                                        <span class="badge bg-primary"><?= esc($foto['nombre_referencia']) ?></span>
                                    <?php endif; ?>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i>
                                        <?= date('d/m/Y', strtotime($foto['fecha_subida'])) ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> No se encontraron fotos con los filtros seleccionados.
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
