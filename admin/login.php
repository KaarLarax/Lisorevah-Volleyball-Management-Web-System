<?php
session_start();

// Verificar si el usuario está logueado Y si es 'admin'
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] != 'admin') {
    // Si no, lo echamos al login
    header("Location: ../login.php");
    exit;
}

// Si llegó hasta aquí, es un admin validado.
include '../includes/header.php';
?>

<h2>Panel de Administración</h2>
<p>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>

<nav>
    <ul>
        <li><a href="gestionar_equipos.php">Gestionar Equipos</a></li>
        <li><a href="programar_partido.php">Programar Partidos</a></li>
        <li><a href="registrar_resultado.php">Registrar Resultados</a></li>
    </ul>
</nav>

<?php include '../includes/footer.php'; ?>