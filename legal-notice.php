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
<div class="disclaimer-container" id="policy-main">
  <div class="intro-section-wrap" id="policy-intro">
    <h2 class="section-box-title">Exención de Responsabilidad y Política de Privacidad de Andes Game Studio C.A.</h2>
    <p class="intro-text">
      Bienvenido a Andes Game Studio C.A.. El presente documento constituye un acuerdo vinculante entre usted y nuestra empresa, en el que se establecen los términos de uso de este sitio web, el alcance y límites de nuestras responsabilidades, así como la manera en que recopilamos, utilizamos, almacenamos y protegemos sus datos personales. Al acceder y utilizar este sitio web, usted reconoce haber leído, comprendido y aceptado tanto esta exención de responsabilidad como la política de privacidad en su totalidad. La fecha de la última actualización de este documento es: 2025-07-20.
    </p>
    <p class="intro-text">
      En cumplimiento de la normativa vigente en la República Bolivariana de Venezuela, y en atención a los principios de protección de datos personales, nuestra política se ajusta a las directrices legales locales, en particular aquellas relacionadas con la confidencialidad y manejo de información personal. Este sitio utiliza cookies y tecnologías similares para mejorar la experiencia de usuario. Le recomendamos leer detenidamente la presente política antes de utilizar nuestros servicios, ya que la utilización del sitio constituye su conformidad con todos los términos aquí expuestos.
    </p>
  </div>

  <div class="disclaimer-section-wrap" id="general-disclaimer">
    <h3 class="section-container-title">1. Exención de Responsabilidad General</h3>
    <p class="section-container-paragraph">
      El contenido de este sitio web es proporcionado "tal cual", sin garantías de ningún tipo, ya sean expresas o implícitas, incluidas, entre otras, garantías de idoneidad, disponibilidad, o de exactitud en la información. Andes Game Studio C.A. no se hace responsable de errores, omisiones o desactualizaciones en el contenido que se muestra. El acceso y uso de la información del sitio web es bajo total responsabilidad del usuario.
    </p>
    <p class="section-box-paragraph">
      En ningún momento, Andes Game Studio C.A. será responsable por daños directos, indirectos, incidentales, consecuentes o especiales que puedan derivarse del uso o imposibilidad de uso del sitio web, incluyendo la pérdida de datos o beneficios, aun cuando se le haya advertido de la posibilidad de tales daños. Esta limitación de responsabilidad se extiende a todos los aspectos relativos a los servicios proporcionados.
    </p>
    <p class="section-box-paragraph">
      El usuario entiende y acuerda que la utilización del sitio web y de sus contenidos no implica la creación de una relación contractual de prestación de servicios, asesoría jurídica, o de cualquier índole, y que cualquier acción que se derive del uso del mismo se realiza bajo la exclusiva responsabilidad del usuario.
    </p>
  </div>

  <div class="privacy-section-container" id="privacy-policy">
    <h3 class="section-box-title">2. Política de Privacidad y Protección de Datos Personales</h3>
    <p class="section-wrap-paragraph">
      En Andes Game Studio C.A. nos comprometemos a proteger la privacidad de nuestros usuarios y a gestionar sus datos personales de conformidad con la legislación vigente en la República Bolivariana de Venezuela. Nuestra política de privacidad establece las bases sobre las cuales recopilamos, almacenamos, procesamos y utilizamos su información personal.
    </p>
    <h4 class="subsection-title">2.1. Datos Recopilados</h4>
    <p class="section-container-paragraph">
      Los datos recopilados pueden incluir, sin limitarse a:
    </p>
    <ul class="data-list">
      <li class="list-item">Información proporcionada directamente por el usuario, como nombre, dirección de correo electrónico, o cualquier otro dato ingresado voluntariamente a través de formularios de contacto o de registro.</li>
      <li class="list-item">Detalles técnicos relativos a la navegación, tales como la dirección IP, tipo de navegador, sistema operativo y datos relacionados a cookies.</li>
      <li class="list-item">Información derivada del análisis de uso del sitio, que nos permite mejorar nuestros productos y servicios y personalizar su experiencia.</li>
    </ul>
    <h4 class="subsection-title">2.2. Finalidad del Tratamiento de Datos</h4>
    <p class="section-wrap-paragraph">
      Los datos recopilados serán utilizados para:
    </p>
    <ul class="data-list">
      <li class="list-item">Gestionar y responder a consultas y solicitudes realizadas a través del sitio.</li>
      <li class="list-item">Optimizar y personalizar la experiencia de usuario, adaptando los contenidos y servicios ofrecidos.</li>
      <li class="list-item">Realizar análisis estadísticos y mejoras en la calidad de los servicios prestados.</li>
    </ul>
    <h4 class="subsection-title">2.3. Medidas de Seguridad</h4>
    <p class="section-block-paragraph">
      La seguridad y confidencialidad de sus datos personales son una prioridad para Andes Game Studio C.A.. Hemos implementado diversas técnicas de seguridad para prevenir accesos no autorizados, divulgación, alteración o destrucción de su información. Estas medidas incluyen, sin limitarse a:
    </p>
    <ul class="data-list">
      <li class="list-item">Utilización de protocolos de cifrado robustos para el intercambio de información.</li>
      <li class="list-item">Sistemas de autenticación y verificación para el acceso a áreas restringidas.</li>
      <li class="list-item">Controles de acceso internos y monitoreo constante de nuestras bases de datos.</li>
    </ul>
    <h4 class="subsection-title">2.4. Conservación y Eliminación de Datos</h4>
    <p class="section-box-paragraph">
      Los datos personales se conservarán durante el tiempo necesario para cumplir con las finalidades descritas en esta política y en la medida requerida por la normativa legal correspondiente. En cualquier momento, el usuario podrá solicitar la actualización o eliminación de sus datos, sujeto a las restricciones legales aplicables. Las solicitudes serán atendidas en un plazo razonable, de acuerdo a lo estipulado en la legislación vigente.
    </p>
    <h4 class="subsection-title">2.5. Derechos de los Usuarios</h4>
    <p class="section-box-paragraph">
      Usted tiene derecho a:
    </p>
    <ul class="data-list">
      <li class="list-item">Acceder a sus datos personales y obtener información detallada de su tratamiento.</li>
      <li class="list-item">Solicitar correcciones, rectificaciones o actualizaciones de la información.</li>
      <li class="list-item">Oponerse al tratamiento de sus datos en determinadas circunstancias.</li>
      <li class="list-item">Solicitar la eliminación de sus datos cuando ya no sean necesarios para el propósito para el que fueron recopilados.</li>
    </ul>
    <p class="section-wrap-paragraph">
      Estas solicitudes deberán ser presentadas a través de los medios dispuestos en los formularios de contacto del sitio, atendiendo las directrices internas de verificación de identidad para garantizar la seguridad del proceso. 
    </p>
  </div>

  <div class="cookies-section-container" id="cookies-policy">
    <h3 class="section-container-title">3. Uso de Cookies y Tecnologías Similares</h3>
    <p class="section-box-paragraph">
      Este sitio hace uso de cookies y otras tecnologías de seguimiento para recopilar información de manera automática y mejorar la experiencia del usuario. Las cookies son archivos pequeños que se almacenan en el dispositivo del usuario y permiten recordar sus preferencias y patrones de navegación.
    </p>
    <p class="section-container-paragraph">
      El uso de cookies en nuestro sitio se justifica por las siguientes razones:
    </p>
    <ul class="data-list">
      <li class="list-item">Facilitar la navegación y personalización de contenidos.</li>
      <li class="list-item">Recopilar información analítica para optimizar el rendimiento del sitio.</li>
      <li class="list-item">Mejorar la funcionalidad y seguridad de nuestros servicios.</li>
    </ul>
    <p class="section-box-paragraph">
      Usted puede administrar el uso de cookies a través de la configuración de su navegador. Sin embargo, la desactivación de cookies puede afectar la funcionalidad y experiencia de usuario en el uso integral del sitio.
    </p>
  </div>

  <div class="legal-compliance-section-wrap" id="legal-mentions">
    <h3 class="section-container-title">4. Cumplimiento de Normativas y Marco Legal</h3>
    <p class="section-wrap-paragraph">
      Andes Game Studio C.A. actúa en conformidad con la legislación venezolana vigente en materia de protección de datos personales y privacidad. Nos comprometemos a mantener la confidencialidad y la seguridad de toda la información proporcionada por nuestros usuarios, cumpliendo con los principios de licitud, lealtad, transparencia, seguridad y confidencialidad.
    </p>
    <p class="section-block-paragraph">
      Además, en el proceso de tratamiento de datos respetamos los derechos fundamentales establecidos en la Constitución, en especial el derecho a la intimidad y a la protección de la información personal. Nuestros procedimientos de tratamiento de datos se ajustan a los lineamientos legales y reglamentarios aplicables, los cuales pueden ser actualizados de forma periódica conforme surjan nuevas disposiciones o recomendaciones en la materia.
    </p>
    <p class="section-wrap-paragraph">
      Es importante destacar que, aunque algunas normas internacionales como el GDPR, CCPA, LGPD, PDPA o PIPL no son aplicables directamente en la jurisdicción venezolana, hemos adoptado prácticas de seguridad y protección de datos que en ocasiones superan dichos estándares internacionales, con el objetivo de ofrecer garantías adicionales a nuestros usuarios.
    </p>
  </div>

  <div class="user-obligations-section-box" id="user-commitments">
    <h3 class="section-wrap-title">5. Obligaciones y Responsabilidades del Usuario</h3>
    <p class="section-container-paragraph">
      Al hacer uso de los servicios proporcionados por Andes Game Studio C.A., el usuario se compromete a:
    </p>
    <ul class="data-list">
      <li class="list-item">Proporcionar información veraz y actualizada en los formularios y durante el registro.</li>
      <li class="list-item">Utilizar el sitio web y sus contenidos única y exclusivamente para los fines permitidos.</li>
      <li class="list-item">Observar todas las disposiciones legales, normativas y condiciones establecidas en este documento.</li>
      <li class="list-item">No emplear el sitio para actividades ilícitas o contrarias a la moral y al orden público.</li>
    </ul>
    <p class="section-wrap-paragraph">
      El incumplimiento de estas obligaciones podrá conllevar la suspensión temporal o permanente del acceso a nuestros servicios, sin perjuicio de las acciones legales correspondientes.
    </p>
  </div>

  <div class="modifications-section-block" id="policy-modifications">
    <h3 class="section-box-title">6. Modificaciones y Actualizaciones de la Política</h3>
    <p class="section-box-paragraph">
      Andes Game Studio C.A. se reserva el derecho de modificar, actualizar o ampliar el presente documento en cualquier momento, de manera unilateral y sin necesidad de previo aviso, en función de las necesidades de la empresa o de cambios en la normativa legal aplicable. Es responsabilidad del usuario revisar periódicamente esta sección para estar informado sobre posibles cambios.
    </p>
    <p class="section-box-paragraph">
      La versión vigente de esta política se publicará en este mismo sitio y, al continuar utilizando nuestros servicios, usted acepta las modificaciones introducidas. La fecha de la última actualización aparecerá en la parte superior de este documento, y se considerará que el usuario ha aceptado automáticamente los cambios desde el momento de su publicación.
    </p>
  </div>

  <div class="intellectual-property-section-block" id="intellectual-property">
    <h3 class="section-box-title">7. Propiedad Intelectual e Información de Terceros</h3>
    <p class="section-wrap-paragraph">
      El contenido de este sitio, incluyendo pero no limitándose a textos, gráficos, logotipos, imágenes y software, es propiedad exclusiva de Andes Game Studio C.A. o de terceros que han autorizado su uso. Queda prohibida cualquier reproducción, distribución o modificación no autorizada del contenido sin el consentimiento expreso y escrito de los titulares de los derechos.
    </p>
    <p class="section-wrap-paragraph">
      En caso de que se incluya información proveniente de fuentes externas, se indicará la procedencia de la misma y se respetarán todas las disposiciones en materia de derechos de autor y propiedad intelectual.
    </p>
  </div>

  <div class="limitation-section-box" id="limitation-use">
    <h3 class="section-box-title">8. Limitaciones del Uso del Servicio</h3>
    <p class="section-block-paragraph">
      Los servicios ofrecidos en Andes Game Studio C.A. se proporcionan para fines informativos y de asistencia, y no constituyen asesoría profesional, legal, médica o de cualquier otro tipo. En ningún caso, nuestra empresa podrá ser responsabilizada por decisiones tomadas con base en la información contenida en este sitio.
    </p>
    <p class="section-block-paragraph">
      El usuario se compromete expresamente a utilizar esta plataforma de manera responsable, asumiendo la totalidad de las consecuencias derivadas del uso inadecuado o incorrecto del sitio. Asimismo, se exime a Andes Game Studio C.A. de cualquier responsabilidad derivada del uso o interpretación errónea de la información publicada.
    </p>
  </div>

  <div class="final-remarks-section-box" id="final-remarks">
    <h3 class="section-block-title">9. Consideraciones Finales</h3>
    <p class="section-container-paragraph">
      Este documento representa el acuerdo completo entre el usuario y Andes Game Studio C.A. en lo referente a la exención de responsabilidad y la política de privacidad. Si alguna de las cláusulas contenidas en este documento se determina inválida o inexigible, ello no afectará la validez y exigibilidad del resto de las disposiciones.
    </p>
    <p class="section-block-paragraph">
      Recomendamos al usuario revisar este documento de forma regular, ya que la actualización permanente es parte esencial de nuestro compromiso con la transparencia y la protección de datos. Al acceder y utilizar este sitio web, usted reconoce y acepta que ha sido informado de todas las condiciones aquí establecidas, renunciando a cualquier reclamo en su contra derivado del uso del sitio.
    </p>
    <p class="section-block-paragraph">
      Para cualquier duda o inquietud respecto a la presente política, el usuario podrá contactar con Andes Game Studio C.A. siguiendo los medios que se indiquen en el propio sitio, siempre garantizando el cumplimiento de los procedimientos de verificación y seguridad requeridos por la legislación vigente en materia de protección de datos personales.
    </p>
    <p class="section-container-paragraph">
      Gracias por confiar en Andes Game Studio C.A.. Su privacidad y seguridad son fundamentales para nosotros, y trabajamos constantemente para brindarle un entorno digital seguro y confiable.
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