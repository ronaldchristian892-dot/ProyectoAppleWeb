<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php");
    exit;
}

$producto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($producto_id > 0) {
    $sql_get_image = "SELECT imagen FROM store WHERE id = ?";
    $stmt_select = $conn->prepare($sql_get_image);
    $stmt_select->bind_param("i", $producto_id);
    $stmt_select->execute();
    $result_image = $stmt_select->get_result();

    if ($result_image && $result_image->num_rows == 1) {
        $row = $result_image->fetch_assoc();
        $ruta_imagen = $row['imagen'];
        $stmt_select->close();

        $sql_delete = "DELETE FROM store WHERE id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->bind_param("i", $producto_id);

        if ($stmt_delete->execute()) {
            
            if (!empty($ruta_imagen) && file_exists($ruta_imagen) && strpos($ruta_imagen, 'upload/') === 0) {
                unlink($ruta_imagen);
            }
            $stmt_delete->close();
            
            header("location: dashboard.php?status=deleted");
            exit;
        }
        $stmt_delete->close();
    }
} 

header("location: dashboard.php?status=error");
exit;

?>