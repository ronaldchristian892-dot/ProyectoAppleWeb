<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php");
    exit;
}

$mensaje = "";
$producto = null; 
$producto_id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

if ($producto_id == 0) {
    header("location: dashboard.php?status=error");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    
    $nombre = $_POST['txttitulo'] ?? '';
    $descripcion = $_POST['txtdescripcion'] ?? '';
    $precio = (float)($_POST['txtprecio'] ?? 0);
    $ruta_imagen_db = $_POST['current_imagen'] ?? ''; 
    $producto_id_post = (int)$_POST['id']; 

    if (!empty($_FILES['imagen']['name'])) {
        $upload_dir = "upload/";
        
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $nombre_unico = uniqid() . time() . "." . $extension; 
        $ruta_destino = $upload_dir . $nombre_unico;

        $permitidos = ["jpg", "png", "jpeg", "webp"]; 

        if (in_array($extension, $permitidos)) {
            if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino)) {
                
                $ruta_imagen_db = $ruta_destino;
                
                $ruta_antigua = $_POST['current_imagen'];
                if (!empty($ruta_antigua) && file_exists($ruta_antigua) && strpos($ruta_antigua, 'upload/') === 0) {
                    // unlink($ruta_antigua); 
                }

            } else {
                $mensaje = "<div class='alert alert-warning' role='alert'>⚠️ Advertencia: No se pudo subir la nueva imagen.</div>";
            }
        } else {
            $mensaje = "<div class='alert alert-warning' role='alert'>⚠️ El formato de la nueva imagen no es compatible.</div>";
        }
    }
    
    if (empty($mensaje) || strpos($mensaje, 'Advertencia') !== false) {
        $sql_update = "UPDATE store SET 
                        nombre = ?, 
                        descripcion = ?, 
                        precio = ?, 
                        imagen = ?
                        WHERE id = ?";

        $stmt_update = $conn->prepare($sql_update);
        
        if (!$stmt_update) {
            $mensaje .= "<div class='alert alert-danger' role='alert'>❌ Error al preparar la consulta de actualización: " . $conn->error . "</div>";
        } else {
            $stmt_update->bind_param("ssdsi", $nombre, $descripcion, $precio, $ruta_imagen_db, $producto_id_post);

            if ($stmt_update->execute()) {
                $stmt_update->close();
                header("location: dashboard.php?status=updated");
                exit;
            } else {
                $mensaje .= "<div class='alert alert-danger' role='alert'>❌ Error al actualizar: " . $conn->error . "</div>";
            }
            $stmt_update->close();
        }
    }
}

$sql_select = "SELECT id, nombre, descripcion, precio, imagen FROM store WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);

if (!$stmt_select) {
    header("location: dashboard.php?status=error");
    exit;
}

$stmt_select->bind_param("i", $producto_id); 
$stmt_select->execute();
$result_select = $stmt_select->get_result();

if ($result_select && $result_select->num_rows == 1) {
    $producto = $result_select->fetch_assoc();
} else {
    $stmt_select->close();
    header("location: dashboard.php?status=error");
    exit;
}
$stmt_select->close(); 

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto #<?php echo $producto_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f7; }
        .container { max-width: 600px; margin-top: 50px; margin-bottom: 50px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #0071e3; border-color: #0071e3; }
        .btn-primary:hover { background-color: #0077ff; border-color: #0077ff; }
        .current-image { max-width: 100%; height: auto; max-height: 200px; object-fit: contain; margin-top: 15px; border: 1px solid #eee; padding: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center"><i class="fas fa-edit me-2"></i> Editar Producto: <?php echo htmlspecialchars($producto['nombre']); ?></h2>
        
        <?php echo $mensaje; ?>

        <form action="update.php" method="post" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
            <input type="hidden" name="current_imagen" value="<?php echo htmlspecialchars($producto['imagen']); ?>">

            <div class="mb-3">
                <label for="txttitulo" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="txttitulo" name="txttitulo" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="txtdescripcion" class="form-label">Descripción Breve</label>
                <textarea class="form-control" id="txtdescripcion" name="txtdescripcion" rows="2" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="txtprecio" class="form-label">Precio (Solo número, usar punto para decimales)</label>
                <input type="number" step="0.01" class="form-control" id="txtprecio" name="txtprecio" value="<?php echo number_format($producto['precio'], 2, '.', ''); ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Imagen Actual:</label>
                <div class="text-center">
                    <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="current-image img-fluid" alt="Imagen actual del producto">
                </div>
                
                <label for="imagen" class="form-label mt-3">Reemplazar Imagen (Opcional)</label>
                <input type="file" class="form-control" id="imagen" name="imagen">
                <small class="form-text text-muted">Deja vacío para mantener la imagen actual.</small>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" name="update_product" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i> Guardar Cambios</button>
                <a href="dashboard.php" class="btn btn-outline-secondary">Volver al Dashboard</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>