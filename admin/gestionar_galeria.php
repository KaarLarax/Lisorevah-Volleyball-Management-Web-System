<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
require_role('admin');

$mensaje = '';
$tipo_mensaje = '';

// Crear directorio de uploads si no existe
$upload_dir = __DIR__ . '/../uploads/galeria/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Procesar subida de foto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subir'])) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $tipo = $_POST['tipo'];
    $id_referencia = !empty($_POST['id_referencia']) ? intval($_POST['id_referencia']) : null;

    // Validar archivo
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $archivo = $_FILES['foto'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($extension, $extensiones_permitidas)) {
            // Generar nombre único
            $nombre_archivo = uniqid('foto_') . '.' . $extension;
            $ruta_destino = $upload_dir . $nombre_archivo;
            $ruta_relativa = '/uploads/galeria/' . $nombre_archivo;

            if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
                // Guardar en base de datos
                $stmt = $pdo->prepare("INSERT INTO fotos (titulo, descripcion, ruta_archivo, tipo, id_referencia)
                                      VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$titulo, $descripcion, $ruta_relativa, $tipo, $id_referencia]);

                $mensaje = 'Foto subida exitosamente.';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al mover el archivo.';
                $tipo_mensaje = 'danger';
            }
        } else {
            $mensaje = 'Formato de archivo no permitido. Use: ' . implode(', ', $extensiones_permitidas);
            $tipo_mensaje = 'danger';
        }
    } else {
        $mensaje = 'No se seleccionó ningún archivo o hubo un error en la subida.';
        $tipo_mensaje = 'danger';
    }
}

// Eliminar foto
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $pdo->prepare("SELECT ruta_archivo FROM fotos WHERE id = ?");
    $stmt->execute([$id]);
    $foto = $stmt->fetch();

    if ($foto) {
        // Eliminar archivo físico
        $archivo_completo = __DIR__ . '/..' . $foto['ruta_archivo'];
        if (file_exists($archivo_completo)) {
            unlink($archivo_completo);
        }

        // Eliminar de base de datos
        $stmt = $pdo->prepare("DELETE FROM fotos WHERE id = ?");
        $stmt->execute([$id]);

        $mensaje = 'Foto eliminada exitosamente.';
        $tipo_mensaje = 'success';
    }
}

// Obtener todas las fotos
$fotos = $pdo->query("SELECT f.*,
    CASE
        WHEN f.tipo = 'jornada' THEN j.nombre_jornada
        WHEN f.tipo = 'equipo' THEN e.nombre_equipo
        ELSE 'General'
    END as nombre_referencia
    FROM fotos f
    LEFT JOIN jornadas j ON f.tipo = 'jornada' AND f.id_referencia = j.id
    LEFT JOIN equipos e ON f.tipo = 'equipo' AND f.id_referencia = e.id
    ORDER BY f.fecha_subida DESC")->fetchAll();

// Obtener jornadas y equipos para el formulario
$jornadas = $pdo->query("SELECT id, nombre_jornada AS nombre FROM jornadas ORDER BY nombre_jornada")->fetchAll();
$equipos = $pdo->query("SELECT id, nombre_equipo AS nombre FROM equipos ORDER BY nombre_equipo")->fetchAll();

$titulo_pagina = 'Gestionar Galería';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h2 class="mb-4"><i class="bi bi-image"></i> Gestionar Galería de Fotos</h2>

            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show">
                    <?= esc($mensaje) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Formulario de subida -->
            <div class="card mb-4 shadow-purple">
                <div class="card-header">
                    <i class="bi bi-cloud-upload"></i> Subir Nueva Foto
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="titulo" class="form-label">Título *</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tipo" class="form-label">Tipo *</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="general">General</option>
                                    <option value="jornada">Jornada</option>
                                    <option value="equipo">Equipo</option>
                                    <option value="torneo">Torneo</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                        </div>

                        <div class="mb-3" id="referencia-container" style="display: none;">
                            <label for="id_referencia" class="form-label">Seleccionar</label>
                            <select class="form-select" id="id_referencia" name="id_referencia">
                                <option value="">-- Ninguno --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Archivo de Foto *</label>
                            <input type="file" class="form-control" id="foto" name="foto"
                                   accept="image/jpeg,image/png,image/gif,image/webp" required>
                            <div class="form-text">Formatos permitidos: JPG, PNG, GIF, WEBP. Máximo 5MB.</div>
                        </div>

                        <button type="submit" name="subir" class="btn btn-primary">
                            <i class="bi bi-upload"></i> Subir Foto
                        </button>
                    </form>
                </div>
            </div>

            <!-- Lista de fotos -->
            <div class="card shadow-purple">
                <div class="card-header">
                    <i class="bi bi-images"></i> Fotos Subidas (<?= count($fotos) ?>)
                </div>
                <div class="card-body">
                    <?php if (count($fotos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Miniatura</th>
                                        <th>Título</th>
                                        <th>Tipo</th>
                                        <th>Referencia</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fotos as $foto): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= esc($foto['ruta_archivo']) ?>"
                                                     alt="<?= esc($foto['titulo']) ?>"
                                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                            </td>
                                            <td>
                                                <strong><?= esc($foto['titulo']) ?></strong>
                                                <?php if ($foto['descripcion']): ?>
                                                    <br><small class="text-muted"><?= esc(substr($foto['descripcion'], 0, 50)) ?>...</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary"><?= ucfirst($foto['tipo']) ?></span>
                                            </td>
                                            <td><?= $foto['nombre_referencia'] ? esc($foto['nombre_referencia']) : '-' ?></td>
                                            <td><?= date('d/m/Y', strtotime($foto['fecha_subida'])) ?></td>
                                            <td>
                                                <a href="?eliminar=<?= $foto['id'] ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('¿Está seguro de eliminar esta foto?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">No hay fotos subidas aún.</p>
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

<script>
// Datos para el selector dinámico
const jornadas = <?= json_encode($jornadas) ?>;
const equipos = <?= json_encode($equipos) ?>;

document.getElementById('tipo').addEventListener('change', function() {
    const tipo = this.value;
    const container = document.getElementById('referencia-container');
    const select = document.getElementById('id_referencia');

    // Limpiar opciones
    select.innerHTML = '<option value="">-- Ninguno --</option>';

    if (tipo === 'jornada') {
        container.style.display = 'block';
        jornadas.forEach(j => {
            const option = document.createElement('option');
            option.value = j.id;
            option.textContent = j.nombre;
            select.appendChild(option);
        });
    } else if (tipo === 'equipo') {
        container.style.display = 'block';
        equipos.forEach(e => {
            const option = document.createElement('option');
            option.value = e.id;
            option.textContent = e.nombre;
            select.appendChild(option);
        });
    } else {
        container.style.display = 'none';
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
