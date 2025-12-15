<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: ver_ordenes.php?status=error_metodo");
    exit;
}

$id_orden = isset($_POST['id_orden']) ? (int)$_POST['id_orden'] : 0;
$nuevo_estado = trim($_POST['nuevo_estado'] ?? '');

$estados_validos = ['Pendiente', 'Procesando', 'Enviado', 'Completada', 'Cancelada'];

if ($id_orden <= 0 || empty($nuevo_estado) || !in_array($nuevo_estado, $estados_validos)) {
    header("location: ver_ordenes.php?status=error_validacion");
    exit;
}

$sql = "UPDATE ordenes SET estado_orden = ? WHERE id_orden = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("location: ver_detalle_orden.php?id=" . $id_orden . "&status=error_db_prepare");
    exit;
}

$stmt->bind_param("si", $nuevo_estado, $id_orden);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("location: ver_detalle_orden.php?id=" . $id_orden . "&status=exito_update");
    exit;
} else {
    $stmt->close();
    $conn->close();
    header("location: ver_detalle_orden.php?id=" . $id_orden . "&status=error_db_execute");
    exit;
}
?>