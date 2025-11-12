<?php
// 1. Iniciar la sesión
session_start();

// 2. Incluir la conexión a la BD
require_once '../includes/db_connect.php';

// 3. Verificar que los datos fueron enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 4. Buscar al usuario en la BD
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // 5. Verificar al usuario y la contraseña
    // usamos password_verify() porque las contraseñas DEBEN estar hasheadas
    // (Usa password_hash() cuando registres usuarios)
    if ($user && password_verify($password, $user['password_hash'])) {

        // 6. ¡Éxito! Guardar datos en la sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['nombre_usuario'];
        $_SESSION['user_rol'] = $user['rol'];

        // 7. Redirigir según el rol
        if ($user['rol'] == 'admin') {
            header("Location: ../admin/index.php");
        } elseif ($user['rol'] == 'equipo') {
            header("Location: ../equipo/index.php");
        } elseif ($user['rol'] == 'arbitro') {
            header("Location: ../arbitro/index.php");
        } else {
            header("Location: ../index.php");
        }
        exit;

    } else {
        // Error de autenticación
        // Idealmente, usa un parámetro GET para mostrar el error en login.php
        header("Location: ../login.php?error=1");
        exit;
    }
}
?>