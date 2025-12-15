<?php 
session_start();
include("conexion.php"); 

$sql = "SELECT id, nombre, descripcion, precio, imagen FROM store LIMIT 9"; 
$result = $conn->query($sql);

$carrito_count = count($_SESSION['carrito'] ?? []);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Apple Store Perú | La Innovación Definitiva en Tecnología</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark sticky-top" aria-label="Navegación Principal de la Tienda Apple">
            <div class="container">
                <a class="navbar-brand" href="#home"><i class="fab fa-apple"></i> Apple Store Perú</a>
                <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="#home">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">Nosotros</a></li>
                        <li class="nav-item"><a class="nav-link" href="#experiencia">Experiencia</a></li>
                        <li class="nav-item"><a class="nav-link" href="#productos">Productos</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
                        
                        <?php if (isset($_SESSION['cliente_id'])): ?>
                            <li class="nav-item">
                                <a href="logout_cliente.php" class="nav-link ms-3 text-warning">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a href="login_cliente.php" class="nav-link ms-3 text-info">
                                    <i class="fas fa-user"></i> Mi Cuenta
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="nav-item">
                            <a href="carrito.php" class="nav-link btn btn-sm btn-primary ms-3">
                                <i class="fas fa-shopping-cart"></i>
                                Carrito (<?php echo $carrito_count; ?>)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero d-flex align-items-center" id="home" aria-labelledby="heroHeading">
            <img 
                src="img/applestore01.jpg" 
                alt="Fondo de Apple Store" 
                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;"
            >
            
            <div class="container text-center">
                <div class="hero-content animate__animated animate__fadeIn">
                    <h1 id="heroHeading" class="display-1 fw-bolder animate__fadeInDown">Bienvenido a Apple Store</h1>
                    <p class="lead fw-light animate__fadeInUp">La tecnología que redefine tu mundo. Solo en Perú.</p>
                    <a href="#productos" class="btn btn-outline-light btn-lg mt-4 animate__zoomIn scroll-link pulse-btn">Explorar Productos</a>
                </div>
            </div>
        </section>

        <section id="about" class="container-fluid py-5 bg-white">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 order-lg-2">
                        <img class="img-fluid rounded shadow-lg" src="img/about.jpg" alt="Expertos en Apple Store Perú brindando soporte técnico.">
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <h4 class="text-primary mb-2">Acerca de Nosotros</h4>
                        <h2 class="display-6 mb-4 fw-bold">Llevando la innovación de Apple a Perú</h2>
                        
                        <p class="mb-4 text-muted">
                            Somos el principal distribuidor de productos Apple en Perú, impulsados por la misión de acercar la tecnología más avanzada a cada usuario. Desde el lanzamiento del último iPhone hasta la configuración de un ecosistema Mac completo, nuestro equipo de expertos está certificado para brindarle asesoría y soporte inigualable.
                        </p>
                        <p class="mb-4 text-muted">
                            Nuestra Visión: Ser el puente de confianza entre la innovación global de Apple y nuestros clientes peruanos. Solo vendemos productos originales, directos de fábrica, asegurando que su inversión esté protegida por la garantía oficial.
                        </p>
                        
                        <div class="row pt-3">
                            <div class="col-sm-6">
                                <p class="fw-bold"><i class="fa fa-check-circle text-primary me-2"></i>Productos 100% Originales</p>
                                <p class="fw-bold"><i class="fa fa-check-circle text-primary me-2"></i>Expertos Certificados Apple</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="fw-bold"><i class="fa fa-check-circle text-primary me-2"></i>Garantía y Soporte Oficial</p>
                                <p class="fw-bold"><i class="fa fa-check-circle text-primary me-2"></i>Entrega Rápida y Segura en Lima</p>
                            </div>
                        </div>
                        
                           <p class="mt-4 small text-muted">
                                Visite nuestra tienda y descubra el valor de una experiencia de compra respaldada por la calidad, el conocimiento técnico y el compromiso total con su satisfacción.
                           </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="experiencia" class="container-fluid py-5 bg-light-subtle">
            <div class="container text-center">
                <h4 class="text-primary mb-2">Valor Agregado</h4>
                <h2 class="display-6 mb-5 fw-bold">La Experiencia Apple Definitiva</h2>
                
                <div class="row g-4">
                    
                    <div class="col-sm-6 col-lg-4">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <i class="fas fa-microchip fa-3x text-primary mb-3"></i>
                            <h5 class="fw-bold">Tecnología de Punta</h5>
                            <p class="text-muted">
                                Somos los primeros en ofrecer los lanzamientos globales de Apple. Acceda a la última generación de iPhones, MacBooks con chips M-series y dispositivos Watch Series, garantizando que siempre estará a la vanguardia de la innovación.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-lg-4">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                            <h5 class="fw-bold">Soporte Certificado</h5>
                            <p class="text-muted">
                                Toda compra incluye garantía oficial completa. Nuestro equipo de técnicos certificados por Apple maneja cualquier duda o incidencia, ofreciéndote reparaciones y soporte técnico de confianza total y utilizando piezas 100% originales.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-lg-4">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                            <h5 class="fw-bold">Financiamiento Flexible</h5>
                            <p class="text-muted">
                                Facilitamos tu acceso a la tecnología Apple. Ofrecemos planes de pago flexibles, incluyendo opciones a meses sin intereses y convenios con las principales entidades bancarias del Perú, adaptándonos a su presupuesto.
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-4">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                            <h5 class="fw-bold">Logística Segura</h5>
                            <p class="text-muted">
                                Garantizamos la entrega de sus productos con un embalaje seguro y seguimiento en tiempo real. Todos nuestros envíos están asegurados contra pérdida o daño hasta que usted lo reciba.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-lg-4">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                            <h5 class="fw-bold">Configuración Rápida</h5>
                            <p class="text-muted">
                                Servicio gratuito de configuración inicial de su nuevo dispositivo (iCloud, Apple ID, transferencia de datos) para que pueda empezar a usar su tecnología Apple de inmediato.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-lg-4">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <i class="fas fa-recycle fa-3x text-primary mb-3"></i>
                            <h5 class="fw-bold">Trade-In y Reciclaje</h5>
                            <p class="text-muted">
                                Valore su dispositivo Apple antiguo para obtener crédito en la compra de uno nuevo. Contribuimos a la sostenibilidad con nuestro programa de reciclaje responsable de equipos.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        
        <section id="productos" class="container-fluid products pb-5 pt-5">
            <div class="container products-mini">
                <div class="mx-auto text-center mb-5" style="max-width: 700px;">
                    <h4 class="text-primary mb-2">Productos Destacados</h4>
                    <h2 class="display-6 mb-5 fw-bold">Explora la vanguardia de la innovación</h2>
                    <p class="mb-0 text-muted">Los artículos más populares y mejor valorados por nuestros clientes.</p>
                </div>

                <div class="row g-4">
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $id_html = htmlspecialchars($row['id']);
                            $nombre_html = htmlspecialchars($row['nombre']);
                            $desc_html = htmlspecialchars($row['descripcion']);
                            $img_html = htmlspecialchars($row['imagen']);
                            $precio_db = htmlspecialchars($row['precio']);
                            $precio_display = '$' . number_format($row['precio'], 2, '.', ',');

                            echo '
                            <div class="col-sm-6 col-lg-4">
                                <div class="product-item h-100 animate__animated animate__fadeInUp">
                                    <div class="product-img"><img src="' . $img_html . '" class="img-fluid w-100 h-100" alt="' . $nombre_html . '"></div>
                                    <div class="p-4 d-flex flex-column justify-content-between">
                                        <div>
                                            <h5>' . $nombre_html . '</h5>
                                            <p class="text-muted">' . $desc_html . '</p>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="product-price mb-0">' . $precio_display . '</h6>
                                            
                                            <form method="POST" action="carrito.php">
                                                <input type="hidden" name="producto_id" value="' . $id_html . '">
                                                <input type="hidden" name="nombre" value="' . $nombre_html . '">
                                                <input type="hidden" name="precio" value="' . $precio_db . '">
                                                <button type="submit" name="agregar" class="btn btn-primary"><i class="fas fa-cart-plus me-1"></i> Añadir</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            ';
                        }
                    } else {
                        echo '<div class="col-12 text-center"><p>No hay productos disponibles actualmente.</p></div>';
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="cartToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-shopping-cart text-primary me-2"></i>
                <strong class="me-auto">Apple Store Perú</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                </div>
        </div>
    </div>
    
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row g-4 border-bottom pb-4 mb-4">
                
                <div class="col-md-3">
                    <h5 class="text-primary mb-3">Explorar la Tienda</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#home">Inicio</a></li>
                        <li><a href="#productos">Todos los Productos</a></li>
                        <li><a href="#experiencia">Servicios y Valor</a></li>
                        <li><a href="#about">Acerca de Apple Store Perú</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h5 class="text-primary mb-3">Centro de Soporte</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Centro de Ayuda / FAQ</a></li>
                        <li><a href="#">Estado de tu Pedido</a></li>
                        <li><a href="#">Política de Garantía</a></li>
                        <li><a href="#">Política de Devoluciones</a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <h5 class="text-primary mb-3">Contacto Directo</h5>
                    <ul class="list-unstyled small text-light">
                        <li class="mb-2"><i class="fas fa-map-marker-alt text-primary me-2"></i> Av. Javier Prado Este 1500, Lima</li>
                        <li class="mb-2"><i class="fas fa-phone-alt text-primary me-2"></i> (01) 640-5000</li>
                        <li class="mb-2"><i class="fas fa-envelope text-primary me-2"></i> soporte@applestoreperu.com</li>
                        <li class="mb-2"><i class="fas fa-clock text-primary me-2"></i> Lunes a Viernes: 9am - 7pm</li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <h5 class="text-primary mb-3">Legal y Conéctate</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Términos y Condiciones</a></li>
                        <li><a href="#">Política de Privacidad</a></li>
                        <li><a href="#">Libro de Reclamaciones</a></li>
                    </ul>
                    <div class="social-links-footer mt-3">
                        <a href="#" aria-label="Síguenos en Facebook"><i class="fab fa-facebook-f fa-lg me-3 text-white"></i></a>
                        <a href="#" aria-label="Síguenos en Instagram"><i class="fab fa-instagram fa-lg me-3 text-white"></i></a>
                        <a href="#" aria-label="Síguenos en Twitter"><i class="fab fa-twitter fa-lg me-3 text-white"></i></a>
                    </div>
                </div>

            </div>
            
            <div class="text-center">
                <p class="mb-0 small text-muted">&copy; 2025 Apple Store Perú. Todos los derechos reservados. Distribuidor Autorizado.</p>
            </div>
            
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>