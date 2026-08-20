<?php
session_start();
require_once("config/conexion.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$rol = $_SESSION['rol'];

// Si el diseñador agrega un material
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion']) && $_POST['accion'] == 'agregar' && $rol == 'disenador') {
    $proyecto_id = $_POST['proyecto_id'];
    $nombre_material = $_POST['nombre_material'];
    $precio = $_POST['precio'];

    $sql = "INSERT INTO materiales (proyecto_id, nombre_material, precio, estado) VALUES ($proyecto_id, '$nombre_material', $precio, 'pendiente')";
    $conexion->query($sql);
    
    header("Location: dashboard.php");
    exit();
}

// Si el cliente aprueba o rechaza
if (isset($_GET['id']) && isset($_GET['accion']) && $rol == 'cliente') {
    $material_id = $_GET['id'];
    $accion = $_GET['accion'];

    $nuevo_estado = ($accion == 'aprobar') ? 'aprobado' : 'rechazado';

    $sql = "UPDATE materiales SET estado = '$nuevo_estado' WHERE id = $material_id";
    $conexion->query($sql);

    header("Location: dashboard.php");
    exit();
}

header("Location: dashboard.php");
exit();
?>
