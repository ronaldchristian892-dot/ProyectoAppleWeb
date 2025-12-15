<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php");
    exit;
}

$tiempo_limite = 1800; 

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $tiempo_limite)) {
    session_unset();     
    session_destroy();   
    header("location: login.php?timeout=true");
    exit;
}

$_SESSION['last_activity'] = time(); 

if (isset($_GET['logout'])) {
    session_destroy();
    header("location: login.php");
    exit;
}

$sql = "SELECT id, nombre, descripcion, precio, imagen FROM store ORDER BY id DESC"; 
$result = $conn->query($sql);

$mensaje = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'updated') {
        $mensaje = "<div class='alert alert-success' role='alert'>✅ Producto actualizado correctamente.</div>";
    } elseif ($_GET['status'] == 'deleted') {
        $mensaje = "<div class='alert alert-success' role='alert'>🗑️ Producto eliminado correctamente.</div>";
    } elseif ($_GET['status'] == 'inserted') {
        $mensaje = "<div class='alert alert-success' role='alert'>✅ Producto insertado correctamente.</div>";
    } elseif ($_GET['status'] == 'error') {
        $mensaje = "<div class='alert alert-danger' role='alert'>❌ Ocurrió un error en la operación.</div>";
    } elseif ($_GET['status'] == 'upload_error') {
        $mensaje = "<div class='alert alert-danger' role='alert'>❌ Error al subir la imagen.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Apple Store Perú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet"> 
    <style>
        body { background-color: #f8f9fa; }
        .dashboard-container { max-width: 1200px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .producto-imagen-mini { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .text-apple { color: #555; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1 class="text-apple"><i class="fas fa-chart-line me-2"></i> Dashboard Administrador</h1>
        <div class="d-flex">
            <a href="index.php" class="btn btn-outline-secondary me-2"><i class="fas fa-home me-1"></i> Ir a Tienda</a>
            <a href="dashboard.php?logout=true" class="btn btn-danger"><i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión</a>
        </div>
    </div>
    
    <?php echo $mensaje; ?>

    <div class="row mb-4">
        <div class="col-md-6 mb-2">
            <a href="insertar_producto_con_subida.php" class="btn btn-success btn-lg w-100">
                <i class="fas fa-plus-circle me-2"></i> Insertar Nuevo Producto
            </a>
        </div>
        <div class="col-md-6 mb-2">
            <a href="ver_ordenes.php" class="btn btn-info btn-lg w-100 text-white">
                <i class="fas fa-receipt me-2"></i> Ver Órdenes de Clientes
            </a>
        </div>
    </div>

    <h3 class="mb-3 text-apple"><i class="fas fa-list-alt me-1"></i> Inventario de Productos</h3>
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Descripción Corta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $precio_display = "$".number_format($row['precio'], 2, '.', ',');
                        $img_path = htmlspecialchars($row['imagen']);

                        echo '
                        <tr>
                            <td>' . htmlspecialchars($row['id']) . '</td>
                            <td><img src="' . $img_path . '" class="producto-imagen-mini" alt="' . htmlspecialchars($row['nombre']) . '"></td>
                            <td>' . htmlspecialchars($row['nombre']) . '</td>
                            <td>' . $precio_display . '</td>
                            <td>' . htmlspecialchars(substr($row['descripcion'], 0, 50)) . '...</td>
                            <td>
                                <a href="update.php?id=' . htmlspecialchars($row['id']) . '" class="btn btn-sm btn-primary me-2" title="Editar"><i class="fas fa-edit"></i></a>
                                <a href="delete.php?id=' . htmlspecialchars($row['id']) . '" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm(\'¿Estás seguro de que deseas eliminar este producto?\');"><i class="fas fa-trash-alt"></i></a>
                            </td>
                        </tr>
                        ';
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center">No hay productos en la base de datos.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>