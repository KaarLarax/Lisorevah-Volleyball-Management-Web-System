<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db_connect.php';

$equipo_id = isset($_GET['equipo_id']) ? (int)$_GET['equipo_id'] : 0;

if ($equipo_id > 0) {
    $stmt = $pdo->prepare('SELECT id, nombre, apellido, numero_camiseta, posicion FROM jugadores WHERE id_equipo = ? ORDER BY numero_camiseta, apellido, nombre');
    $stmt->execute([$equipo_id]);
    $jugadores = $stmt->fetchAll();
    echo json_encode($jugadores);
} else {
    echo json_encode([]);
}
exit;
?>
