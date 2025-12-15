<?php
session_start();
include("conexion.php"); 

if (empty($_SESSION['carrito'])) {
    header("location: carrito.php");
    exit;
}

$productos_en_carrito = $_SESSION['carrito'];
$subtotal = 0;
$total_productos = 0;

foreach ($productos_en_carrito as $item) {
    $item_precio = (float)($item['precio'] ?? 0);
    $item_cantidad = (int)($item['cantidad'] ?? 0);
    $subtotal += $item_precio * $item_cantidad;
    $total_productos += $item_cantidad;
}

$impuesto = $subtotal * 0.18;
$costo_envio = 15.00;
$total_a_pagar = $subtotal + $impuesto + $costo_envio;


$cliente_id = $_SESSION['cliente_id'] ?? null;
$nombre_envio = "";
$correo_envio = "";
$telefono_envio = "";
$direccion_envio = "";

if ($cliente_id) {
    $sql_cliente = "SELECT nombre, correo, telefono, direccion_principal FROM clientes WHERE id_cliente = ?";
    $stmt_cliente = $conn->prepare($sql_cliente);
    
    if ($stmt_cliente) {
        $stmt_cliente->bind_param("i", $cliente_id);
        $stmt_cliente->execute();
        $result_cliente = $stmt_cliente->get_result();
        
        if ($result_cliente->num_rows > 0) {
            $cliente_data = $result_cliente->fetch_assoc();
            
            $nombre_envio = htmlspecialchars($cliente_data['nombre'] ?? '');
            $correo_envio = htmlspecialchars($cliente_data['correo'] ?? '');
            $telefono_envio = htmlspecialchars($cliente_data['telefono'] ?? '');
            $direccion_envio = htmlspecialchars($cliente_data['direccion_principal'] ?? '');
            
            $_SESSION['cliente_nombre'] = $nombre_envio; 
        }
        $stmt_cliente->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Apple Store Perú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet"> 
    <style>
        body { background-color: #f0f0f5; }
        .checkout-box { background-color: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        .order-summary-box { background-color: #f8f9fa; padding: 25px; border-radius: 12px; border: 1px solid #e9ecef; }
        .text-apple { color: #0070c9; }
        .metodo-pago-box { border: 2px solid #ccc; border-radius: 8px; padding: 15px; margin-bottom: 10px; cursor: pointer; transition: all 0.2s; position: relative; }
        .metodo-pago-box:hover { background-color: #f8f9fa; }
        .metodo-pago-box.active { border-color: #198754; background-color: #e9f5ed; }
        .metodo-pago-box .form-check-input.float-end { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); }
    </style>
</head>
<body>

    <div class="container my-5">
        <h1 class="text-center mb-4 fw-bold">Finalizar Compra</h1>
        <form action="confirmacion.php" method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="checkout-box">
                        
                        <?php 
                        if (isset($_SESSION['cliente_nombre'])) {
                            echo '<div class="text-center my-4 p-3 bg-light rounded shadow-sm border border-success">';
                            echo '    <h3 class="fw-bold text-success"><i class="fas fa-user-circle me-2"></i> Cliente Logueado: ' . htmlspecialchars($_SESSION['cliente_nombre']) . '</h3>';
                            echo '    <p class="text-muted mb-0">Confirma tus datos de envío a continuación.</p>';
                            echo '</div>';
                        }
                        ?>

                        <h4 class="mb-4 pt-3">1. Datos de Envío</h4>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label fw-bold">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $nombre_envio; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="correo" class="form-label fw-bold">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" value="<?php echo $correo_envio; ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="telefono" class="form-label fw-bold">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" value="<?php echo $telefono_envio; ?>" required>
                            </div>
                            <div class="col-md-6"></div> 
                        </div>

                        <div class="mb-4">
                            <label for="direccion" class="form-label fw-bold">Dirección de Entrega</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" 
                                placeholder="Ej: Av. Las Begonias 123, Urb. San Isidro" 
                                value="<?php echo $direccion_envio; ?>" required>
                        </div>

                        
                        <h4 class="mb-4 pt-3 border-top">2. Método de Pago</h4>
                        
                        <div class="metodo-pago-box active" onclick="selectPaymentMethod('pago_yape', this);">
                            <input class="form-check-input float-end" type="radio" name="metodo_pago" id="pago_yape" value="Yape" required checked>
                            <label class="form-check-label fw-bold" for="pago_yape">
                                <i class="fas fa-mobile-alt me-2 text-apple"></i> Yape (Transferencia Rápida)
                            </label>
                        </div>

                        <div class="metodo-pago-box" onclick="selectPaymentMethod('pago_plin', this);">
                            <input class="form-check-input float-end" type="radio" name="metodo_pago" id="pago_plin" value="Plin">
                            <label class="form-check-label fw-bold" for="pago_plin">
                                <i class="fas fa-qrcode me-2 text-apple"></i> Plin (Interbancario Rápido)
                            </label>
                        </div>
                        
                        <div class="metodo-pago-box" onclick="selectPaymentMethod('pago_tarjeta', this);">
                            <input class="form-check-input float-end" type="radio" name="metodo_pago" id="pago_tarjeta" value="Tarjeta">
                            <label class="form-check-label fw-bold" for="pago_tarjeta">
                                <i class="fas fa-credit-card me-2 text-apple"></i> Tarjeta de Crédito/Débito
                            </label>
                        </div>

                        <div class="metodo-pago-box" onclick="selectPaymentMethod('pago_contraentrega', this);">
                            <input class="form-check-input float-end" type="radio" name="metodo_pago" id="pago_contraentrega" value="Contraentrega">
                            <label class="form-check-label fw-bold" for="pago_contraentrega">
                                <i class="fas fa-handshake me-2 text-apple"></i> Pago Contraentrega
                            </label>
                        </div>
                        
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="order-summary-box sticky-top">
                        <h4 class="mb-4 fw-bold">Resumen de tu Orden</h4>
                        
                        <?php foreach ($productos_en_carrito as $item): ?>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span><?php echo htmlspecialchars($item['nombre'] ?? 'Producto'); ?> (<?php echo $item['cantidad']; ?>)</span>
                            <span>$<?php echo number_format(($item['precio'] ?? 0) * ($item['cantidad'] ?? 0), 2, '.', ','); ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between fw-normal mb-1">
                            <span>Subtotal (<?php echo $total_productos; ?> items):</span>
                            <span>$<?php echo number_format($subtotal, 2, '.', ','); ?></span>
                        </div>
                        <div class="d-flex justify-content-between fw-normal mb-1">
                            <span>Impuesto (18%):</span>
                            <span>$<?php echo number_format($impuesto, 2, '.', ','); ?></span>
                        </div>
                        <div class="d-flex justify-content-between fw-normal mb-3 border-bottom pb-3">
                            <span>Costo de Envío:</span>
                            <span>$<?php echo number_format($costo_envio, 2, '.', ','); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between fs-4 fw-bold mb-4">
                            <span>Total Final:</span>
                            <span class="text-apple">$<?php echo number_format($total_a_pagar, 2, '.', ','); ?></span>
                        </div>

                        <button type="submit" name="finalizar_compra" class="btn btn-success w-100 btn-lg" style="border-radius: 50px;">
                            <i class="fas fa-check-circle me-2"></i> Confirmar y Pagar
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectPaymentMethod(radioId, boxElement) {
            document.querySelectorAll('.metodo-pago-box').forEach(b => b.classList.remove('active'));
            boxElement.classList.add('active');
            document.getElementById(radioId).checked = true;
        }
        document.querySelectorAll('.metodo-pago-box input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.metodo-pago-box').forEach(b => b.classList.remove('active'));
                if(this.checked) {
                    this.closest('.metodo-pago-box').classList.add('active');
                }
            });
            if (radio.checked) {
                radio.closest('.metodo-pago-box').classList.add('active');
            }
        });
    </script>
</body>
</html>