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
            
<div class="secureTermsHub">
<div id="cookiePolicyContainer" class="policy-container">
  <div id="introduction" class="policy-section-wrap">
    <h2 class="section-container-title">Introducción</h2>
    <p class="section-wrap-text">
      Bienvenido a la política de cookies de Andes Game Studio C.A.. En este documento detallado, explicamos de manera extensa y clara el uso de cookies en nuestro sitio web, con el objetivo de garantizar la transparencia y el cumplimiento de la normativa vigente en la República Bolivariana de Venezuela. Nuestro compromiso es proteger su privacidad y brindarle información precisa sobre cómo y por qué se recopila, utiliza y almacena la información a través de cookies en nuestro portal. Esta política se aplica a todos los usuarios y visitantes del sitio, y su utilización constituye la aceptación de las prácticas aquí descritas.
    </p>
    <p class="section-box-text">
      En Andes Game Studio C.A., entendemos la importancia de cuidar sus datos personales. Nos regimos por la legislación venezolana en materia de protección de datos personales, procurando adherirnos a las buenas prácticas internacionales en la gestión y seguridad de la información, a fin de que usted tenga el control y el conocimiento de sus derechos en relación con el manejo de la información que se genera a partir de su interacción con nuestro sitio web.
    </p>
  </div>

  <div id="cookieDefinition" class="policy-section-box">
    <h2 class="section-box-title">¿Qué son las Cookies?</h2>
    <p class="section-container-text">
      Las cookies son pequeños archivos de texto que se almacenan en su dispositivo (ordenador, teléfono móvil, tableta, etc.) cuando visita un sitio web. Estos archivos contienen información que puede ser utilizada para personalizar su experiencia, analizar tendencias, administrar el sitio, y recopilar datos demográficos de nuestros visitantes como colectivo.
    </p>
    <p class="section-wrap-text">
      Es importante destacar que el uso de cookies no afecta negativamente al rendimiento ni al funcionamiento de su dispositivo, y que su finalidad principal es mejorar su experiencia de navegación, facilitando el acceso a determinadas funcionalidades o recordando sus preferencias y opciones de configuración.
    </p>
  </div>

  <div id="cookieCategories" class="policy-section-block">
    <h2 class="section-box-title">Categorías de Cookies Utilizadas</h2>
    <p class="section-container-text">
      En Andes Game Studio C.A. utilizamos diferentes tipos de cookies para fines específicos. A continuación, se describen las categorías más relevantes:
    </p>
    <ul class="policy-list">
      <li class="list-item"><strong>Cookies necesarias:</strong> Estas cookies son esenciales para el funcionamiento del sitio web y permiten navegar y utilizar las funciones básicas de la página. Sin estas cookies, algunos servicios o funcionalidades no estarían disponibles.</li>
      <li class="list-item"><strong>Cookies funcionales:</strong> Permiten ofrecer funciones y personalización adicionales, guardando algunas de sus preferencias, como el idioma y otros ajustes regionales.</li>
      <li class="list-item"><strong>Cookies de rendimiento:</strong> Estas cookies recopilan información anónima sobre el uso del sitio web, lo que nos ayuda a mejorar su rendimiento y a comprender cómo interactúan los usuarios con nuestro contenido.</li>
      <li class="list-item"><strong>Cookies de publicidad:</strong> Se utilizan para hacer que la publicidad que se muestra sea relevante para usted. A través de estas cookies, se guarda información sobre sus hábitos de navegación, permitiendo la presentación de anuncios que puedan ser de su interés.</li>
      <li class="list-item"><strong>Cookies de terceros:</strong> En algunos casos, terceros pueden instalar cookies en nuestro sitio web para fines de analítica, publicidad u otros servicios de integración. Es importante señalar que estas cookies están sujetas a las políticas de privacidad de dichos proveedores.</li>
    </ul>
  </div>

  <div id="userConsent" class="policy-section-container">
    <h2 class="section-container-title">Consentimiento y Configuración de Cookies</h2>
    <p class="section-wrap-text">
      Al acceder y navegar por nuestro sitio web, usted otorga su consentimiento al uso de cookies conforme a la presente política. Este consentimiento se obtiene de manera explícita a través de mecanismos de aviso interactivos que se activan en el primer acceso al portal.
    </p>
    <p class="section-wrap-text">
      En Andes Game Studio C.A., le brindamos la opción de gestionar y personalizar la configuración de cookies a través de nuestro panel de control. Podrá aceptar o rechazar la mayoría de las cookies no esenciales, permitiéndole explorar la experiencia ubicada a sus necesidades y preferencias. Si decide retirar su consentimiento en cualquier momento, podrá modificar sus ajustes mediante la función correspondiente en el sitio.
    </p>
    <p class="section-block-text">
      Es importante resaltar que, al desactivar ciertas cookies, la funcionalidad del sitio podría verse limitada y algunas características no estarían disponibles, lo que puede afectar su experiencia de usuario.
    </p>
  </div>

  <div id="dataUsage" class="policy-section-wrap">
    <h2 class="section-block-title">Uso y Finalidad de la Información Recopilada</h2>
    <p class="section-wrap-text">
      Toda la información recabada mediante las cookies se utiliza con el único propósito de mejorar la experiencia de navegación y prestar los servicios de la forma más eficiente y personalizada posible. Los datos obtenidos se tratan de manera confidencial y se someten a las medidas de seguridad pertinentes para evitar un uso no autorizado o indebido.
    </p>
    <p class="section-box-text">
      La información recopilada incluye, entre otros datos, la identificación del dispositivo, el tipo de navegador, preferencias de idioma, páginas visitadas y duración de la sesión. Estos datos se utilizan en análisis estadísticos y en la optimización de nuestro contenido, sin que se vinculen directamente a su identidad personal, salvo en los casos en que usted provea dicha información de manera voluntaria.
    </p>
  </div>

  <div id="dataRetention" class="policy-section-block">
    <h2 class="section-container-title">Retención y Seguridad de los Datos</h2>
    <p class="section-wrap-text">
      Los datos recopilados a través de cookies se almacenan por el tiempo estrictamente necesario para cumplir con las finalidades para las cuales fueron recabados. En Andes Game Studio C.A., aplicamos políticas de retención de datos acordes a la normativa local vigente en Venezuela, garantizando que los datos se eliminen de forma segura una vez finalizado el periodo de conservación permitido.
    </p>
    <p class="section-wrap-text">
      Adoptamos medidas de seguridad técnicas y organizativas apropiadas para proteger la información contra accesos no autorizados, alteraciones, divulgación o destrucción accidental o ilícita. Nuestro compromiso es mantener un entorno de alta seguridad y protección de datos, en línea con las recomendaciones internacionales y autonómicas.
    </p>
    <p class="section-box-text">
      En el caso de que usted solicite la eliminación, corrección o acceso a los datos personales derivados del uso de cookies, Andes Game Studio C.A. facilitará los medios para ejercer tales derechos conforme lo establece la legislación vigente.
    </p>
  </div>

  <div id="userRights" class="policy-section-container">
    <h2 class="section-wrap-title">Derechos de los Usuarios</h2>
    <p class="section-box-text">
      Los usuarios tienen derechos fundamentales en relación con el tratamiento de sus datos personales. Entre ellos, destacan:
    </p>
    <ul class="policy-list">
      <li class="list-item"><strong>Acceso:</strong> Usted puede solicitar información sobre los datos personales que almacenamos y procesamos a partir de las cookies.</li>
      <li class="list-item"><strong>Corrección:</strong> Si los datos son inexactos o desactualizados, tiene derecho a solicitar su corrección.</li>
      <li class="list-item"><strong>Eliminación:</strong> Usted puede solicitar la eliminación de los datos obtenidos mediante cookies, siempre y cuando no interfiera con obligaciones legales o contractuales.</li>
      <li class="list-item"><strong>Restricción del Tratamiento:</strong> En determinadas situaciones, puede solicitar que se limite el uso de sus datos personales.</li>
      <li class="list-item"><strong>Oponerse al Tratamiento:</strong> Usted tiene el derecho de oponerse al tratamiento de sus datos con fines de marketing o análisis estadístico.</li>
    </ul>
    <p class="section-box-text">
      Para ejercer estos derechos, le recomendamos que consulte las opciones de configuración disponibles en nuestro sitio web o que se ponga en contacto con el responsable del tratamiento a través de los canales habilitados dentro del portal. Tenga presente que la solicitud será atendida en conformidad con los procedimientos establecidos en la legislación venezolana vigente.
    </p>
  </div>

  <div id="cookiesThirdParty" class="policy-section-box">
    <h2 class="section-wrap-title">Cookies de Terceros y Publicidad</h2>
    <p class="section-container-text">
      Además de las cookies propias, en nuestro sitio web podríamos utilizar cookies de terceros para integrar funcionalidades adicionales, llevar a cabo análisis de comportamiento y optimizar las campañas publicitarias. Estos terceros son responsables de la gestión de sus propias cookies y de la información que recopilan.
    </p>
    <p class="section-box-text">
      Es fundamental que tenga en cuenta que la utilización de cookies de terceros también está sujeta a las políticas de privacidad de los proveedores de dichos servicios y que Andes Game Studio C.A. no tiene control directo sobre el procesamiento realizado por terceros. La finalidad principal de estas cookies es mejorar la publicidad, analítica y la oferta de contenido personalizado, asegurando siempre el consentimiento previo del usuario cuando sea requerido.
    </p>
  </div>

  <div id="modifications" class="policy-section-box">
    <h2 class="section-container-title">Modificaciones a la Política de Cookies</h2>
    <p class="section-box-text">
      Andes Game Studio C.A. se reserva el derecho de modificar o actualizar la presente política de cookies en cualquier momento, a medida que se produzcan cambios en la legislación local, en nuestros procesos internos o en la tecnología utilizada para mejorar la experiencia del usuario. Cada modificación entrará en vigor desde la fecha de publicación de la versión actualizada, la cual se indicará mediante el macro 2025-07-16.
    </p>
    <p class="section-container-text">
      Le recomendamos revisar periódicamente esta política para estar debidamente informado sobre cualquier cambio y, así, continuar disfrutando de una experiencia segura y transparente en nuestro sitio web.
    </p>
  </div>

  <div id="technicalDetails" class="policy-section-block">
    <h2 class="section-wrap-title">Detalles Técnicos y Consideraciones Finales</h2>
    <p class="section-container-text">
      La tecnología de cookies empleada en nuestro sitio incluye variables de sesión y almacenamiento persistente. Las cookies de sesión se eliminan automáticamente cuando finaliza la sesión del navegador, mientras que aquellas de carácter persistente permanecen en su dispositivo durante el periodo establecido, a menos que sean eliminadas de forma manual por el usuario. Estos métodos permiten que Andes Game Studio C.A. ofrezca una experiencia de navegación coherente y personalizada, recordando sus preferencias y facilitando el acceso a las funcionalidades esenciales.
    </p>
    <p class="section-wrap-text">
      Asimismo, nos esforzamos para garantizar que todas las implementaciones relacionadas con cookies sean compatibles con las recomendaciones y políticas actuales en materia de publicidad digital, especialmente las lineamientos establecidos por Google Ads. Esto implica mantener una clara separación entre las cookies utilizadas para proveer los servicios del sitio y aquellas diseñadas con fines publicitarios, asegurando en todo momento la transparencia y el respeto a la privacidad del usuario.
    </p>
    <p class="section-box-text">
      En el contexto de la publicidad digital, trabajamos con proveedores que cumplen rigurosamente con los requerimientos legales y de protección de información, lo que garantiza que cualquier actividad de rastreo o análisis responda a estándares internacionales de seguridad y privacidad.
    </p>
  </div>

  <div id="disclaimer" class="policy-section-container">
    <h2 class="section-box-title">Limitación de Responsabilidad y Aceptación de la Política</h2>
    <p class="section-wrap-text">
      Los contenidos de esta política de cookies han sido elaborados con base en la información disponible y en el marco normativo aplicable en Venezuela. Sin embargo, Andes Game Studio C.A. no asume responsabilidad por la interpretación o por el uso inadecuado de la información aquí contenida, ni por cualquier consecuencia derivada del empleo de cookies instaladas en el dispositivo del usuario.
    </p>
    <p class="section-box-text">
      Al continuar utilizando nuestro sitio web, usted reconoce haber leído, entendido y aceptado íntegramente todos los términos expuestos en esta política. En caso de discrepancias o dudas relacionadas con el tratamiento de sus datos mediante cookies, le sugerimos revisar la sección de preguntas frecuentes o contactar directamente mediante los mecanismos de retroalimentación que ponemos a su disposición en el portal.
    </p>
  </div>

  <div id="finalConsiderations" class="policy-section-block">
    <h2 class="section-block-title">Consideraciones Finales</h2>
    <p class="section-box-text">
      La protección de su privacidad es una prioridad en Andes Game Studio C.A., y es por ello que nuestra política de cookies se ha diseñado para mantener altos estándares de transparencia y seguridad, adecuándose a la normativa local vigente en Venezuela. A lo largo de este documento, hemos explicado en detalle el funcionamiento, la finalidad y las opciones disponibles en relación con el uso de cookies, permitiéndole tomar decisiones informadas sobre la configuración de su experiencia digital.
    </p>
    <p class="section-box-text">
      Recordamos que, en cualquier momento, usted puede gestionar sus preferencias de cookies directamente mediante el panel de configuración disponible en nuestro sitio web. Esta opción le permitirá, de manera proactiva, ajustar la forma en que se utilizan sus datos a fin de asegurar que su experiencia sea siempre personalizada y acorde a sus necesidades.
    </p>
    <p class="section-box-text">
      Finalmente, agradecemos la confianza depositada en Andes Game Studio C.A. y reiteramos nuestro compromiso con la protección de sus datos personales, ofreciéndole un entorno digital seguro y transparente en el que se respeten sus derechos de privacidad.
    </p>
  </div>

  <div id="conclusion" class="policy-section-container">
    <h2 class="section-block-title">Conclusión y Vigencia</h2>
    <p class="section-wrap-text">
      La presente política de cookies es efectiva a partir de 2025-07-16 y permanecerá en vigor hasta que se produzcan modificaciones sustanciales en las prácticas o en la legislación aplicable. Le instamos a revisar periódicamente este documento con el fin de estar siempre informado acerca de cómo se gestionan los datos generados por el uso de cookies.
    </p>
    <p class="section-block-text">
      Gracias por confiar en Andes Game Studio C.A.. Su privacidad es fundamental para nosotros y, en todo momento, trabajamos para optimizar y garantizar la seguridad y transparencia en el tratamiento de su información. Este documento se erige como un compromiso de respeto con la legislación venezolana y una muestra de la dedicación que tenemos hacia la protección de sus derechos digitales.
    </p>
  </div>
</div>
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