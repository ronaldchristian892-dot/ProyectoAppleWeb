<?php
include("conexion.php");
session_start();

if (isset($_SESSION['cliente_id'])) {
    header("location: index.php"); 
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password_ingresada = $_POST['password'] ?? '';
    
    if (empty($nombre) || empty($correo) || empty($password_ingresada)) {
        $mensaje = "<div class='alert alert-warning' role='alert'>Todos los campos son obligatorios.</div>";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "<div class='alert alert-warning' role='alert'>El formato del correo electrónico no es válido.</div>";
    } elseif (strlen($password_ingresada) < 6) {
        $mensaje = "<div class='alert alert-warning' role='alert'>La contraseña debe tener al menos 6 caracteres.</div>";
    } else {
        
        $password_hashed = password_hash($password_ingresada, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO clientes (nombre, correo, password_hash) VALUES (?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
             $mensaje = "<div class='alert alert-danger' role='alert'>Error interno al preparar la consulta.</div>";
        } else {
            $stmt->bind_param("sss", $nombre, $correo, $password_hashed); 
            
            if ($stmt->execute()) {
                header("location: login_cliente.php?registro=exito"); 
                exit;
                
            } else {
                if ($conn->errno == 1062) { 
                    $mensaje = "<div class='alert alert-danger' role='alert'>El correo electrónico ya está registrado. Por favor, <a href='login_cliente.php' class='alert-link'>inicia sesión</a>.</div>";
                } else {
                    $mensaje = "<div class='alert alert-danger' role='alert'>Error al registrar: " . htmlspecialchars($stmt->error) . "</div>";
                }
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cliente - Apple Store Perú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet"> 
    <style>
        body {
            background-color: var(--apple-dark); 
            color: var(--apple-text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .register-container {
            background-color: var(--card-bg); 
            color: var(--apple-dark);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 450px;
        }
        .text-apple { color: var(--apple-link); }
    </style>
</head>
<body>
    <div class="register-container">
        <h3 class="text-center mb-4 fw-bold">Registro de Cliente</h3>
        <p class="text-center text-muted mb-4">Crea tu cuenta para guardar tu historial y favoritos.</p>

        <?php echo $mensaje; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre Completo</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            
            <div class="mb-3">
                <label for="correo" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="correo" name="correo" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Contraseña (Mín. 6 caracteres)</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-user-plus me-2"></i> Registrarse</button>
            </div>
            <div class="text-center mt-3">
                 <p class="mb-1 small">¿Ya tienes cuenta? <a href="login_cliente.php" class="text-apple fw-bold">Inicia Sesión</a></p>
                 <a href="index.php" class="text-muted small">Volver a la Tienda</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>