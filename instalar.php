<?php
/**
 * Script de instalación rápida para VLMS
 *
 * Este script te ayuda a generar el hash de contraseña para el usuario admin.
 *
 * USO:
 * 1. Visita este archivo en tu navegador: http://localhost/final project/instalar.php
 * 2. Ingresa la contraseña deseada para el admin
 * 3. Copia el INSERT generado y ejecútalo en phpMyAdmin
 * 4. ¡IMPORTANTE! Elimina este archivo después de usarlo por seguridad
 */

$hash_generado = '';
$sql_insert = '';
$password_ingresada = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $password_ingresada = $_POST['password'];
    if (strlen($password_ingresada) >= 6) {
        $hash_generado = password_hash($password_ingresada, PASSWORD_DEFAULT);
        $sql_insert = "INSERT INTO usuarios (nombre_usuario, password_hash, rol) VALUES ('admin', '{$hash_generado}', 'admin');";
    } else {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador VLMS</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #856404;
        }
        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            color: #155724;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .sql-box {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            margin: 15px 0;
            overflow-x: auto;
        }
        .step {
            margin: 20px 0;
            padding-left: 30px;
            position: relative;
        }
        .step::before {
            content: "→";
            position: absolute;
            left: 0;
            font-size: 1.5rem;
            color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; color: #0056b3;">🏐 Instalador VLMS</h1>

        <div class="warning">
            <strong>⚠️ Seguridad:</strong> Elimina este archivo (<code>instalar.php</code>) después de completar la instalación.
        </div>

        <h2>Paso 1: Importar la Base de Datos</h2>
        <div class="step">
            Abre <strong>phpMyAdmin</strong> y ve a la pestaña <strong>"Importar"</strong>
        </div>
        <div class="step">
            Selecciona el archivo <code>database/schema.sql</code>
        </div>
        <div class="step">
            Haz clic en <strong>"Continuar"</strong> para crear la base de datos
        </div>

        <h2 style="margin-top: 30px;">Paso 2: Crear Usuario Administrador</h2>

        <?php if (isset($error)): ?>
            <div style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 4px; color: #721c24; margin-bottom: 20px;">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!$hash_generado): ?>
            <p>Ingresa la contraseña que quieres usar para el usuario <strong>admin</strong>:</p>
            <form method="POST">
                <div class="form-group">
                    <label for="password">Contraseña del Admin:</label>
                    <input type="password" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres">
                </div>
                <button type="submit">Generar SQL de Instalación</button>
            </form>
        <?php else: ?>
            <div class="success">
                ✅ <strong>¡SQL generado exitosamente!</strong>
            </div>

            <h3>Instrucciones:</h3>
            <div class="step">
                Copia el siguiente código SQL:
            </div>
            <div class="sql-box" id="sqlCode"><?php echo htmlspecialchars($sql_insert); ?></div>
            <button onclick="copiarSQL()" style="width: auto; padding: 10px 20px;">📋 Copiar SQL</button>

            <div class="step" style="margin-top: 20px;">
                Ve a <strong>phpMyAdmin</strong> → Base de datos <code>liga_voleibol</code> → pestaña <strong>"SQL"</strong>
            </div>
            <div class="step">
                Pega el código SQL y haz clic en <strong>"Continuar"</strong>
            </div>
            <div class="step">
                Inicia sesión en <a href="login.php" style="color: #0056b3; font-weight: bold;">login.php</a> con:
                <ul style="margin-top: 10px;">
                    <li><strong>Usuario:</strong> <code>admin</code></li>
                    <li><strong>Contraseña:</strong> <code><?php echo htmlspecialchars($password_ingresada); ?></code></li>
                </ul>
            </div>
            <div class="step">
                <strong style="color: #dc3545;">¡ELIMINA este archivo (instalar.php) por seguridad!</strong>
            </div>
        <?php endif; ?>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 0.9rem;">
            <p><strong>Nota:</strong> Si ya importaste la base de datos y creaste el usuario, puedes ir directamente a:</p>
            <p style="text-align: center; margin-top: 15px;">
                <a href="index.php" style="display: inline-block; padding: 10px 20px; background: #0056b3; color: #fff; text-decoration: none; border-radius: 4px;">
                    Ver Vista Pública
                </a>
                <a href="login.php" style="display: inline-block; padding: 10px 20px; background: #28a745; color: #fff; text-decoration: none; border-radius: 4px; margin-left: 10px;">
                    Iniciar Sesión
                </a>
            </p>
        </div>
    </div>

    <script>
        function copiarSQL() {
            const sqlText = document.getElementById('sqlCode').textContent;
            navigator.clipboard.writeText(sqlText).then(function() {
                alert('✅ SQL copiado al portapapeles. Ahora pégalo en phpMyAdmin.');
            }, function(err) {
                alert('Error al copiar. Por favor, selecciona y copia manualmente.');
            });
        }
    </script>
</body>
</html>
