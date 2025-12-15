<?php
session_start();
include("conexion.php");

if (isset($_POST['agregar'])) {
    
    $id_producto = (int)$_POST['producto_id'];
    $cantidad = 1; 

    if ($id_producto > 0) {
        $sql_producto = "SELECT nombre, precio FROM store WHERE id = ?";
        $stmt = $conn->prepare($sql_producto);
        
        if (!$stmt) {
            $_SESSION['mensaje_error'] = "Error interno del sistema.";
            header("location: index.php"); exit;
        }
        
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $_SESSION['mensaje_error'] = "El producto solicitado no está disponible.";
            header("location: index.php"); exit;
        }
        
        $producto_db = $result->fetch_assoc();
        $stmt->close();
        
        $nombre = $producto_db['nombre'];
        $precio = (float)$producto_db['precio']; 
        
    } else {
        $_SESSION['mensaje_error'] = "ID de producto inválido.";
        header("location: index.php"); exit;
    }


    $item = [
        'id' => $id_producto,
        'nombre' => $nombre,
        'precio' => $precio,
        'cantidad' => $cantidad
    ];

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    $existe = false;
    foreach ($_SESSION['carrito'] as $key => $item_carrito) {
        if ($item_carrito['id'] == $id_producto) {
            $_SESSION['carrito'][$key]['cantidad'] += $cantidad;
            $_SESSION['carrito'][$key]['nombre'] = $nombre;
            $_SESSION['carrito'][$key]['precio'] = $precio;
            $existe = true;
            break;
        }
    }

    if (!$existe) {
        $_SESSION['carrito'][] = $item;
    }

    $_SESSION['mensaje_exito'] = "Producto '{$nombre}' añadido al carrito.";
    
    header("location: carrito.php"); 
    exit; 
} 

elseif (isset($_GET['action'], $_GET['id']) && $_GET['action'] == 'eliminar') {
    $id_a_eliminar = (int)$_GET['id'];
    
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $key => $item) {
            if ($item['id'] == $id_a_eliminar) {
                unset($_SESSION['carrito'][$key]);
                $_SESSION['mensaje_exito'] = "Producto eliminado del carrito.";
                break;
            }
        }
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
    
    header("location: carrito.php");
    exit;
}

$carrito_count = count($_SESSION['carrito'] ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras | Apple Store Perú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .cart-img { width: 80px; height: 80px; object-fit: contain; }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="fab fa-apple me-2"></i> Apple Store</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link btn btn-sm btn-primary" href="carrito.php">
                <i class="fas fa-shopping-cart"></i> Carrito (<?php echo $carrito_count; ?>)
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    
    <div class="container mt-5 mb-5">
        <h1 class="mb-4 text-center">Tu Carrito de Compras</h1>

        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['mensaje_exito']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['mensaje_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-times-circle me-2"></i><?php echo $_SESSION['mensaje_error']; ?>
                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['mensaje_error']); ?>
        <?php endif; ?>

        <?php 
        $total_carrito = 0;
        if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): 
        ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th class="text-end">Precio Unitario</th>
                            <th class="text-center">Cantidad</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['carrito'] as $key => $item): 
                            $precio = is_numeric($item['precio']) ? $item['precio'] : 0;
                            $cantidad = is_numeric($item['cantidad']) ? $item['cantidad'] : 0;
                            
                            $subtotal = $precio * $cantidad;
                            $total_carrito += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                            <td class="text-end">$<?php echo number_format($precio, 2); ?></td>
                            
                            <td class="text-center">
                                <?php echo htmlspecialchars($cantidad); ?>
                            </td>
                            
                            <td class="text-end fw-bold">$<?php echo number_format($subtotal, 2); ?></td>
                            <td>
                                <a href="carrito.php?action=eliminar&id=<?php echo htmlspecialchars($item['id']); ?>" class="btn btn-danger btn-sm" title="Eliminar Producto">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php
            $TAX_RATE = 0.18;
            $subtotal_sin_impuestos = $total_carrito;
            $impuesto = $subtotal_sin_impuestos * $TAX_RATE;
            $total_final = $subtotal_sin_impuestos + $impuesto;
            ?>

            <div class="row justify-content-end mt-4">
                <div class="col-md-5">
                    <div class="card p-3 bg-light">
                        <h4 class="card-title text-center mb-3">Resumen de la Compra</h4>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal (sin impuestos):</span>
                            <span class="fw-bold">$<?php echo number_format($subtotal_sin_impuestos, 2); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                            <span>Impuesto (18%):</span>
                            <span class="fw-bold text-danger">$<?php echo number_format($impuesto, 2); ?></span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <h4 class="mb-0">Total a Pagar:</h4>
                            <h4 class="mb-0 text-success fw-bold">$<?php echo number_format($total_final, 2); ?></h4>
                        </div>
                        
                        <a href="checkout.php" class="btn btn-primary btn-lg mt-3"><i class="fas fa-credit-card me-2"></i> Proceder al Pago</a>
                        <a href="index.php" class="btn btn-outline-secondary mt-2">Continuar Comprando</a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-info text-center py-4">
                <i class="fas fa-shopping-basket fa-3x mb-3"></i>
                <h4 class="mb-0">Tu carrito está vacío.</h4>
                <p class="mt-2">¡Explora nuestra tienda para añadir productos!</p>
                <a href="index.php" class="btn btn-primary mt-3">Ir a la Tienda</a>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
<?php 
?>