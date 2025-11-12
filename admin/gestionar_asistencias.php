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
$partido_id = isset($_GET['partido_id']) ? (int)$_GET['partido_id'] : 0;

// Procesar registro de asistencias
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_asistencias'])) {
    $id_partido = (int)$_POST['partido_id'];
    $asistencias = $_POST['asistencias'] ?? [];

    // Primero, eliminar las asistencias anteriores de este partido
    $stmt = $pdo->prepare('DELETE FROM asistencias WHERE id_partido = ?');
    $stmt->execute([$id_partido]);

    // Insertar las nuevas asistencias
    if (!empty($asistencias)) {
        $stmt = $pdo->prepare('INSERT INTO asistencias (id_partido, id_jugador, asistio) VALUES (?, ?, ?)');
        foreach ($asistencias as $id_jugador => $asistio) {
            $stmt->execute([$id_partido, $id_jugador, $asistio === 'true' ? 1 : 0]);
        }
        $mensaje = '<div style="color: green; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 15px;">✅ Asistencias guardadas exitosamente.</div>';
    }

    $partido_id = $id_partido;
}

// Obtener partidos
$stmt = $pdo->query('
    SELECT p.*,
           el.nombre_equipo as equipo_local,
           ev.nombre_equipo as equipo_visitante,
           el.id as id_equipo_local,
           ev.id as id_equipo_visitante,
           j.nombre_jornada
    FROM partidos p
    LEFT JOIN equipos el ON p.id_equipo_local = el.id
    LEFT JOIN equipos ev ON p.id_equipo_visitante = ev.id
    LEFT JOIN jornadas j ON p.id_jornada = j.id
    ORDER BY p.fecha_hora DESC
');
$partidos = $stmt->fetchAll();

// Si se seleccionó un partido
$partido_seleccionado = null;
$jugadores_local = [];
$jugadores_visitante = [];
$asistencias_registradas = [];

if ($partido_id > 0) {
    foreach ($partidos as $p) {
        if ($p['id'] == $partido_id) {
            $partido_seleccionado = $p;
            break;
        }
    }

    if ($partido_seleccionado) {
        // Obtener jugadores del equipo local
        $stmt = $pdo->prepare('
            SELECT id, nombre, apellido, numero_camiseta, posicion
            FROM jugadores
            WHERE id_equipo = ?
            ORDER BY numero_camiseta, apellido
        ');
        $stmt->execute([$partido_seleccionado['id_equipo_local']]);
        $jugadores_local = $stmt->fetchAll();

        // Obtener jugadores del equipo visitante
        $stmt->execute([$partido_seleccionado['id_equipo_visitante']]);
        $jugadores_visitante = $stmt->fetchAll();

        // Obtener asistencias ya registradas
        $stmt = $pdo->prepare('SELECT id_jugador, asistio FROM asistencias WHERE id_partido = ?');
        $stmt->execute([$partido_id]);
        $asistencias_temp = $stmt->fetchAll();
        foreach ($asistencias_temp as $a) {
            $asistencias_registradas[$a['id_jugador']] = $a['asistio'];
        }
    }
}
?>

<div class="admin-panel">
    <h2>Gestionar Asistencias</h2>

    <?php echo $mensaje; ?>

    <?php if ($partido_seleccionado): ?>
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="margin-top: 0;">Información del Partido</h3>
            <p><strong>Jornada:</strong> <?php echo esc($partido_seleccionado['nombre_jornada'] ?: 'Sin jornada'); ?></p>
            <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($partido_seleccionado['fecha_hora'])); ?></p>
            <p><strong>Partido:</strong> <?php echo esc($partido_seleccionado['equipo_local']); ?> vs <?php echo esc($partido_seleccionado['equipo_visitante']); ?></p>
            <p><strong>Resultado:</strong> <?php echo $partido_seleccionado['sets_local']; ?> - <?php echo $partido_seleccionado['sets_visitante']; ?></p>
        </div>

        <form method="POST">
            <input type="hidden" name="partido_id" value="<?php echo $partido_seleccionado['id']; ?>">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                <!-- Equipo Local -->
                <div>
                    <h3 style="background: #0056b3; color: #fff; padding: 10px; border-radius: 4px;">
                        <?php echo esc($partido_seleccionado['equipo_local']); ?> (Local)
                    </h3>

                    <?php if (count($jugadores_local) > 0): ?>
                        <table style="width: 100%; margin-top: 15px;">
                            <thead>
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 8px; text-align: left;">#</th>
                                    <th style="padding: 8px; text-align: left;">Jugador</th>
                                    <th style="padding: 8px; text-align: center;">Asistió</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jugadores_local as $jugador): ?>
                                    <?php
                                    $asistio = isset($asistencias_registradas[$jugador['id']])
                                        ? $asistencias_registradas[$jugador['id']]
                                        : 1; // Por defecto: asistió
                                    ?>
                                    <tr>
                                        <td style="padding: 8px;"><?php echo esc($jugador['numero_camiseta']); ?></td>
                                        <td style="padding: 8px;">
                                            <?php echo esc($jugador['nombre'] . ' ' . $jugador['apellido']); ?>
                                            <br>
                                            <small style="color: #666;"><?php echo esc($jugador['posicion']); ?></small>
                                        </td>
                                        <td style="padding: 8px; text-align: center;">
                                            <input type="checkbox"
                                                   name="asistencias[<?php echo $jugador['id']; ?>]"
                                                   value="true"
                                                   <?php echo $asistio ? 'checked' : ''; ?>
                                                   style="width: 20px; height: 20px; cursor: pointer;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="color: #666; padding: 20px; text-align: center;">No hay jugadores registrados en este equipo.</p>
                    <?php endif; ?>
                </div>

                <!-- Equipo Visitante -->
                <div>
                    <h3 style="background: #6c757d; color: #fff; padding: 10px; border-radius: 4px;">
                        <?php echo esc($partido_seleccionado['equipo_visitante']); ?> (Visitante)
                    </h3>

                    <?php if (count($jugadores_visitante) > 0): ?>
                        <table style="width: 100%; margin-top: 15px;">
                            <thead>
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 8px; text-align: left;">#</th>
                                    <th style="padding: 8px; text-align: left;">Jugador</th>
                                    <th style="padding: 8px; text-align: center;">Asistió</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jugadores_visitante as $jugador): ?>
                                    <?php
                                    $asistio = isset($asistencias_registradas[$jugador['id']])
                                        ? $asistencias_registradas[$jugador['id']]
                                        : 1; // Por defecto: asistió
                                    ?>
                                    <tr>
                                        <td style="padding: 8px;"><?php echo esc($jugador['numero_camiseta']); ?></td>
                                        <td style="padding: 8px;">
                                            <?php echo esc($jugador['nombre'] . ' ' . $jugador['apellido']); ?>
                                            <br>
                                            <small style="color: #666;"><?php echo esc($jugador['posicion']); ?></small>
                                        </td>
                                        <td style="padding: 8px; text-align: center;">
                                            <input type="checkbox"
                                                   name="asistencias[<?php echo $jugador['id']; ?>]"
                                                   value="true"
                                                   <?php echo $asistio ? 'checked' : ''; ?>
                                                   style="width: 20px; height: 20px; cursor: pointer;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="color: #666; padding: 20px; text-align: center;">No hay jugadores registrados en este equipo.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: center;">
                <button type="submit" name="guardar_asistencias" style="width: auto; padding: 12px 40px;">
                    💾 Guardar Asistencias
                </button>
                <a href="gestionar_asistencias.php" style="display: inline-block; margin-left: 10px; padding: 12px 40px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 4px;">
                    Cancelar
                </a>
            </div>
        </form>

        <div style="margin-top: 30px; padding: 15px; background: #e7f3ff; border-left: 4px solid #0056b3; border-radius: 4px;">
            <strong>💡 Instrucciones:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Marca las casillas de los jugadores que <strong>asistieron</strong> al partido</li>
                <li>Desmarca las casillas de los jugadores que <strong>NO asistieron</strong></li>
                <li>Por defecto, todos los jugadores están marcados como presentes</li>
                <li>Haz clic en "Guardar Asistencias" para registrar los cambios</li>
            </ul>
        </div>

    <?php else: ?>
        <h3>Seleccionar Partido para Gestionar Asistencias</h3>

        <?php if (count($partidos) > 0): ?>
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Fecha</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Jornada</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: left;">Partido</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Asistencias</th>
                        <th style="border: 1px solid #ddd; padding: 10px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($partidos as $partido): ?>
                        <?php
                        // Contar asistencias registradas
                        $stmt_count = $pdo->prepare('SELECT COUNT(*) as total FROM asistencias WHERE id_partido = ?');
                        $stmt_count->execute([$partido['id']]);
                        $count_asistencias = $stmt_count->fetch()['total'];
                        ?>
                        <tr>
                            <td style="border: 1px solid #ddd; padding: 10px;">
                                <?php echo date('d/m/Y H:i', strtotime($partido['fecha_hora'])); ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 10px;">
                                <?php echo esc($partido['nombre_jornada'] ?: '-'); ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 10px;">
                                <?php echo esc($partido['equipo_local']); ?> <strong>vs</strong> <?php echo esc($partido['equipo_visitante']); ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">
                                <?php if ($count_asistencias > 0): ?>
                                    <span style="background: #28a745; color: #fff; padding: 3px 8px; border-radius: 3px; font-size: 0.85rem;">
                                        ✓ <?php echo $count_asistencias; ?> registrada(s)
                                    </span>
                                <?php else: ?>
                                    <span style="background: #ffc107; color: #000; padding: 3px 8px; border-radius: 3px; font-size: 0.85rem;">
                                        ⚠ Sin registrar
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td style="border: 1px solid #ddd; padding: 10px; text-align: center;">
                                <a href="?partido_id=<?php echo $partido['id']; ?>" style="color: #0056b3; text-decoration: none; font-weight: bold;">
                                    📝 Gestionar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #666;">No hay partidos programados aún.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
// Marcar/desmarcar todos los jugadores de un equipo
document.addEventListener('DOMContentLoaded', function() {
    // Puedes agregar funcionalidad adicional aquí si lo necesitas
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
