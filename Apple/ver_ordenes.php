<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("location: login.php");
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

$ordenes_por_pagina = 15; 
$pagina_actual = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$inicio = ($pagina_actual - 1) * $ordenes_por_pagina;

$search_query = trim($_GET['search'] ?? '');
$where_clause = '';
$search_param = '';

if (!empty($search_query)) {
    $where_clause = " WHERE nombre_cliente LIKE ? OR correo_cliente LIKE ? ";
    $search_param = "%" . $search_query . "%";
}

$sql_count = "SELECT COUNT(id_orden) FROM ordenes" . $where_clause;
$stmt_count = $conn->prepare($sql_count);

if (!$stmt_count) {
    die("Error al preparar la consulta de conteo: " . $conn->error);
}

if (!empty($search_query)) {
    $stmt_count->bind_param("ss", $search_param, $search_param);
}

$stmt_count->execute();
$total_ordenes = $stmt_count->get_result()->fetch_row()[0];
$total_paginas = ceil($total_ordenes / $ordenes_por_pagina);
$stmt_count->close();

$sql_ordenes = "SELECT id_orden, nombre_cliente, correo_cliente, metodo_pago, total_orden, estado_orden, fecha_orden 
                 FROM ordenes" . $where_clause . " 
                 ORDER BY fecha_orden DESC
                 LIMIT ? OFFSET ?";

$stmt_ordenes = $conn->prepare($sql_ordenes);

if (!$stmt_ordenes) {
    die("Error al preparar la consulta de órdenes: " . $conn->error);
}

if (!empty($search_query)) {
    $stmt_ordenes->bind_param("ssii", $search_param, $search_param, $ordenes_por_pagina, $inicio);
} else {
    $stmt_ordenes->bind_param("ii", $ordenes_por_pagina, $inicio);
}

$stmt_ordenes->execute();
$resultado_ordenes = $stmt_ordenes->get_result();

$pagination_url_params = !empty($search_query) ? "&search=" . urlencode($search_query) : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Gestión de Órdenes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet"> 
    <style>
        body { background-color: #f8f9fa; }
        .ordenes-header { margin-top: 40px; margin-bottom: 30px; }
        .table-responsive { background-color: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .text-apple { color: #0071e3 !important; }
        .input-group input[type="text"] { border-right: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="ordenes-header">
            <h1 class="fw-bold text-apple"><i class="fas fa-clipboard-list me-2"></i> Gestión de Órdenes</h1>
            <a href="dashboard.php" class="btn btn-secondary mt-2"><i class="fas fa-tachometer-alt me-2"></i> Volver al Dashboard</a>
        </div>
        
        <form action="ver_ordenes.php" method="GET" class="row mb-4 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Buscar por Nombre o Correo..." name="search" 
                           value="<?php echo htmlspecialchars($search_query); ?>">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Buscar</button>
                </div>
            </div>
            <div class="col-md-7 text-end">
                <?php if (!empty($search_query)): ?>
                    <a href="ver_ordenes.php" class="btn btn-outline-danger"><i class="fas fa-times me-2"></i> Limpiar Búsqueda</a>
                <?php endif; ?>
            </div>
        </form>

        <?php 
        if ($resultado_ordenes->num_rows > 0): 
        ?>
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Orden</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Pago</th>
                            <th>Fecha</th>
                            <th>Estado</th> <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($orden = $resultado_ordenes->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold text-apple">#<?php echo htmlspecialchars($orden['id_orden']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($orden['nombre_cliente']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($orden['correo_cliente']); ?></small>
                            </td>
                            <td class="text-success fw-bold">$<?php echo number_format($orden['total_orden'], 2, '.', ','); ?></td>
                            <td><span class="badge bg-primary"><?php echo htmlspecialchars($orden['metodo_pago']); ?></span></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($orden['fecha_orden'])); ?></td>
                            
                            <td>
                                <span class="badge <?php echo obtener_badge_color($orden['estado_orden']); ?>">
                                    <?php echo htmlspecialchars($orden['estado_orden']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="ver_detalle_orden.php?id=<?php echo $orden['id_orden']; ?>" class="btn btn-sm btn-info text-white">
                                    <i class="fas fa-eye"></i> Ver Detalle
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($total_paginas > 1): ?>
            <nav class="mt-4" aria-label="Navegación de Órdenes">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php echo ($pagina_actual <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $pagina_actual - 1; ?><?php echo $pagination_url_params; ?>">Anterior</a>
                    </li>
                    
                    <?php 
                    $start_page = max(1, $pagina_actual - 2);
                    $end_page = min($total_paginas, $pagina_actual + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++): 
                    ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo $pagination_url_params; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?php echo ($pagina_actual >= $total_paginas) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $pagina_actual + 1; ?><?php echo $pagination_url_params; ?>">Siguiente</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-info text-center mt-5">
                <i class="fas fa-info-circle me-2"></i> 
                <?php if (!empty($search_query)): ?>
                    No se encontraron órdenes para la búsqueda: **<?php echo htmlspecialchars($search_query); ?>**.
                <?php else: ?>
                    Aún no hay órdenes registradas.
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <?php 
    $stmt_ordenes->close();
    $conn->close();
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>