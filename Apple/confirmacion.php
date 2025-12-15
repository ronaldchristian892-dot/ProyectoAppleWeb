<?php
session_start();
include("conexion.php"); 

if (empty($_SESSION['carrito']) || $_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['finalizar_compra'])) {
    header("location: index.php");
    exit;
}

$cliente_id = $_SESSION['cliente_id'] ?? null; 
$nombre = trim($_POST['nombre'] ?? 'N/A');
$correo = filter_var($_POST['correo'] ?? 'N/A', FILTER_SANITIZE_EMAIL);
$telefono = trim($_POST['telefono'] ?? 'N/A');
$direccion = trim($_POST['direccion'] ?? 'N/A'); 
$metodo_pago = trim($_POST['metodo_pago'] ?? 'N/A');

$items_carrito = $_SESSION['carrito'];

$subtotal = 0;
foreach ($items_carrito as $item) {
    $item_precio = (float)($item['precio'] ?? 0);
    $item_cantidad = (int)($item['cantidad'] ?? 0);
    $subtotal += $item_precio * $item_cantidad;
}

$impuesto = $subtotal * 0.18;
$costo_envio = 15.00;
$total_a_pagar = $subtotal + $impuesto + $costo_envio;
$estado_inicial = 'Pendiente';

$order_id_boleta = 0;

$conn->begin_transaction();

try {
    
    $sql_orden = "INSERT INTO ordenes (id_cliente, nombre_cliente, correo_cliente, telefono_cliente, direccion_entrega, metodo_pago, total_orden, estado_orden, fecha_orden) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt_orden = $conn->prepare($sql_orden);

    if (!$stmt_orden) {
        throw new Exception("Error al preparar la consulta de orden: " . $conn->error);
    }

    $stmt_orden->bind_param("isssssds", $cliente_id, $nombre, $correo, $telefono, $direccion, $metodo_pago, $total_a_pagar, $estado_inicial);

    if (!$stmt_orden->execute()) {
        throw new Exception("Error al ejecutar la inserción de orden: " . $stmt_orden->error);
    }

    $order_id_boleta = $conn->insert_id;
    $stmt_orden->close();


    $sql_detalle = "INSERT INTO detalles_orden (id_orden, id_producto, nombre_producto, precio_unitario, cantidad) 
                    VALUES (?, ?, ?, ?, ?)";
    $stmt_detalle = $conn->prepare($sql_detalle);
    
    if (!$stmt_detalle) {
        throw new Exception("Error al preparar la consulta de detalle: " . $conn->error);
    }
    
    foreach ($items_carrito as $item) {
        $id_producto = (int)($item['id'] ?? 0);
        $nombre_producto = $item['nombre'] ?? 'Producto Desconocido';
        $precio_unitario = (float)($item['precio'] ?? 0);
        $cantidad = (int)($item['cantidad'] ?? 0);

        $stmt_detalle->bind_param("iisdi", $order_id_boleta, $id_producto, $nombre_producto, $precio_unitario, $cantidad);
        
        if (!$stmt_detalle->execute()) {
            throw new Exception("Error al ejecutar la inserción de detalle: " . $stmt_detalle->error);
        }
    }

    $stmt_detalle->close();

    $conn->commit();
    unset($_SESSION['carrito']);

} catch (Exception $e) {
    $conn->rollback();
    
    error_log("Error en la transacción de orden: " . $e->getMessage());
    
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error de Compra</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>';
    echo '<div class="container text-center mt-5"><i class="fas fa-times-circle fa-4x text-danger mb-3"></i><h1>ERROR CRÍTICO</h1>';
    echo '<p class="lead">Lo sentimos, hubo un problema al procesar tu orden. Por favor, intenta de nuevo o contacta a soporte.</p>';
    echo '<p>Detalle para debug: ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<a href="carrito.php" class="btn btn-primary mt-3">Volver al Carrito</a></div></body></html>';
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet"> <style>
        body { background-color: #f8f9fa; }
        .boleta-container { max-width: 700px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .boleta-header { text-align: center; border-bottom: 2px dashed #ccc; padding-bottom: 20px; margin-bottom: 30px; }
        .text-apple { color: #0071e3 !important; }
        .footer-boleta { margin-top: 30px; padding-top: 20px; border-top: 2px dashed #ccc; }
    </style>
</head>
<body>
    
    <div class="boleta-container">
        
        <div class="boleta-header">
            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
            <h1 class="fw-bold text-apple">¡Compra Exitosa!</h1>
            <p class="lead text-muted">Tu orden ha sido procesada correctamente.</p>
        </div>

        <div class="boleta-body">
            <h4 class="fw-bold mb-3">Detalles de la Boleta #<?php echo htmlspecialchars($order_id_boleta); ?></h4>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Cliente:</strong> <?php echo htmlspecialchars($nombre); ?></p>
                    <p class="mb-1"><strong>Correo:</strong> <?php echo htmlspecialchars($correo); ?></p>
                    <p class="mb-1"><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono); ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Fecha:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
                    <p class="mb-1"><strong>Pago:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($metodo_pago); ?></span></p>
                    <p class="mb-1"><strong>Dirección:</strong> <?php echo htmlspecialchars($direccion); ?></p>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Resumen de Productos</h5>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Precio Unit.</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach ($items_carrito as $item): 
                            $line_total = (float)($item['precio'] ?? 0) * (int)($item['cantidad'] ?? 0);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($item['cantidad']); ?></td>
                            <td class="text-end">$<?php echo number_format($item['precio'] ?? 0, 2, '.', ','); ?></td>
                            <td class="text-end fw-bold">$<?php echo number_format($line_total, 2, '.', ','); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="row justify-content-end mt-4">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between">
                        <span class="fw-normal">Subtotal de Productos:</span>
                        <span class="fw-bold">$<?php echo number_format($subtotal, 2, '.', ','); ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-normal">Impuesto (18%):</span>
                        <span class="fw-bold text-danger">$<?php echo number_format($impuesto, 2, '.', ','); ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-normal">Costo de Envío:</span>
                        <span class="fw-bold text-primary">$<?php echo number_format($costo_envio, 2, '.', ','); ?></span>
                    </div>
                    <div class="d-flex justify-content-between fs-5 mt-2 p-2 bg-light rounded">
                        <span class="fw-bold">TOTAL PAGADO:</span>
                        <span class="fw-bold text-apple">$<?php echo number_format($total_a_pagar, 2, '.', ','); ?></span>
                    </div>
                </div>
            </div>


            <div class="footer-boleta text-center text-muted">
                <p class="mb-1">¡Gracias por tu preferencia!</p>
                <p class="mb-1 fw-bold">Guarda esta información. Orden Nº <?php echo htmlspecialchars($order_id_boleta); ?>.</p>
                <a href="index.php" class="btn btn-sm btn-outline-secondary mt-3"><i class="fas fa-home me-2"></i> Volver a la Tienda</a>
            </div>
            
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>