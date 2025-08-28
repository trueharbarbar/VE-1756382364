<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : 'H6pw3VHBRh5wG2hs';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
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
                    <li class="nav-item"><a class="nav-link" href="#hero">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Sobre Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">Proceso</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Características</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Presupuesto</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Equipo</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="hero" class="hero-section d-flex align-items-center justify-content-center text-center text-light position-relative overflow-hidden">
            <div class="hero-bg-overlay"></div>
            <div class="hero-bg-image" style="background-image: url('frontend/images/media/hero-background-gaming_2.png');"></div>
            <div class="container position-relative z-1" data-aos="fade-up" data-aos-duration="1200">
                <h1 class="display-2 fw-bold mb-4">
                    Desarrollamos mundos. Creamos adicciones.
                    <br><span id="typed-text" class="typed-text-effect"></span>
                </h1>
                <p class="lead mb-5 fs-4">Tu próxima aventura Match-3 comienza aquí.</p>
                <a href="#pricing" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill animated-button" data-aos="fade-up" data-aos-delay="800">¡Empieza tu Juego!</a>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Nuestra Historia y Valores</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Explora los hitos que nos definen y la pasión que impulsa cada Match-3 que creamos.</p>
                <div id="map-container" class="map-container shadow-lg rounded-4" data-aos="zoom-in" data-aos-duration="1000"></div>
                <div class="row mt-5 text-center">
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                        <i class="bi bi-lightbulb icon-lg mb-3"></i>
                        <h4 class="fw-bold">Innovación Constante</h4>
                        <p>Siempre buscando nuevas mecánicas y experiencias para cautivar a los jugadores.</p>
                    </div>
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                        <i class="bi bi-people icon-lg mb-3"></i>
                        <h4 class="fw-bold">Colaboración y Transparencia</h4>
                        <p>Trabajamos de la mano con nuestros clientes, asegurando un proceso claro y efectivo.</p>
                    </div>
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                        <i class="bi bi-award icon-lg mb-3"></i>
                        <h4 class="fw-bold">Calidad Superior</h4>
                        <p>Comprometidos con la excelencia en cada pixel y línea de código.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="services-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Nuestros Servicios de Desarrollo</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Desde la idea inicial hasta el lanzamiento y más allá, te acompañamos en cada paso.</p>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="card service-card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                            <img class="card-img-top" src="frontend/images/media/match3-dev-microdemo_2.png" aria-label="Microdemo de desarrollo de juego match-3"/>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2">Desarrollo Personalizado de Match-3</h5>
                                <p class="card-text">Creamos tu juego Match-3 desde cero, con mecánicas únicas y un diseño visual cautivador, adaptado a tu visión.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="card service-card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                            <img class="card-img-top" src="frontend/images/media/performance-ux-microdemo_2.png" aria-label="Microdemo de optimización de rendimiento de juegos"/>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2">Optimización de Rendimiento y UX</h5>
                                <p class="card-text">Aseguramos que tu juego funcione de manera fluida en todos los dispositivos, con una interfaz intuitiva y una experiencia de usuario excepcional.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="card service-card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                            <img class="card-img-top" src="frontend/images/media/monetization-strategy-microdemo_2.png" aria-label="Microdemo de estrategias de monetización"/>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2">Estrategias de Monetización y Crecimiento</h5>
                                <p class="card-text">Implementamos modelos de monetización efectivos (IAP, anuncios) y estrategias de retención para maximizar el éxito de tu juego.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="card service-card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                            <img class="card-img-top" src="frontend/images/media/level-design-microdemo_2.png" aria-label="Microdemo de diseño de niveles"/>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2">Diseño de Niveles y Contenido</h5>
                                <p class="card-text">Creamos niveles desafiantes y atractivos, asegurando una curva de dificultad equilibrada y contenido fresco para mantener a los jugadores enganchados.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                        <div class="card service-card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                            <img class="card-img-top" src="frontend/images/media/art-animation-microdemo_2.png" aria-label="Microdemo de arte y animación"/>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2">Arte y Animación 2D/3D</h5>
                                <p class="card-text">Desde personajes vibrantes hasta efectos visuales deslumbrantes, nuestro equipo de artistas da vida a tu visión con arte de alta calidad.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
                        <div class="card service-card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
                            <img class="card-img-top" src="frontend/images/media/post-launch-support-microdemo_2.png" aria-label="Microdemo de soporte post-lanzamiento"/>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold mb-2">Soporte y Actualizaciones Post-Lanzamiento</h5>
                                <p class="card-text">Ofrecemos soporte continuo, actualizaciones de contenido y mantenimiento para garantizar la longevidad y el éxito de tu juego.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="how-it-works-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Nuestro Proceso Creativo</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Convertimos tus ideas en juegos Match-3 exitosos a través de un proceso estructurado y colaborativo.</p>
                <div class="process-diagram">
                    <div class="process-step" data-aos="fade-in" data-aos-delay="100">
                        <div class="step-icon"><i class="bi bi-chat-dots"></i></div>
                        <h4 class="fw-bold mt-3">1. Consulta Inicial</h4>
                        <p>Entendemos tu visión, objetivos y requisitos específicos para tu juego.</p>
                    </div>
                    <div class="process-line" data-aos="grow-line" data-aos-delay="300"></div>
                    <div class="process-step" data-aos="fade-in" data-aos-delay="400">
                        <div class="step-icon"><i class="bi bi-brush"></i></div>
                        <h4 class="fw-bold mt-3">2. Diseño y Prototipo</h4>
                        <p>Desarrollamos conceptos, arte, mecánicas y creamos un prototipo jugable.</p>
                    </div>
                    <div class="process-line" data-aos="grow-line" data-aos-delay="600"></div>
                    <div class="process-step" data-aos="fade-in" data-aos-delay="700">
                        <div class="step-icon"><i class="bi bi-code-slash"></i></div>
                        <h4 class="fw-bold mt-3">3. Desarrollo y Pruebas</h4>
                        <p>Construimos el juego, implementamos características y realizamos pruebas exhaustivas.</p>
                    </div>
                    <div class="process-line" data-aos="grow-line" data-aos-delay="900"></div>
                    <div class="process-step" data-aos="fade-in" data-aos-delay="1000">
                        <div class="step-icon"><i class="bi bi-rocket-takeoff"></i></div>
                        <h4 class="fw-bold mt-3">4. Lanzamiento y Soporte</h4>
                        <p>Publicamos tu juego en las tiendas y ofrecemos soporte continuo post-lanzamiento.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Características Destacadas</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Lo que hace que nuestros juegos Match-3 sean irresistibles y exitosos.</p>

                <div class="row align-items-center mb-5 feature-item">
                    <div class="col-md-6 text-center text-md-start" data-aos="fade-right">
                        <i class="bi bi-gem icon-xl mb-3 feature-icon"></i>
                        <h4 class="fw-bold">Mecánicas de Juego Innovadoras</h4>
                        <p>Vamos más allá de lo tradicional, incorporando giros frescos y desafíos únicos que mantienen a los jugadores enganchados por horas.</p>
                        <span class="badge bg-primary-gradient feature-tag">Jugabilidad Adictiva</span>
                    </div>
                    <div class="col-md-6 text-center" data-aos="fade-left">
                        <img src="frontend/images/media/innovative-mechanics_2.png" alt="Mecánicas de juego innovadoras" class="img-fluid rounded-4 shadow-lg feature-img">
                    </div>
                </div>

                <div class="row align-items-center mb-5 feature-item flex-row-reverse">
                    <div class="col-md-6 text-center text-md-start" data-aos="fade-left">
                        <i class="bi bi-palette icon-xl mb-3 feature-icon"></i>
                        <h4 class="fw-bold">Gráficos Impresionantes y Animaciones Fluidas</h4>
                        <p>Cada elemento visual está diseñado con meticulosidad, desde los personajes hasta los efectos de explosión, creando una experiencia visualmente rica.</p>
                        <span class="badge bg-primary-gradient feature-tag">Estética Cautivadora</span>
                    </div>
                    <div class="col-md-6 text-center" data-aos="fade-right">
                        <img src="frontend/images/media/stunning-graphics_2.png" alt="Gráficos impresionantes" class="img-fluid rounded-4 shadow-lg feature-img">
                    </div>
                </div>

                <div class="row align-items-center mb-5 feature-item">
                    <div class="col-md-6 text-center text-md-start" data-aos="fade-right">
                        <i class="bi bi-graph-up icon-xl mb-3 feature-icon"></i>
                        <h4 class="fw-bold">Sistemas de Monetización Inteligentes</h4>
                        <p>Implementamos estrategias de monetización equilibradas que maximizan los ingresos sin comprometer la experiencia del jugador.</p>
                        <span class="badge bg-primary-gradient feature-tag">Rentabilidad Optimizada</span>
                    </div>
                    <div class="col-md-6 text-center" data-aos="fade-left">
                        <img src="frontend/images/media/smart-monetization_2.png" alt="Sistemas de monetización inteligentes" class="img-fluid rounded-4 shadow-lg feature-img">
                    </div>
                </div>

                <div class="row align-items-center feature-item flex-row-reverse">
                    <div class="col-md-6 text-center text-md-start" data-aos="fade-left">
                        <i class="bi bi-globe icon-xl mb-3 feature-icon"></i>
                        <h4 class="fw-bold">Compatibilidad Multiplataforma y Rendimiento Óptimo</h4>
                        <p>Desarrollamos juegos que funcionan a la perfección en iOS y Android, adaptándose a diferentes tamaños de pantalla y especificaciones técnicas.</p>
                        <span class="badge bg-primary-gradient feature-tag">Acceso Universal</span>
                    </div>
                    <div class="col-md-6 text-center" data-aos="fade-right">
                        <img src="frontend/images/media/cross-platform-compatibility_2.png" alt="Compatibilidad multiplataforma" class="img-fluid rounded-4 shadow-lg feature-img">
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section (Order Form) -->
        <section id="pricing" class="pricing-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Calcula tu Proyecto Ideal</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Personaliza tu juego Match-3 y obtén una estimación de presupuesto.</p>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card p-4 p-md-5 bg-dark-alt border-0 shadow-lg rounded-4" data-aos="fade-up" data-aos-delay="300">
                            <form id="game-order-form" action="service-thankyou.php" method="POST" class="needs-validation" novalidate>
                                <input type="hidden" name="selected-service" id="selected-service-input" value="Desarrollo de Juego Match-3 Personalizado">

                                <div class="mb-4">
                                    <label for="projectName" class="form-label fw-bold">Nombre de tu Proyecto <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" id="projectName" name="projectName" placeholder="Ej: Gemas del Dragón" required pattern="^[A-Za-z0-9\s]{3,50}$">
                                    <div class="invalid-feedback">Por favor, introduce un nombre de proyecto válido (3-50 caracteres alfanuméricos).</div>
                                    <div class="form-text text-muted">Ejemplo: Gemas del Dragón</div>
                                </div>

                                <div class="mb-4">
                                    <label for="clientName" class="form-label fw-bold">Tu Nombre Completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" id="clientName" name="clientName" placeholder="Ej: Juan Pérez" required pattern="^[A-Za-zñÑáéíóúÁÉÍÓÚ\s]{3,100}$">
                                    <div class="invalid-feedback">Por favor, introduce tu nombre completo (mínimo 3 caracteres).</div>
                                    <div class="form-text text-muted">Ejemplo: Juan Pérez</div>
                                </div>

                                <div class="mb-4">
                                    <label for="clientEmail" class="form-label fw-bold">Tu Correo Electrónico <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control form-control-lg" id="clientEmail" name="clientEmail" placeholder="Ej: tu.correo@ejemplo.com" required>
                                    <div class="invalid-feedback">Por favor, introduce un correo electrónico válido.</div>
                                    <div class="form-text text-muted">Ejemplo: tu.correo@ejemplo.com</div>
                                </div>

                                <div class="mb-4">
                                    <label for="projectDescription" class="form-label fw-bold">Descripción del Proyecto</label>
                                    <textarea class="form-control form-control-lg" id="projectDescription" name="projectDescription" rows="5" placeholder="Describe tu idea de juego, mecánicas deseadas, estilo artístico, etc."></textarea>
                                    <div class="form-text text-muted">Ejemplo: Un juego Match-3 con temática de fantasía, donde los jugadores recolectan gemas para derrotar monstruos.</div>
                                </div>

                                <div class="mb-4">
                                    <label for="budgetRange" class="form-label fw-bold">Presupuesto Estimado: <span id="budget-display" class="text-primary fw-bold">$5,000 - $10,000</span></label>
                                    <input type="range" class="form-range" id="budgetRange" name="budgetRange" min="5000" max="100000" step="5000" value="10000">
                                    <div class="form-text text-muted">Ajusta el rango para tu inversión.</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Características Adicionales:</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Multiplayer" id="featureMultiplayer" name="features[]">
                                        <label class="form-check-label" for="featureMultiplayer">Modo Multijugador</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Leaderboards" id="featureLeaderboards" name="features[]">
                                        <label class="form-check-label" for="featureLeaderboards">Tablas de Clasificación Globales</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="InAppPurchases" id="featureIAP" name="features[]">
                                        <label class="form-check-label" for="featureIAP">Compras dentro de la aplicación (IAP)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="CustomArt" id="featureCustomArt" name="features[]">
                                        <label class="form-check-label" for="featureCustomArt">Arte y Animación Personalizados</label>
                                    </div>
                                    <div class="form-text text-muted">Selecciona las funcionalidades que te interesan.</div>
                                </div>

                                <div class="text-center mt-5">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-pill animated-button">Solicitar Presupuesto</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="faq-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Preguntas Frecuentes</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Encuentra respuestas a las dudas más comunes sobre nuestro trabajo.</p>

                <div class="row">
                    <div class="col-md-6">
                        <div class="list-group faq-questions shadow-lg rounded-4" data-aos="fade-right" data-aos-delay="300">
                            <a href="#" class="list-group-item list-group-item-action active" data-faq-target="answer1">¿Qué tipo de juegos Match-3 desarrollan?</a>
                            <a href="#" class="list-group-item list-group-item-action" data-faq-target="answer2">¿Cuál es el tiempo promedio de desarrollo?</a>
                            <a href="#" class="list-group-item list-group-item-action" data-faq-target="answer3">¿Ofrecen servicios de monetización?</a>
                            <a href="#" class="list-group-item list-group-item-action" data-faq-target="answer4">¿Necesito tener una idea de juego ya formada?</a>
                            <a href="#" class="list-group-item list-group-item-action" data-faq-target="answer5">¿Qué plataformas cubren?</a>
                            <a href="#" class="list-group-item list-group-item-action" data-faq-target="answer6">¿Cómo funciona el proceso de pago?</a>
                        </div>
                    </div>
                    <div class="col-md-6 mt-4 mt-md-0">
                        <div id="faq-answer-display" class="faq-answers card p-4 shadow-lg rounded-4 bg-dark-alt" data-aos="fade-left" data-aos-delay="400">
                            <div id="answer1" class="faq-answer active">
                                <h5 class="fw-bold text-primary">¿Qué tipo de juegos Match-3 desarrollan?</h5>
                                <p>Nos especializamos en una amplia gama de juegos Match-3, desde los clásicos con gemas y dulces hasta conceptos más innovadores con elementos de RPG, construcción o narrativa. Adaptamos el estilo y las mecánicas a la visión de nuestros clientes.</p>
                            </div>
                            <div id="answer2" class="faq-answer">
                                <h5 class="fw-bold text-primary">¿Cuál es el tiempo promedio de desarrollo?</h5>
                                <p>El tiempo de desarrollo varía significativamente según la complejidad del juego, las características deseadas y el alcance del proyecto. Un juego Match-3 estándar puede tomar entre 4 y 8 meses, mientras que proyectos más ambiciosos pueden extenderse más.</p>
                            </div>
                            <div id="answer3" class="faq-answer">
                                <h5 class="fw-bold text-primary">¿Ofrecen servicios de monetización?</h5>
                                <p>Sí, integramos estrategias de monetización efectivas como compras dentro de la aplicación (IAP), anuncios recompensados y suscripciones. Nuestro objetivo es maximizar los ingresos sin comprometer la experiencia de juego.</p>
                            </div>
                            <div id="answer4" class="faq-answer">
                                <h5 class="fw-bold text-primary">¿Necesito tener una idea de juego ya formada?</h5>
                                <p>No necesariamente. Podemos trabajar contigo desde una idea muy básica, ayudándote a conceptualizar, diseñar mecánicas y desarrollar el arte. Si ya tienes una visión clara, la haremos realidad con nuestra experiencia.</p>
                            </div>
                            <div id="answer5" class="faq-answer">
                                <h5 class="fw-bold text-primary">¿Qué plataformas cubren?</h5>
                                <p>Desarrollamos principalmente para plataformas móviles: iOS (Apple App Store) y Android (Google Play Store). Nuestros juegos están optimizados para funcionar de manera excelente en una amplia variedad de dispositivos.</p>
                            </div>
                            <div id="answer6" class="faq-answer">
                                <h5 class="fw-bold text-primary">¿Cómo funciona el proceso de pago?</h5>
                                <p>Generalmente, trabajamos con un esquema de pagos por hitos. Se establece un pago inicial y luego pagos parciales al completar fases clave del desarrollo (diseño, prototipo, alfa, beta, lanzamiento). Esto asegura transparencia y progreso constante.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team" class="team-section py-5 py-md-5 text-light position-relative">
            <div class="container py-5">
                <h2 class="text-center display-4 fw-bold mb-5 section-title" data-aos="fade-up">Conoce a Nuestro Equipo</h2>
                <p class="text-center lead mb-5" data-aos="fade-up" data-aos-delay="200">Detrás de cada gema y explosión, hay un equipo apasionado y talentoso.</p>

                <div class="row g-4 justify-content-center">
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                        <div class="team-card bg-dark-alt rounded-4 shadow-lg p-3 text-center position-relative overflow-hidden">
                            <img src="frontend/images/carlos-rodriguez.webp" alt="Avatar de Carlos Rodríguez" class="img-fluid rounded-circle mb-3 team-avatar">
                            <h5 class="fw-bold mb-1">Carlos Rodríguez</h5>
                            <p class="text-primary mb-2">Director Creativo</p>
                            <div class="fun-fact-overlay p-3 d-flex align-items-center justify-content-center">
                                <p class="mb-0">"Mi récord en Match-3 es de 1.5 millones de puntos en un solo nivel. ¡Soy adicto a mi propio trabajo!"</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                        <div class="team-card bg-dark-alt rounded-4 shadow-lg p-3 text-center position-relative overflow-hidden">
                            <img src="frontend/images/sofia-garcia.webp" alt="Avatar de Sofía García" class="img-fluid rounded-circle mb-3 team-avatar">
                            <h5 class="fw-bold mb-1">Sofía García</h5>
                            <p class="text-primary mb-2">Lead Developer</p>
                            <div class="fun-fact-overlay p-3 d-flex align-items-center justify-content-center">
                                <p class="mb-0">"Soy capaz de depurar código mientras resuelvo un puzzle de 1000 piezas. Multitarea nivel experto."</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                        <div class="team-card bg-dark-alt rounded-4 shadow-lg p-3 text-center position-relative overflow-hidden">
                            <img src="frontend/images/miguel-hernandez.webp" alt="Avatar de Miguel Hernández" class="img-fluid rounded-circle mb-3 team-avatar">
                            <h5 class="fw-bold mb-1">Miguel Hernández</h5>
                            <p class="text-primary mb-2">Artista Principal</p>
                            <div class="fun-fact-overlay p-3 d-flex align-items-center justify-content-center">
                                <p class="mb-0">"Mis sueños son en 2D y 3D, con explosiones de color y gemas brillantes. Siempre estoy dibujando."</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
                        <div class="team-card bg-dark-alt rounded-4 shadow-lg p-3 text-center position-relative overflow-hidden">
                            <img src="frontend/images/elena-morales.webp" alt="Avatar de Elena Morales" class="img-fluid rounded-circle mb-3 team-avatar">
                            <h5 class="fw-bold mb-1">Elena Morales</h5>
                            <p class="text-primary mb-2">Diseñadora de Niveles</p>
                            <div class="fun-fact-overlay p-3 d-flex align-items-center justify-content-center">
                                <p class="mb-0">"Puedo crear un nivel que te haga querer tirar el teléfono... y luego jugarlo otra vez. ¡Es mi superpoder!"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section (Optional, could be added later if needed, but not explicitly requested for mixed reviews) -->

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
                        <li><a href="#about" class="text-decoration-none text-light-hover">Sobre Nosotros</a></li>
                        <li><a href="#services" class="text-decoration-none text-light-hover">Servicios</a></li>
                        <li><a href="#pricing" class="text-decoration-none text-light-hover">Solicitar Presupuesto</a></li>
                        <li><a href="#faq" class="text-decoration-none text-light-hover">FAQ</a></li>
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