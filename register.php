<?php
require_once("config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $correo = $conexion->real_escape_string($_POST['correo']);
    $password = $conexion->real_escape_string($_POST['password']);
    $rol = $conexion->real_escape_string($_POST['rol']);

    // Verificar que no exista el correo
    $sql_check = "SELECT id FROM usuarios WHERE correo = '$correo'";
    $resultado = $conexion->query($sql_check);

    if ($resultado->num_rows > 0) {
        $mensaje = "El correo ya está registrado.";
    } else {
        $sql_insert = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES ('$nombre', '$correo', '$password', '$rol')";
        if ($conexion->query($sql_insert)) {
            header("Location: index.php");
            exit();
        } else {
            $mensaje = "Error al registrar el usuario. Intenta nuevamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remodel360 - Registro</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background:
                linear-gradient(135deg, rgba(19, 57, 74, 0.82), rgba(40, 167, 69, 0.4)),
                url('uploads/fondo.JPG') center/cover no-repeat;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 32px;
            border-radius: 24px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.18);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.7);
            width: min(100%, 360px);
        }
        .register-card h2 { text-align: center; color: #1f3d4a; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #334; }
        .form-group input, .form-group select { width: 100%; padding: 10px 12px; box-sizing: border-box; border: 1px solid #d4dce6; border-radius: 10px; outline: none; }
        .form-group input:focus, .form-group select:focus { border-color: #28a745; box-shadow: 0 0 0 3px rgba(40,167,69,0.15); }
        .btn { width: 100%; padding: 12px; background: linear-gradient(135deg, #28a745, #1e7e34); border: none; color: white; border-radius: 10px; cursor: pointer; font-size: 16px; font-weight: 600; }
        .btn:hover { transform: translateY(-1px); }
        .error { color: #dc3545; font-size: 14px; text-align: center; margin-bottom: 10px; }
        .back-link { text-align: center; margin-top: 12px; font-size: 14px; }
        .back-link a { color: #007bff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Registro de Usuario</h2>
    <?php if($mensaje != ""): ?>
        <p class="error"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Correo electrónico:</label>
            <input type="email" name="correo" required>
        </div>
        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Rol:</label>
            <select name="rol" required>
                <option value="cliente">Cliente</option>
                <option value="disenador">Diseñador</option>
            </select>
        </div>
        <button type="submit" class="btn">Registrar</button>
    </form>
    <div class="back-link">
        <a href="index.php">Volver al inicio de sesión</a>
    </div>
</div>

</body>
</html>