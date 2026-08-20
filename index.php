<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once("config/conexion.php");
session_start();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        
        // Verificación sencilla de contraseña
        if ($password == $usuario['password']) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "El correo no está registrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remodel360 - Iniciar Sesión</title>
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
                linear-gradient(135deg, rgba(15, 41, 67, 0.82), rgba(0, 123, 255, 0.45)),
                url('uploads/fondo.JPG') center/cover no-repeat;
        }
        .login-shell { width: min(100%, 420px); }
        .login-card {
            background: rgba(255, 255, 255, 0.94);
            padding: 32px;
            border-radius: 24px;
            box-shadow: 0 16px 40px rgba(0,0,0,0.18);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.7);
        }
        .brand { text-align: center; margin-bottom: 20px; }
        .brand h2 { color: #1f3d4a; margin: 0 0 8px; font-size: 30px; }
        .brand p { margin: 0; color: #6b7c89; font-size: 14px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #334; }
        .form-group input { width: 100%; padding: 10px 12px; box-sizing: border-box; border: 1px solid #d4dce6; border-radius: 10px; outline: none; }
        .form-group input:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.15); }
        .btn { width: 100%; padding: 12px; background: linear-gradient(135deg, #007bff, #0056b3); border: none; color: white; border-radius: 10px; cursor: pointer; font-size: 16px; font-weight: 600; transition: transform 0.2s ease; }
        .btn:hover { transform: translateY(-1px); }
        .error { color: #dc3545; font-size: 14px; text-align: center; margin-bottom: 10px; }
        .footer-link { text-align:center; margin-top:12px; font-size:14px; color:#555; }
        .footer-link a { color:#007bff; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>

<div class="login-shell">
    <div class="login-card">
        <div class="brand">
            <h2>Remodel360</h2>
            <p>Gestión elegante para proyectos de remodelación y diseño de interiores</p>
        </div>
        
        <?php if($mensaje != ""): ?>
            <p class="error"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="form-group">
                <label>Correo electrónico:</label>
                <input type="email" name="correo" required>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Ingresar</button>
        </form>
        <p class="footer-link">¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
    </div>
</div>

</body>
</html>
