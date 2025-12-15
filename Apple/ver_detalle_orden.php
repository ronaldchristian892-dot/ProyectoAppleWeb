<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php"); 
    exit;
}

$id_orden = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_orden <= 0) {
    header("Location: ver_ordenes.php");
    exit;
}

function obtener_badge_color($estado) {
    switch ($estado) {
        case 'Pendiente':
            return 'bg-warning text-dark';
        case 'Procesando':
            return 'bg-info';
        case 'Enviado':
            return 'bg-primary';
        case 'Completada':
            return 'bg-success';
        case 'Cancelada':
            return 'bg-danger';
        default:
            return 'bg-secondary';
    }
}

$sql_orden = "SELECT id_orden, nombre_cliente, correo_cliente, telefono_cliente, direccion_entrega, metodo_pago, total_orden, estado_orden, fecha_orden 
              FROM ordenes 
              WHERE id_orden = ?"; 
$stmt_orden = $conn->prepare($sql_orden);

if (!$stmt_orden) {
    header("Location: ver_ordenes.php?error=db_prepare_order");
    exit;
}

$stmt_orden->bind_param("i", $id_orden);
$stmt_orden->execute();
$resultado_orden = $stmt_orden->get_result();

if ($resultado_orden->num_rows === 0) {
    $stmt_orden->close();
    header("Location: ver_ordenes.php?error=not_found");
    exit;
}

$orden = $resultado_orden->fetch_assoc();
$stmt_orden->close();

$sql_detalles = "SELECT nombre_producto, precio_unitario, cantidad 
                 FROM detalles_orden 
                 WHERE id_orden = ?";
$stmt_detalles = $conn->prepare($sql_detalles);

if (!$stmt_detalles) {
    die("Error al preparar la consulta de detalles: " . $conn->error);
}

$stmt_detalles->bind_param("i", $id_orden);
$stmt_detalles->execute();
$resultado_detalles = $stmt_detalles->get_result();

$subtotal_orden = 0; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Orden #<?php echo $id_orden; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet"> 
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 12px; }
        .text-apple { color: #0071e3 !important; }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="fw-bold text-apple mb-4">
            <i class="fas fa-receipt me-2"></i> Detalle de Orden #<?php echo htmlspecialchars($orden['id_orden']); ?>
        </h1>
        <a href="ver_ordenes.php" class="btn btn-secondary mb-4"><i class="fas fa-arrow-left me-2"></i> Volver al Listado</a>

        <?php
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $mensaje = '';
            $alerta_class = '';

            switch ($status) {
                case 'exito_update':
                    $mensaje = '✅ El estado de la orden ha sido actualizado exitosamente.';
                    $alerta_class = 'alert-success';
                    break;
                case 'error_db_execute':
                    $mensaje = '❌ Error al intentar actualizar el estado en la base de datos.';
                    $alerta_class = 'alert-danger';
                    break;
                case 'error_validacion':
                    $mensaje = '⚠️ Error de validación: ID de orden o estado no válido.';
                    $alerta_class = 'alert-warning';
                    break;
                case 'error_db_prepare':
                    $mensaje = '❌ Error interno del sistema (fallo en prepared statement).';
                    $alerta_class = 'alert-danger';
                    break;
            }

            if (!empty($mensaje)) {
                echo '<div class="alert ' . $alerta_class . ' alert-dismissible fade show" role="alert">';
                echo $mensaje;
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                echo '</div>';
            }
        }
        ?>

        <div class="card mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-user-circle me-2"></i> Información del Cliente y Pago
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($orden['nombre_cliente']); ?></p>
                        <p><strong>Correo:</strong> <?php echo htmlspecialchars($orden['correo_cliente']); ?></p>
                        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($orden['telefono_cliente']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Método de Pago:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($orden['metodo_pago']); ?></span></p>
                        <p><strong>Fecha de Orden:</strong> <?php echo date('d/m/Y H:i', strtotime($orden['fecha_orden'])); ?></p>
                        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($orden['direccion_entrega']); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4 border-info">
            <div class="card-header bg-info text-white fw-bold">
                <i class="fas fa-shipping-fast me-2"></i> Gestión de Estado de la Orden
            </div>
            <div class="card-body">
                <h5 class="card-title">Estado Actual: 
                    <span class="badge <?php echo obtener_badge_color($orden['estado_orden'] ?? ''); ?>">
                        <?php echo htmlspecialchars($orden['estado_orden'] ?? 'N/A'); ?>
                    </span>
                </h5>
                
                <form action="actualizar_estado.php" method="POST" class="mt-3">
                    <input type="hidden" name="id_orden" value="<?php echo htmlspecialchars($orden['id_orden']); ?>">
                    
                    <div class="row align-items-end">
                        <div class="col-md-8">
                            <label for="nuevo_estado" class="form-label">Cambiar Estado a:</label>
                            <select class="form-select" id="nuevo_estado" name="nuevo_estado" required>
                                <option value="">Seleccione un nuevo estado...</option>
                                <option value="Pendiente" <?php echo ($orden['estado_orden'] === 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="Procesando" <?php echo ($orden['estado_orden'] === 'Procesando') ? 'selected' : ''; ?>>Procesando</option>
                                <option value="Enviado" <?php echo ($orden['estado_orden'] === 'Enviado') ? 'selected' : ''; ?>>Enviado</option>
                                <option value="Completada" <?php echo ($orden['estado_orden'] === 'Completada') ? 'selected' : ''; ?>>Completada</option>
                                <option value="Cancelada" <?php echo ($orden['estado_orden'] === 'Cancelada') ? 'selected' : ''; ?>>Cancelada</option>
                            </select>
                        </div>
                        <div class="col-md-4 mt-3 mt-md-0">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-sync-alt me-2"></i> Actualizar Estado</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="fas fa-box-open me-2"></i> Productos Comprados
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-end">Precio Unitario</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($resultado_detalles->num_rows > 0) {
                                while($detalle = $resultado_detalles->fetch_assoc()): 
                                    $line_total = $detalle['precio_unitario'] * $detalle['cantidad'];
                                    $subtotal_orden += $line_total;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($detalle['nombre_producto']); ?></td>
                                <td class="text-end">$<?php echo number_format($detalle['precio_unitario'], 2, '.', ','); ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($detalle['cantidad']); ?></td>
                                <td class="text-end fw-bold">$<?php echo number_format($line_total, 2, '.', ','); ?></td>
                            </tr>
                            <?php 
                                endwhile;
                            } else {
                                echo '<tr><td colspan="4" class="text-center text-muted">No se encontraron detalles para esta orden.</td></tr>';
                            }
                            $stmt_detalles->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            
                <div class="row justify-content-end mt-4">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between">
                            <span class="fw-normal">Subtotal de Productos:</span>
                            <span class="fw-bold">$<?php echo number_format($subtotal_orden, 2, '.', ','); ?></span>
                        </div>
                        <?php 
                            $impuesto_orden = $orden['total_orden'] - $subtotal_orden;
                        ?>
                        <div class="d-flex justify-content-between">
                            <span class="fw-normal">Impuesto Estimado:</span>
                            <span class="fw-bold">$<?php echo number_format($impuesto_orden, 2, '.', ','); ?></span>
                        </div>
                        <div class="d-flex justify-content-between fs-4 mt-2 p-2 bg-light rounded border border-primary">
                            <span class="fw-bold text-apple">TOTAL DE LA ORDEN:</span>
                            <span class="fw-bold text-apple">$<?php echo number_format($orden['total_orden'], 2, '.', ','); ?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <?php $conn->close(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>