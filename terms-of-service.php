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
<div id="container" class="container-terms">
  <div id="introduction" class="section-wrap-introduction">
    <p>Bienvenido a Andes Game Studio C.A.. Al acceder y utilizar este sitio web, usted acepta sin reservas los términos y condiciones establecidos en el presente Acuerdo de Usuario y Política de Privacidad. Este documento, cuya fecha de última actualización es 2025-07-09, regula el uso de nuestros servicios, la recopilación, tratamiento y protección de sus datos personales conforme a la legislación vigente en Venezuela (VE) y las disposiciones específicas relativas a la privacidad de la información. Lea detenidamente cada sección de este acuerdo antes de utilizar nuestros servicios.</p>
    <p>Este documento se presenta en el idioma español y está estructurado en diversas secciones para facilitar su comprensión. Al utilizar nuestros servicios, usted otorga su consentimiento expreso para que Andes Game Studio C.A. recopile, procese y almacene sus datos personales de acuerdo con los términos aquí expuestos y con los fines que se detallan a continuación.</p>
  </div>

  <div id="general-conditions" class="section-wrap-general">
    <h2 class="heading-general">1. Condiciones Generales de Uso</h2>
    <p>El acceso y la utilización de los servicios ofrecidos por Andes Game Studio C.A. están sujetos a la aceptación incondicional de las cláusulas descritas a continuación. Este acuerdo se celebra entre el usuario y Andes Game Studio C.A., estableciendo derechos y obligaciones para ambas partes.</p>
    <p>Al permanecer en este sitio web o hacer uso de cualquiera de nuestros servicios, usted reconoce haber leído y comprendido todas las disposiciones del presente acuerdo, comprometiéndose a cumplirlas. En el caso de no estar de acuerdo con alguno de los términos aquí establecidos, se le solicita abstenerse de utilizar nuestros servicios.</p>
    <p>Asimismo, Andes Game Studio C.A. se reserva el derecho de modificar, actualizar o mejorar en forma unilateral cualquiera de los términos y condiciones aquí expuestos, comprometiéndose a hacer de conocimiento de los usuarios cualquier cambio mediante avisos visibles en nuestro sitio.</p>
  </div>

  <div id="data-collection" class="section-container-data">
    <h2 class="heading-data">2. Recopilación y Uso de Datos Personales</h2>
    <p>Andes Game Studio C.A. se compromete a tratar la información personal de sus usuarios con la máxima responsabilidad, de conformidad con la legislación venezolana y las buenas prácticas internacionales en materia de privacidad y protección de datos.</p>
    <p>Recopilamos datos personales tales como nombres, direcciones, información de contacto y datos de navegación que usted voluntariamente nos proporciona al suscribirse a nuestros servicios, registrarse en nuestro sitio web o interactuar con nuestros formularios de contacto. Esta información será utilizada para:</p>
    <ul>
      <li>Proveer y mejorar los servicios que ofrecemos.</li>
      <li>Enviar comunicaciones relativas a cambios y actualizaciones en nuestros servicios.</li>
      <li>Gestionar solicitudes, consultas y comentarios recibidos a través del sitio web.</li>
      <li>Realizar análisis estadísticos y de comportamiento para optimizar la experiencia del usuario.</li>
    </ul>
    <p>El tratamiento de datos se realizará de manera lícita, leal y transparente,limitándose únicamente a los fines para los cuales fueron recogidos, y en ningún caso se utilizarán para propósitos incompatibles con los previstos. Los datos serán almacenados por el tiempo estrictamente necesario para cumplir con los fines para los que fueron recabados y para atender las obligaciones legales, salvo que usted exprese su solicitud para la eliminación de sus datos, en conformidad con el procedimiento establecido en este documento.</p>
  </div>

  <div id="data-security" class="section-box-security">
    <h2 class="heading-security">3. Seguridad de la Información y Derechos del Usuario</h2>
    <p>La protección de sus datos personales es fundamental para Andes Game Studio C.A.. Implementamos medidas técnicas y organizativas acorde al nivel de riesgo que supone el tratamiento de su información, con el objetivo de evitar accesos no autorizados, divulgación, alteración o destrucción indebida de sus datos.</p>
    <p>Entre las medidas de seguridad se incluyen, pero no se limitan a, el uso de sistemas cifrados, protocolos de autenticación segura y políticas internas de control de acceso. Aunque se aplican políticas de protección y resguardo de datos, ningún sistema informático es completamente seguro; por ello, Andes Game Studio C.A. no será responsable en casos de fuerza mayor o de vulnerabilidades imprevistas si se demuestra que se han adoptado todas las medidas de seguridad razonables.</p>
    <p>Usted tiene el derecho a solicitar acceso, rectificación, cancelación o eliminación (derechos ARCO) de sus datos personales en cualquier momento. Para ejercer dichos derechos, deberá seguir el procedimiento que se describe en la sección “Derechos de los Usuarios”.</p>
  </div>

  <div id="cookie-policy" class="section-container-cookies">
    <h2 class="heading-cookies">4. Política de Cookies y Tecnologías Similares</h2>
    <p>En Andes Game Studio C.A. utilizamos cookies y otras tecnologías de rastreo para mejorar la experiencia de navegación, analizar el tráfico web, personalizar contenidos y ofrecer publicidad basada en sus intereses. Una cookie es un pequeño archivo de texto que se descarga en el dispositivo del usuario al visitar nuestro sitio web.</p>
    <p>El uso de estas tecnologías es fundamental para el correcto funcionamiento de nuestro sitio; sin embargo, usted puede configurar su navegador para rechazar todas o algunas cookies o para alertarle cuando se envíen cookies. Tenga en cuenta que, de deshabilitar las cookies, algunas funcionalidades del sitio podrían verse afectadas.</p>
    <p>Para obtener más información sobre nuestra política de cookies, puede consultar la información adicional disponible, la cual se encuentra referenciada en nuestras directrices internas. En caso de existir algún enlace a política de cookies, el mismo estará configurado con el siguiente atributo: href="cookie-statement.php".</p>
  </div>

  <div id="user-obligations" class="section-box-obligations">
    <h2 class="heading-obligations">5. Obligaciones y Responsabilidades del Usuario</h2>
    <p>Al utilizar los servicios de Andes Game Studio C.A., usted se compromete a:</p>
    <ul>
      <li>Proporcionar información veraz, exacta y actualizada durante su registro y uso de los servicios.</li>
      <li>No emplear el sitio web con fines ilícitos, contrarios a la buena fe, la moral o el orden público.</li>
      <li>No intentar eludir o manipular los mecanismos de seguridad implementados en el sitio.</li>
      <li>No reproducir, distribuir o causar la reproducción de los contenidos del sitio sin la autorización expresa de Andes Game Studio C.A..</li>
    </ul>
    <p>Usted asume la responsabilidad total por el uso que haga de los servicios, y Andes Game Studio C.A. no será responsable de ningún daño o perjuicio derivado de un uso incorrecto o indebido de la web. Además, es su deber notificar de manera inmediata cualquier actividad sospechosa o incidente relacionado con la seguridad de su cuenta.</p>
  </div>

  <div id="user-rights" class="section-block-rights">
    <h2 class="heading-rights">6. Derechos de los Usuarios y Procedimiento para Solicitudes</h2>
    <p>Conforme a la legislación venezolana vigente, usted tiene derecho a conocer, actualizar, rectificar y, en su caso, eliminar sus datos personales almacenados en Andes Game Studio C.A.. Para ello, deberá enviar una solicitud formal a través del formulario de contacto disponible en el sitio web, especificando claramente la acción solicitada.</p>
    <p>Una vez recibida su solicitud, Andes Game Studio C.A. tomará las medidas oportunas para verificar su identidad y proceder a la actualización o eliminación de la información, en un plazo razonable que no exceda los tiempos establecidos por las normas legales aplicables. Nos comprometemos a comunicarse con usted para confirmar la ejecución de la acción o para solicitar información adicional en caso de ser necesario.</p>
    <p>Es importante señalar que la eliminación de datos podría afectar su acceso a determinados servicios; por ello, se recomienda valorar adecuadamente la solicitud antes de proceder a su ejecución.</p>
  </div>

  <div id="limitation-liability" class="section-container-liability">
    <h2 class="heading-liability">7. Limitación de Responsabilidad</h2>
    <p>Andes Game Studio C.A. actúa en calidad de proveedor de servicios y, en consecuencia, no garantiza la ausencia total o ininterrumpida de errores o fallos en el funcionamiento de su sitio web. Se esforzamos por mantener nuestro sistema seguro, fiable y actualizado, pero no podemos asumir responsabilidad alguna por interrupciones, pérdidas de datos o daños ocasionados por el uso indebido de los servicios.</p>
    <p>En ningún caso Andes Game Studio C.A. será responsable de los perjuicios directos, indirectos, incidentales o consecuentes que se pudieran derivar del uso o incapacidad de uso del sitio web y de los servicios prestados, salvo en aquellos casos en que la ley exija expresamente lo contrario.</p>
  </div>

  <div id="modifications" class="section-box-modifications">
    <h2 class="heading-modifications">8. Modificaciones del Acuerdo y Vigencia</h2>
    <p>Este Acuerdo de Usuario y Política de Privacidad podrá ser modificado en cualquier momento por Andes Game Studio C.A.. Las modificaciones serán publicadas en este mismo sitio web y entrarán en vigor desde el momento de su publicación. Es responsabilidad del usuario revisar periódicamente este documento para estar al tanto de cualquier cambio.</p>
    <p>El uso continuado del sitio web después de la publicación de cambios implicará la aceptación de los nuevos términos. Si el usuario no está de acuerdo con las modificaciones, deberá cesar de utilizar los servicios de inmediato.</p>
    <p>La versión vigente del acuerdo se considera que ha sido aceptada el día en que fue consultada por el usuario, y cualquier discrepancia o inconformidad deberá ser comunicada a través de los mecanismos oficiales dispuestos por Andes Game Studio C.A..</p>
  </div>

  <div id="governing-law" class="section-wrap-governing">
    <h2 class="heading-governing">9. Ley Aplicable y Jurisdicción</h2>
    <p>El presente Acuerdo se regirá e interpretará de conformidad con las leyes de la República Bolivariana de Venezuela. Para la resolución de cualquier conflicto o controversia que se derivase del uso de este sitio web o de la interpretación del presente acuerdo, las partes se someten a la jurisdicción de los tribunales competentes en la ciudad correspondiente, renunciando a cualquier otro fuero que pudiera corresponderles.</p>
    <p>En el caso de que alguna disposición de este Acuerdo sea considerada nula o inaplicable, ello no afectará la validez o aplicabilidad del resto de las disposiciones, el cual continuará en vigor en tanto las partes mantengan su relación contractual de forma plena.</p>
  </div>

  <div id="disclaimer" class="section-box-disclaimer">
    <h2 class="heading-disclaimer">10. Disposiciones Finales</h2>
    <p>Este Acuerdo constituye el acuerdo completo entre Andes Game Studio C.A. y el usuario en relación con el uso del sitio web y de los servicios prestados, sustituyendo cualquier comunicación o acuerdo previo, ya sea verbal o escrito. Cualquier modificación o enmienda a este documento deberá realizarse por escrito y contar con la aprobación expresa de ambas partes.</p>
    <p>El contenido de este acuerdo puede incluir enlaces o referencias a recursos externos, sin que ello implique responsabilidad alguna por parte de Andes Game Studio C.A. respecto a la veracidad, exactitud o disponibilidad de dichos recursos. Se recomienda a los usuarios revisar las políticas de privacidad y los términos de uso de terceros a los que se acceda a través de nuestro sitio.</p>
    <p>Los titulares e intérpretes del presente documento declaran estar al tanto y en conformidad con los lineamientos y recomendaciones en materia de publicidad digital, incluyendo las directrices establecidas por Google Ads, garantizando así que toda la información aquí dispuesta cumple con los estándares profesionales requeridos.</p>
    <p>Para cualquier consulta, sugerencia o reclamación relacionada con el presente Acuerdo de Usuario y Política de Privacidad, se insta a los usuarios a utilizar los canales oficiales dispuestos en el sitio web, los cuales aseguran la debida atención y respuesta acorde a las normativas vigentes.</p>
  </div>

  <div id="conclusion" class="section-container-conclusion">
    <p>Al utilizar nuestros servicios, usted reconoce haber leído, comprendido y aceptado todas las condiciones aquí descritas. De esta manera, Andes Game Studio C.A. se compromete a manejar su información personal con la debida diligencia y respeto, asegurando su confidencialidad y el uso adecuado conforme a la ley. Si tiene alguna duda respecto a este acuerdo, le invitamos a consultarlo de nuevo detenidamente.</p>
    <p>Agradecemos su preferencia y confianza en Andes Game Studio C.A.. Su seguridad, privacidad y satisfacción son nuestra prioridad.</p>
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