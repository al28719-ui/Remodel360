<?php
session_start();
require_once("config/conexion.php");

// Proteger ruta
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION['nombre'];
$rol = $_SESSION['rol'];
$usuario_id = $_SESSION['usuario_id'];

// Obtener proyectos de la base de datos
if ($rol == 'cliente') {
    $sql = "SELECT * FROM proyectos WHERE cliente_id = $usuario_id";
} else {
    $sql = "SELECT p.*, u.nombre AS nombre_cliente FROM proyectos p JOIN usuarios u ON p.cliente_id = u.id";
}
$resultado_proyectos = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remodel360 - Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background:
                linear-gradient(135deg, rgba(18, 47, 67, 0.82), rgba(0, 123, 255, 0.38)),
                url('uploads/fondo.JPG') center/cover no-repeat;
            color: #203040;
        }
        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 18px 22px;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.14);
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.7);
        }
        .header h1 { margin: 0; font-size: 22px; color: #1f3d4a; }
        .user-info { font-size: 14px; color: #607080; }
        .badge { background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .logout-btn, .register-btn { color: white; text-decoration: none; padding: 8px 12px; border-radius: 10px; font-size: 14px; margin-left: 10px; }
        .logout-btn { background: #dc3545; }
        .register-btn { background: #28a745; }
        .header-actions { display: flex; align-items: center; }
        
        .content { margin-top: 22px; }
        .hero-banner {
            background: rgba(255, 255, 255, 0.92);
            padding: 18px 20px;
            border-radius: 18px;
            box-shadow: 0 10px 24px rgba(0,0,0,0.12);
            margin-bottom: 18px;
            border: 1px solid rgba(255,255,255,0.7);
        }
        .hero-banner h2 { margin: 0 0 6px; color: #1f3d4a; }
        .hero-banner p { margin: 0; color: #607080; }
        .card { background: rgba(255, 255, 255, 0.95); padding: 20px; border-radius: 16px; box-shadow: 0 10px 24px rgba(0,0,0,0.12); margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.7); }
        .card h3 { margin-top: 0; color: #1f3d4a; }
        
        .budget-grid { display: flex; gap: 20px; margin-top: 15px; flex-wrap: wrap; }
        .budget-box { background: #eef2f7; padding: 15px; border-radius: 10px; flex: 1; text-align: center; min-width: 220px; }
        .budget-box span { display: block; font-size: 12px; color: #64707d; margin-bottom: 5px; }
        .budget-box strong { font-size: 18px; color: #28a745; }
        .budget-box.real strong { color: #d9534f; }

        .form-avance { margin: 20px 0; background: #f8fbff; padding: 15px; border-radius: 10px; border: 1px solid #e0e0e0; }
        .form-avance input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; margin-top: 5px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 8px; }
        .btn-subir { background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>

<div class="header">
    <h1>Remodel360</h1>
    <div class="user-info">
        Hola, <strong><?php echo $nombre; ?></strong> 
        <span class="badge"><?php echo strtoupper($rol); ?></span>
    </div>
    <div class="header-actions">
        <a href="register.php" class="register-btn">Registrar Usuario</a>
        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
    </div>
</div>

<div class="content">
    <div class="hero-banner">
        <h2>Proyectos Activos</h2>
        <p>Visualiza avances, materiales y movimientos de cada remodelación con una vista más clara y elegante.</p>
    </div>

    <?php if ($resultado_proyectos && $resultado_proyectos->num_rows > 0): ?>
        <?php while($proyecto = $resultado_proyectos->fetch_assoc()): ?>
            <div class="card">
                <h3><?php echo $proyecto['nombre_proyecto']; ?> (<?php echo $proyecto['zona']; ?>)</h3>
                <?php if($rol == 'disenador'): ?>
                    <p><strong>Cliente:</strong> <?php echo $proyecto['nombre_cliente']; ?></p>
                <?php endif; ?>
                <p><strong>Fecha de Inicio:</strong> <?php echo $proyecto['fecha_inicio']; ?></p>
                
                <div class="budget-grid">
                    <div class="budget-box">
                        <span>PRESUPUESTO ESTIMADO</span>
                        <strong>$<?php echo number_format($proyecto['presupuesto_estimado'], 2); ?></strong>
                    </div>
                    <div class="budget-box real">
                        <span>GASTO REAL ACTUAL</span>
                        <strong>$<?php echo number_format($proyecto['presupuesto_real'], 2); ?></strong>
                    </div>
                </div>

                <!-- SECCIÓN DE BITÁCORA Y AVANCES -->
                <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
                <h4>Bitácora de Avances</h4>

                <?php if($rol == 'disenador'): ?>
                    <div class="form-avance">
                        <form action="subir_avance.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="proyecto_id" value="<?php echo $proyecto['id']; ?>">
                            
                            <label style="font-size:13px; font-weight:bold;">Descripción del avance:</label>
                            <input type="text" name="descripcion" placeholder="Ej: Instalación de piso y tubería" required>
                            
                            <label style="font-size:13px; font-weight:bold; display:block; margin-bottom:5px;">Fotografía de la obra:</label>
                            <input type="file" name="foto" accept="image/*" required style="margin-bottom:10px;">
                            
                            <br>
                            <button type="submit" class="btn-subir">Publicar Avance</button>
                        </form>
                    </div>
                <?php endif; ?>

                <!-- Fotos subidas -->
                <?php
                $p_id = $proyecto['id'];
                $sql_avances = "SELECT * FROM avances WHERE proyecto_id = $p_id ORDER BY fecha_publicacion DESC";
                $res_avances = $conexion->query($sql_avances);
                ?>

                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <?php if ($res_avances && $res_avances->num_rows > 0): ?>
                        <?php while($av = $res_avances->fetch_assoc()): ?>
                            <div style="border: 1px solid #ddd; border-radius: 6px; padding: 10px; width: 200px; background:#fff;">
                                <img src="uploads/<?php echo $av['imagen_foto']; ?>" style="width: 100%; height: 130px; object-fit: cover; border-radius: 4px;">
                                <p style="font-size: 13px; margin: 8px 0 4px 0; color: #333;"><?php echo $av['descripcion']; ?></p>
                                <small style="font-size: 10px; color: #888;"><?php echo $av['fecha_publicacion']; ?></small>
                            </div>
                            <!-- SECCIÓN DE CATÁLOGO DE MATERIALES -->
<hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
<h4>Catálogo de Materiales y Presupuesto</h4>

<?php 
$m_id = $proyecto['id'];
$sql_mat = "SELECT * FROM materiales WHERE proyecto_id = $m_id";
$res_mat = $conexion->query($sql_mat);
?>

<table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px;">
    <thead>
        <tr style="background: #f1f1f1; text-align: left;">
            <th style="padding: 8px; border: 1px solid #ddd;">Material</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Precio</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Estado</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($res_mat && $res_mat->num_rows > 0): ?>
            <?php while($mat = $res_mat->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 8px; border: 1px solid #ddd;"><?php echo $mat['nombre_material']; ?></td>
                    <td style="padding: 8px; border: 1px solid #ddd;">$<?php echo number_format($mat['precio'], 2); ?></td>
                    <td style="padding: 8px; border: 1px solid #ddd;">
                        <?php 
                            if($mat['estado'] == 'aprobado') echo '<span style="color:green; font-weight:bold;">Aprobado</span>';
                            elseif($mat['estado'] == 'rechazado') echo '<span style="color:red; font-weight:bold;">Rechazado</span>';
                            else echo '<span style="color:orange; font-weight:bold;">Pendiente</span>';
                        ?>
                    </td>
                    <td style="padding: 8px; border: 1px solid #ddd;">
                        <?php if($rol == 'cliente' && $mat['estado'] == 'pendiente'): ?>
                            <a href="procesar_material.php?id=<?php echo $mat['id']; ?>&accion=aprobar" style="background:#28a745; color:white; padding:4px 8px; text-decoration:none; border-radius:3px; font-size:12px;">Aprobar</a>
                            <a href="procesar_material.php?id=<?php echo $mat['id']; ?>&accion=rechazar" style="background:#dc3545; color:white; padding:4px 8px; text-decoration:none; border-radius:3px; font-size:12px; margin-left:5px;">Rechazar</a>
                        <?php else: ?>
                            <span style="color:#777; font-size:12px;">Sin acción</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="padding: 8px; border: 1px solid #ddd; text-align: center;">No hay materiales registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Formulario para que el Diseñador agregue materiales -->
<?php if($rol == 'disenador'): ?>
    <form action="procesar_material.php" method="POST" style="margin-top: 15px; background: #f9f9f9; padding: 10px; border-radius: 6px;">
        <input type="hidden" name="proyecto_id" value="<?php echo $proyecto['id']; ?>">
        <input type="hidden" name="accion" value="agregar">
        <div style="display: flex; gap: 10px;">
            <input type="text" name="nombre_material" placeholder="Nombre del material" required style="flex: 2; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
            <input type="number" step="0.01" name="precio" placeholder="Precio ($)" required style="flex: 1; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
            <button type="submit" style="background: #007bff; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">Agregar</button>
        </div>
    </form>
<?php endif; ?>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="font-size: 13px; color: #777;">No hay avances fotográficos subidos aún.</p>
                    <?php endif; ?>
                </div>

            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card">
            <p>No hay proyectos registrados aún.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>