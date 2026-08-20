<?php
session_start();
require_once("config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proyecto_id = filter_input(INPUT_POST, 'proyecto_id', FILTER_VALIDATE_INT);
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (!$proyecto_id || $descripcion === '' || !isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        header("Location: dashboard.php");
        exit();
    }

    $nombre_foto = basename($_FILES['foto']['name']);
    $ruta_temporal = $_FILES['foto']['tmp_name'];
    $extension = strtolower(pathinfo($nombre_foto, PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($extension, $permitidas, true)) {
        header("Location: dashboard.php");
        exit();
    }

    $directorio = __DIR__ . '/uploads';
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $nombre_final = time() . "_" . uniqid() . "." . $extension;
    $carpeta_destino = $directorio . "/" . $nombre_final;

    if (move_uploaded_file($ruta_temporal, $carpeta_destino)) {
        $stmt = $conexion->prepare("INSERT INTO avances (proyecto_id, descripcion, imagen_foto) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $proyecto_id, $descripcion, $nombre_final);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: dashboard.php");
    exit();
}
?>
