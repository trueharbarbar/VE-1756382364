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
<div class="privacy-container" id="privacy-policy">
  <p class="intro-text">La siguiente política de privacidad ha sido elaborada para informar a los usuarios y clientes de Andes Game Studio C.A. acerca del tratamiento de sus datos personales en el marco de nuestras operaciones y servicios ofrecidos a través de nuestra página de servicio en nuestro sitio web. Este documento detalla con precisión los tipos de información que recopilamos, las finalidades para las cuales se utilizan dichos datos, las bases legales del tratamiento, así como las garantías y derechos que asisten a nuestros usuarios en relación con el acceso, la modificación y la eliminación de su información personal. Además, se explica el uso de archivos “cookie” y otros mecanismos de seguimiento, en conformidad con la normativa local y recomendaciones internacionales vigentes en materia de privacidad.</p>

  <h2 class="section-block-title">1. Alcance y Objetivos de la Política de Privacidad</h2>
  <p class="section-container-text">
    Esta política de privacidad tiene como objetivo principal garantizar que los datos personales de las personas que acceden a Andes Game Studio C.A. sean recopilados, almacenados y procesados de manera segura y transparente. Nos comprometemos a respetar y proteger la información personal conforme a la legislación aplicable en materia de protección de datos personales en la República Bolivariana de Venezuela y a los lineamientos internacionales de buenas prácticas en materia de privacidad. 
  </p>
  <p class="section-box-text">
    Al utilizar nuestros servicios, el usuario acepta las condiciones descritas en esta política, que incluye, entre otros aspectos, la forma en que se obtienen y se administran sus datos, cómo puede ejercer sus derechos de acceso, rectificación y eliminación, y las medidas de seguridad adoptadas para prevenir el acceso no autorizado o el uso indebido de la información.
  </p>

  <h2 class="section-box-title">2. Información Recopilada</h2>
  <p class="section-wrap-text">
    Para poder ofrecer de forma eficiente nuestros servicios y responder a las necesidades de nuestros usuarios, es necesario que recopilemos ciertos datos personales. La información que se recoge puede incluir, pero no se limita a:
  </p>
  <ul class="list-information">
    <li class="list-item">Datos de identificación personal, como nombre, apellidos, dirección de correo electrónico y número de teléfono.</li>
    <li class="list-item">Información demográfica, que puede incluir la ubicación geográfica, región o ciudad, siempre que resulte necesaria para la personalización de nuestros servicios.</li>
    <li class="list-item">Información relacionada con la utilización de nuestro sitio web, como dirección IP, tipo de navegador, sistema operativo, y páginas consultadas, la cual es necesaria para mejorar la experiencia de navegación y optimizar el contenido ofrecido.</li>
    <li class="list-item">Datos que se recojan a través de formularios y encuestas para el registro de la cuenta o la solicitud de servicios específicos.</li>
  </ul>
  <p class="section-wrap-text">
    Toda la información personal será tratada de manera confidencial y únicamente se utilizará para los fines establecidos en esta política. Es importante destacar que, en ningún momento, se venderán, cederán o transferirán los datos personales a terceros no autorizados.
  </p>

  <h2 class="section-container-title">3. Finalidades del Tratamiento de la Información</h2>
  <p class="section-container-text">
    Los datos personales recopilados se utilizan para lograr las siguientes finalidades:
  </p>
  <ol class="list-purpose">
    <li class="list-item">Prestación y mejora continua de los servicios ofrecidos por Andes Game Studio C.A..</li>
    <li class="list-item">Gestión y administración de la relación con los clientes, incluyendo el envío de actualizaciones, notificaciones y comunicaciones relacionadas con nuestros servicios.</li>
    <li class="list-item">Realización de estudios e investigaciones de mercado, análisis interno y evaluación de la experiencia del usuario para optimizar el sitio web y desarrollar nuevos servicios.</li>
    <li class="list-item">Personalización del contenido y de la publicidad mostrada, mediante el análisis de los hábitos de navegación y preferencias de los usuarios.</li>
    <li class="list-item">Cumplimiento de obligaciones legales y contractuales derivadas de la prestación de nuestros servicios.</li>
  </ol>
  <p class="section-block-text">
    Para cada uno de estos fines, el tratamiento de datos se realiza garantizando la confidencialidad y seguridad de la información, cumpliendo con los principios de proporcionalidad, finalidad, calidad y seguridad que rigen la legislación aplicable.
  </p>

  <h2 class="section-block-title">4. Uso de Archivos Cookie y Tecnologías Similares</h2>
  <p class="section-wrap-text">
    Andes Game Studio C.A. utiliza archivos “cookie” y tecnologías similares para facilitar la navegación en nuestro sitio web, mejorar la experiencia del usuario y personalizar el contenido de acuerdo a sus preferencias. Dichas tecnologías permiten recopilar información sobre el comportamiento y hábitos de navegación de los usuarios.
  </p>
  <p class="section-wrap-text">
    Los archivos “cookie” se emplean para:
  </p>
  <ul class="list-cookies">
    <li class="list-item">Reconocer y almacenar las preferencias del usuario.</li>
    <li class="list-item">Realizar un seguimiento del uso y analizar la interacción con el sitio web, lo cual permite optimizar el servicio.</li>
    <li class="list-item">Mostrar contenido y publicidad personalizada según los intereses y hábitos de navegación del usuario.</li>
  </ul>
  <p class="section-wrap-text">
    El usuario puede gestionar y, en su caso, rechazar el uso de cookies a través de las configuraciones de su navegador. Sin embargo, la desactivación de estas tecnologías podría afectar negativamente al acceso y funcionamiento de algunos servicios ofrecidos en nuestro sitio.
  </p>
  <p class="section-block-text">
    En Andes Game Studio C.A. estamos comprometidos con el respeto de la privacidad y la seguridad de la información, por lo que implementamos mecanismos que cumplen con las recomendaciones internacionales y normativas locales para el uso correcto y transparente de dichas tecnologías.
  </p>

  <h2 class="section-wrap-title">5. Seguridad de la Información</h2>
  <p class="section-wrap-text">
    La protección de los datos personales de los usuarios y clientes de Andes Game Studio C.A. es una prioridad. Para ello, implementamos diversas medidas de seguridad de carácter técnico y organizativo destinadas a prevenir el acceso no autorizado, la alteración, divulgación o destrucción de los datos.
  </p>
  <p class="section-box-text">
    Entre las medidas adoptadas se incluyen el uso de protocolos de encriptación, firewalls, políticas de acceso restringido y auditorías de seguridad periódicas. De igual manera, garantizamos que el tratamiento de la información se efectúe en espacios seguros y controlados, eliminando riesgos en la medida de lo posible.
  </p>
  <p class="section-box-text">
    Aunque se implementen medidas de seguridad de alto nivel, se recuerda a los usuarios que ningún sistema es completamente infalible, por lo que se recomienda mantener prácticas personales de seguridad, como la utilización de contraseñas robustas y la actualización periódica de las mismas.
  </p>

  <h2 class="section-block-title">6. Transferencia y Almacenamiento de Datos</h2>
  <p class="section-wrap-text">
    Los datos personales recopilados se almacenan en infraestructuras seguras y se mantienen únicamente por el tiempo que resulte necesario para cumplir con las finalidades para las cuales fueron recabados, salvo que una normativa legal exija su conservación durante un periodo mayor.
  </p>
  <p class="section-container-text">
    La transferencia de datos a terceros, ya sea dentro o fuera del territorio, se efectúa exclusivamente cuando sea estrictamente necesaria para cumplir con los fines contractuales o legales, y siempre con las debidas garantías de protección y confidencialidad. En ningún caso los datos personales serán objeto de cesión comercial o transferencia a entidades sin la previa autorización del usuario.
  </p>
  <p class="section-box-text">
    Asimismo, en situaciones en las que se realicen transferencias internacionales, se adoptan las medidas necesarias para asegurar que el destinatario de los datos ofrezca niveles adecuados de protección de la información, acordes con los estándares internacionales en materia de seguridad y privacidad.
  </p>

  <h2 class="section-block-title">7. Acceso, Modificación y Eliminación de Datos Personales</h2>
  <p class="section-wrap-text">
    Conscientes de la importancia de brindar a nuestros usuarios el control sobre su información, en Andes Game Studio C.A. se establece el derecho de acceso, rectificación y eliminación de los datos personales en cualquier momento. Esto significa que el usuario puede:
  </p>
  <ul class="list-rights">
    <li class="list-item">Solicitar una copia de los datos personales que tenemos registrados acerca de su persona, con el fin de conocer la información almacenada.</li>
    <li class="list-item">Requerir la corrección o actualización de su información, en caso de que alguna o algunas de los datos sean inexactos o incompletos.</li>
    <li class="list-item">Pedir la eliminación definitiva de sus datos personales de nuestros registros, siempre y cuando no existan obligaciones legales o contractuales que requieran su conservación.</li>
    <li class="list-item">Oponerse al procesamiento de sus datos para fines de marketing directo o para la realización de análisis estadísticos.</li>
  </ul>
  <p class="section-wrap-text">
    Para ejercer cualquiera de estos derechos, el usuario deberá comunicarse a través de los canales dispuestos en nuestro sitio, solicitando de forma expresa y proporcionando los datos necesarios que permitan verificar su identidad. Una vez recibida la solicitud, se evaluará y responderá en el plazo máximo establecido por la normativa local, garantizando la mayor transparencia y celeridad en el proceso.
  </p>
  <p class="section-wrap-text">
    Es importante destacar que ciertas excepciones pueden aplicarse en función de la obligación de conservación de información derivada de requerimientos legales o de seguridad. No obstante, siempre se actuará con plena transparencia respecto a los motivos de retención de los datos.
  </p>

  <h2 class="section-box-title">8. Plazos de Conservación de los Datos</h2>
  <p class="section-container-text">
    Los datos personales serán conservados por el tiempo necesario para cumplir con las finalidades descritas en esta política o hasta que el usuario solicite su eliminación, salvo en aquellos casos en que la legislación aplicable exija la retención de la información durante un periodo determinado. Una vez cumplido el periodo correspondiente, los datos serán eliminados de manera segura y definitiva de nuestros sistemas.
  </p>
  <p class="section-wrap-text">
    Andes Game Studio C.A. revisa periódicamente los plazos de conservación con el fin de asegurar que se mantengan en línea con las disposiciones legales vigentes y con los principios de minimización y seguridad de datos.
  </p>

  <h2 class="section-block-title">9. Modificaciones a la Política de Privacidad</h2>
  <p class="section-block-text">
    Con el objetivo de adaptarnos a nuevos requerimientos legales, tecnológicos o de seguridad, Andes Game Studio C.A. se reserva el derecho de modificar o actualizar esta política de privacidad en cualquier momento. Las modificaciones serán publicadas en nuestro sitio web y entrarán en vigor desde la fecha de su publicación, siendo esta la fecha indicada por el macro 2025-07-29.
  </p>
  <p class="section-container-text">
    Recomendamos a los usuarios revisar periódicamente esta política para estar informados de cualquier cambio que pueda afectar el tratamiento de sus datos personales. El uso continuado de nuestros servicios después de la publicación de las modificaciones implicará la aceptación de dichos cambios.
  </p>

  <h2 class="section-wrap-title">10. Derechos y Garantías Adicionales para los Usuarios</h2>
  <p class="section-block-text">
    Además de los derechos previamente mencionados, Andes Game Studio C.A. garantiza el ejercicio de otros derechos fundamentales relacionados con la privacidad y la protección de datos. Entre estos se encuentran:
  </p>
  <ul class="list-additional-rights">
    <li class="list-item">El derecho a la portabilidad de los datos personales, permitiendo que los usuarios soliciten una copia de la información en un formato estructurado, de uso común y lectura mecánica, para su uso en otros servicios o plataformas.</li>
    <li class="list-item">El derecho a objetar el tratamiento de sus datos para fines distintos a los inicialmente autorizados, especialmente en lo que se refiere al uso de información para actividades de marketing o análisis de comportamiento del usuario.</li>
    <li class="list-item">El derecho a recibir información clara y comprensible sobre las políticas y procedimientos de Andes Game Studio C.A. en materia de seguridad de la información y protección de datos personales.</li>
    <li class="list-item">El derecho a solicitar información adicional en caso de dudas o inquietudes sobre cómo se están utilizando sus datos, sin que ello afecte el acceso a los servicios contratados.</li>
  </ul>
  <p class="section-container-text">
    En cumplimiento con la legislación aplicable, estos derechos podrán ser ejercidos en forma gratuita y serán atendidos con la prontitud y diligencia requeridas, garantizando a los usuarios una experiencia transparente y respetuosa en relación con su información personal.
  </p>

  <h2 class="section-box-title">11. Compromiso de Confidencialidad y Responsabilidad</h2>
  <p class="section-wrap-text">
    En Andes Game Studio C.A. asumimos el compromiso ineludible de mantener la confidencialidad de la información que cada usuario confía a nuestros sistemas. Todo el personal, así como los proveedores de servicios y colaboradores, están sujetos a estrictos acuerdos de confidencialidad, con el fin de asegurar que los datos personales sean utilizados únicamente para las finalidades autorizadas y en el marco de la relación contractual o legal existente.
  </p>
  <p class="section-container-text">
    Asimismo, en caso de detectar cualquier vulnerabilidad o eventualidad que comprometa la seguridad de los datos, se activarán protocolos de respuesta inmediata para mitigar el impacto y se informará a las autoridades competentes, en concordancia con la legislación en materia de incidentes de seguridad.
  </p>
  <p class="section-block-text">
    La responsabilidad derivada del tratamiento de datos se asume con total transparencia, y se facilita a los usuarios el acceso a toda la información concerniente a la política de privacidad, así como las actualizaciones y modificaciones que pudieran implementarse.
  </p>

  <h2 class="section-block-title">12. Conclusión y Consideraciones Finales</h2>
  <p class="section-box-text">
    En resumen, la protección de su privacidad y datos personales es un pilar fundamental en toda la actividad de Andes Game Studio C.A.. La presente política de privacidad ha sido diseñada para ofrecer una explicación detallada y comprensiva de las prácticas de recopilación, uso, almacenamiento y seguridad de la información que usted nos confía, reafirmando nuestro compromiso con la transparencia, la integridad y el respeto a la privacidad del usuario.
  </p>
  <p class="section-wrap-text">
    Reiteramos que Andes Game Studio C.A. se encuentra en permanente actualización para ajustarse a los lineamientos legales y tecnológicos vigentes, así como a las recomendaciones internacionales en materia de privacidad y protección de datos personales. Su continua utilización de nuestros servicios implica la aceptación de esta política y el compromiso de ambas partes en mantener una relación basada en la confianza, el respeto y la protección de la información.
  </p>
  <p class="section-block-text">
    Si en algún momento usted desea ejercer sus derechos de acceso, corrección, eliminación u oponerse al procesamiento de sus datos, le aseguramos que su solicitud será atendida en el marco del procedimiento establecido y en el tiempo oportuno. De igual modo, invitamos a nuestros usuarios a dirigirse a los mecanismos de información disponibles en nuestro sitio para resolver cualquier duda o requerimiento adicional.
  </p>

  <p class="footer-text">
    Andes Game Studio C.A. agradece la confianza depositada en nuestros servicios y reafirma su compromiso permanente con la transparencia, el cumplimiento de la normativa local y la protección efectiva de sus datos personales, garantizando así una experiencia segura y de calidad.
  </p>
  <p class="footer-text">
    Última actualización: 2025-07-29
  </p>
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