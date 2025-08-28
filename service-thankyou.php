<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

// Возможные имена полей
$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

// Извлечение значений
$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Andes Game Studio C.A. – Tu socio para el desarrollo de juegos móviles Match-3 innovadores y adictivos. Creamos experiencias inolvidables para iOS y Android.">
    <meta name="keywords" content="Andes Game Studio, desarrollo de juegos, juegos móviles, Match-3, iOS, Android, estudio de videojuegos, Venezuela, desarrollo de apps, juegos personalizados, monetización de juegos">
    <title>Andes Game Studio C.A. | Desarrollo de Juegos Match-3 Móviles</title>
    

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- AOS (Animate On Scroll) CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Google Fonts (Poppins) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="frontend/frontend.css">
<link rel="icon" type="image/png" href="frontend/images/favicon.png">
</head>
<body>

    <!-- Cookie Consent Banner -->
    <div id="cookie-banner" class="cookie-banner fixed-bottom p-3 bg-dark text-light shadow-lg flex-column flex-md-row justify-content-between align-items-center">
        <p class="mb-3 mb-md-0 me-md-3 text-center text-md-start">Utilizamos cookies para mejorar tu experiencia en nuestro sitio web. Consulta nuestra <a href="cookie-statement.php" class="text-decoration-none text-info">Política de Cookies</a>.</p>
        <div class="d-flex gap-2">
            <button id="accept-cookies" class="btn btn-primary">Aceptar todo</button>
            <button id="reject-cookies" class="btn btn-secondary">Rechazar</button>
        </div>
    </div>

    <!-- Header -->
    <header class="navbar navbar-expand-lg navbar-dark fixed-top py-3" data-aos="fade-down">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="./">
                <img src="frontend/images/logo.png" alt="Andes Game Studio C.A. Logo" class="logo-img me-2">
                <span class="fw-bold">Andes Game Studio C.A.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php#hero">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#about">Sobre Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#services">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#how-it-works">Proceso</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#features">Características</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#pricing">Presupuesto</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#team">Equipo</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="hero" class="hero-section vh-100 d-flex align-items-center justify-content-center text-center text-light position-relative overflow-hidden">
            <div class="hero-bg-overlay"></div>
            <div class="hero-bg-image" style="background-image: url('frontend/images/media/hero-background-gaming_2.png');"></div>
            <div class="container position-relative z-1" data-aos="fade-up" data-aos-duration="1200">
                <h1 class="display-2 fw-bold mb-4">
                    Desarrollamos mundos. Creamos adicciones.
                    <br><span id="typed-text" class="typed-text-effect"></span>
                </h1>
                <p class="lead mb-5 fs-4">Tu próxima aventura Match-3 comienza aquí.</p>
                <a href="index.php#pricing" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill animated-button" data-aos="fade-up" data-aos-delay="800">¡Empieza tu Juego!</a>
            </div>
        </section>

        <div class="container py-5">
            <div id="thankyou-container">
  <p class="message-text">Gracias por su interés en {{service-name-policy}}.</p>
  <p class="confirmation-text">Hemos recibido su formulario correctamente. Un especialista se pondrá en contacto con usted a la brevedad para ofrecerle la asistencia necesaria.</p>
  <p class="closing-text">Agradecemos su confianza y quedamos a su disposición para cualquier consulta adicional.</p>
</div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="footer-section py-5 text-light position-relative mt-auto" data-aos="fade-up">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <a class="navbar-brand d-flex align-items-center mb-3" href="./">
                        <img src="frontend/images/logo.png" alt="Andes Game Studio C.A. Logo" class="logo-img me-2">
                        <span class="fw-bold fs-5">Andes Game Studio C.A.</span>
                    </a>
                    <p class="mt-3">Desarrollamos videojuegos móviles (iOS & Android) que cautivan y entretienen a millones.</p>
                    <p class="small">© 2025 Andes Game Studio C.A. Todos los derechos reservados.</p>
                </div>

                <div class="col-md-6 col-lg-3">
                    <h5 class="fw-bold mb-4 text-primary-gradient">Enlaces Rápidos</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="index.php#about" class="text-decoration-none text-light-hover">Sobre Nosotros</a></li>
                        <li><a href="index.php#services" class="text-decoration-none text-light-hover">Servicios</a></li>
                        <li><a href="index.php#pricing" class="text-decoration-none text-light-hover">Solicitar Presupuesto</a></li>
                        <li><a href="index.php#faq" class="text-decoration-none text-light-hover">FAQ</a></li>
                    </ul>
                </div>

                <div class="col-md-6 col-lg-3">
                    <h5 class="fw-bold mb-4 text-primary-gradient">Legal</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="privacy-statement.php" class="text-decoration-none text-light-hover">Política de Privacidad</a></li>
                        <li><a href="terms-of-service.php" class="text-decoration-none text-light-hover">Términos y Condiciones</a></li>
                        <li><a href="legal-notice.php" class="text-decoration-none text-light-hover">Descargo de Responsabilidad</a></li>
                        <li><a href="cookie-statement.php" class="text-decoration-none text-light-hover">Política de Cookies</a></li>
                    </ul>
                </div>

            </div>
            <hr class="my-4 border-secondary">
            <div class="text-center small">
                <p class="mb-0">Andes Game Studio C.A. – Dirección: Calle la Guairita, Edif. Los Roques, Piso 4, Chuao, Caracas, Venezuela – Tel: +58 (212) 993-2140 | +58 (424) 212-8326</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS (with Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS (Animate On Scroll) JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Typed.js (for typewriter effect) -->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <!-- Leaflet.js (for interactive map) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Custom JavaScript -->
    <script src="frontend/theme.js"></script>
</body>
</html>
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>