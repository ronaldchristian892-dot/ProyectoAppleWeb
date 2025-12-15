<?php
include("conexion.php");
session_start();

if (isset($_SESSION['cliente_id'])) {
    header("location: index.php"); 
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $correo = trim($_POST['correo'] ?? '');
    $password_ingresada = $_POST['password'] ?? '';
    
    $sql = "SELECT id_cliente, nombre, password_hash FROM clientes WHERE correo = ?";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
         $mensaje = "<div class='alert alert-danger' role='alert'>Error interno al preparar la consulta.</div>";
    } else {
        $stmt->bind_param("s", $correo); 
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $hash_almacenado = $row['password_hash'];
            
            if (password_verify($password_ingresada, $hash_almacenado)) {
                
                $_SESSION['cliente_id'] = $row['id_cliente'];
                $_SESSION['cliente_nombre'] = $row['nombre'];
                
                header("location: index.php?login=success");
                exit;
                
            } else {
                $mensaje = "<div class='alert alert-danger' role='alert'>Credenciales incorrectas.</div>";
            }
            
        } else {
            $mensaje = "<div class='alert alert-danger' role='alert'>Credenciales incorrectas.</div>";
        }
        
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión Cliente - Apple Store Perú</title>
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
        .login-container {
            background-color: var(--card-bg); 
            color: var(--apple-dark);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
        }
        .text-apple { color: var(--apple-link); }
    </style>
</head>
<body>
    <div class="login-container">
        <h3 class="text-center mb-4 fw-bold">Acceso de Clientes</h3>
        <p class="text-center text-muted mb-4">Ingresa con tu correo y contraseña.</p>

        <?php 
        if (isset($_GET['registro']) && $_GET['registro'] == 'exito') {
            echo "<div class='alert alert-success' role='alert'>¡Registro exitoso! Por favor, inicia sesión.</div>";
        }
        echo $mensaje; 
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="mb-3">
                <label for="correo" class="form-label">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="correo" name="correo" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión</button>
            </div>
            <div class="text-center mt-3">
                 <p class="mb-1 small">¿No tienes cuenta? <a href="registro_cliente.php" class="text-apple fw-bold">Regístrate aquí</a></p>
                 <a href="index.php" class="text-muted small">Volver a la Tienda</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>