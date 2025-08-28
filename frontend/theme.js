// frontend/theme.js

document.addEventListener('DOMContentLoaded', function() {
    // 1. AOS Initialization
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
            // Custom animation for process lines
            // This will trigger a CSS class 'aos-animate-grow-line' on scroll
            // which we will define in CSS to animate the line width/height
            // Note: AOS doesn't directly animate CSS properties, but applies classes.
            // We'll use a CSS transition for the actual animation.
            // For this example, we'll rely on a generic fade-in for the line, 
            // or use IntersectionObserver for more control if needed.
            // For simplicity, AOS 'fade-in' will be used for lines as well, 
            // and CSS will handle any specific 'grow' effect if 'aos-animate-grow-line' was used.
        });
    }

    // 2. Typed.js for Hero Section
    const typedTextElement = document.getElementById('typed-text');
    if (typedTextElement && typeof Typed !== 'undefined') {
        new Typed('#typed-text', {
            strings: [
                "Tu próxima aventura Match-3 comienza aquí.",
                "Innovación en cada gema.",
                "Juegos móviles que enganchan."
            ],
            typeSpeed: 50,
            backSpeed: 25,
            backDelay: 1500,
            loop: true,
            showCursor: true,
            cursorChar: '|',
        });
    }

    // 3. Smooth Scroll for Navigation and CTA
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                // Adjust scroll position for fixed header
                const headerOffset = document.querySelector('header').offsetHeight || 0;
                const elementPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - headerOffset - 20; // Add some padding

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // Close navbar on mobile after click
                const navbarCollapse = document.getElementById('navbarNav');
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });
                    bsCollapse.hide();
                }
            }
        });
    });

    // 4. Cookie Consent Banner Logic
    const cookieBanner = document.getElementById('cookie-banner');
    const acceptCookiesBtn = document.getElementById('accept-cookies');
    const rejectCookiesBtn = document.getElementById('reject-cookies');
    const cookieConsentKey = 'andes_game_studio_cookie_consent';

    if (cookieBanner) {
        function showCookieBanner() {
            if (!localStorage.getItem(cookieConsentKey)) {
                cookieBanner.style.display = 'flex';
            } else {
                cookieBanner.style.display = 'none';
            }
        }

        function hideCookieBanner() {
            cookieBanner.style.display = 'none';
        }

        acceptCookiesBtn.addEventListener('click', function() {
            localStorage.setItem(cookieConsentKey, 'accepted');
            hideCookieBanner();
        });

        rejectCookiesBtn.addEventListener('click', function() {
            localStorage.setItem(cookieConsentKey, 'rejected'); // Only essential cookies activated
            hideCookieBanner();
        });

        showCookieBanner();
    }

    // 5. Leaflet.js for About Section Map
    const mapContainer = document.getElementById('map-container');
    if (mapContainer && typeof L !== 'undefined') {
        const map = L.map('map-container').setView([10.4880, -66.8792], 13); // Centered near Caracas, Venezuela

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);

        // Custom icon for markers
        const customIcon = L.icon({
            iconUrl: 'frontend/images/media/map-marker-icon.svg',
            iconSize: [38, 38], // size of the icon
            iconAnchor: [19, 38], // point from which the icon will be anchored
            popupAnchor: [0, -38] // point from which the popup should open relative to the iconAnchor
        });

        const milestones = [
            {
                coords: [10.4880, -66.8792], // Andes Game Studio C.A. HQ
                title: 'Nuestra Sede Principal',
                description: 'Andes Game Studio C.A. nace en Caracas, Venezuela, con la misión de transformar ideas en juegos Match-3 de éxito mundial. Aquí es donde la magia comienza.'
            },
            {
                coords: [10.4950, -66.8850], // Nearby landmark
                title: 'Primer Gran Lanzamiento (2022)',
                description: 'Lanzamiento de "Gemas Ancestrales", nuestro primer título que alcanzó más de 500.000 descargas en su primer mes. Un hito que marcó nuestro camino.'
            },
            {
                coords: [10.4700, -66.8700], // Another nearby landmark
                title: 'Expansión del Equipo (2023)',
                description: 'Crecimiento significativo de nuestro equipo de desarrollo y arte, incorporando talentos especializados en diseño de juegos y monetización.'
            },
            {
                coords: [10.4800, -66.8900], // Another nearby landmark
                title: 'Asociación Estratégica (2024)',
                description: 'Colaboración con un importante publisher global para llevar nuestros juegos a una audiencia aún mayor, fortaleciendo nuestra presencia internacional.'
            }
        ];

        milestones.forEach(milestone => {
            L.marker(milestone.coords, {icon: customIcon}).addTo(map)
                .bindPopup(`<b>${milestone.title}</b><br>${milestone.description}`);
        });

        // Adjust map view on window resize
        window.addEventListener('resize', function() {
            map.invalidateSize();
        });
    }

    // 6. Pricing Calculator (Order Form) Logic
    const gameOrderForm = document.getElementById('game-order-form');
    const budgetRangeInput = document.getElementById('budgetRange');
    const budgetDisplay = document.getElementById('budget-display');
    const selectedServiceInput = document.getElementById('selected-service-input');

    if (gameOrderForm && budgetRangeInput && budgetDisplay && selectedServiceInput) {
        function updateBudgetDisplay() {
            const value = parseInt(budgetRangeInput.value);
            let displayValue = '';
            if (value <= 10000) {
                displayValue = `$${value.toLocaleString()} - $${(value + 5000).toLocaleString()}`;
            } else if (value <= 50000) {
                displayValue = `$${value.toLocaleString()} - $${(value + 10000).toLocaleString()}`;
            } else {
                displayValue = `$${value.toLocaleString()} + (Proyecto Grande)`;
            }
            budgetDisplay.textContent = displayValue;
        }

        budgetRangeInput.addEventListener('input', updateBudgetDisplay);
        updateBudgetDisplay(); // Set initial display

        // Form validation (Bootstrap's built-in validation)
        gameOrderForm.addEventListener('submit', function (event) {
            if (!gameOrderForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            gameOrderForm.classList.add('was-validated');

            // Update hidden input with a more specific service name if needed, or keep generic
            // For this example, we keep it generic as the calculator is for customization.
            // selectedServiceInput.value = "Desarrollo de Juego Match-3 Personalizado"; 
        }, false);
    }

    // 7. FAQ Section Toggle
    const faqQuestions = document.querySelectorAll('.faq-questions .list-group-item');
    const faqAnswersContainer = document.getElementById('faq-answer-display');

    if (faqQuestions.length > 0 && faqAnswersContainer) {
        faqQuestions.forEach(question => {
            question.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all questions
                faqQuestions.forEach(q => q.classList.remove('active'));
                // Add active class to clicked question
                this.classList.add('active');

                // Get target answer ID
                const targetId = this.getAttribute('data-faq-target');
                const targetAnswer = document.getElementById(targetId);

                if (targetAnswer) {
                    // Hide all answers
                    Array.from(faqAnswersContainer.children).forEach(answer => {
                        if (answer.classList.contains('faq-answer')) {
                            answer.classList.remove('active');
                        }
                    });
                    // Show target answer
                    targetAnswer.classList.add('active');
                }
            });
        });
    }

    // 8. Intersection Observer for lazy loading videos (optional, but good practice)
    // This is a basic example, full implementation might be more complex.
    const serviceVideos = document.querySelectorAll('.service-card video');
    if (serviceVideos.length > 0 && 'IntersectionObserver' in window) {
        const videoObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const video = entry.target;
                    if (video.hasAttribute('data-src')) {
                        video.src = video.getAttribute('data-src');
                        video.removeAttribute('data-src');
                    }
                    video.play(); // Ensure playback once in view
                    observer.unobserve(video);
                }
            });
        }, { threshold: 0.5 }); // Trigger when 50% of video is visible

        serviceVideos.forEach(video => {
            // To use lazy loading, modify HTML: <video data-src="{{video-url}}" ... src=""> instead of src="{{video-url}}"
            // For this example, videos are directly linked in HTML, so this part is illustrative.
            // If videos were large, data-src would be used and src would be empty initially.
            videoObserver.observe(video);
        });
    }

    // 9. Process Diagram Line Animation (if using JS for animation)
    // For this example, AOS fade-in will handle initial visibility.
    // A more complex JS animation would involve setting CSS variables or directly animating width/height.
    // For instance, using an IntersectionObserver to add a class that triggers CSS transitions on lines.
    // Example (conceptual, not fully implemented for brevity due to AOS already handling fade-in):
    /*
    const processLines = document.querySelectorAll('.process-line');
    if (processLines.length > 0 && 'IntersectionObserver' in window) {
        const lineObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated-line'); // Add a class to trigger CSS animation
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.8 });

        processLines.forEach(line => {
            lineObserver.observe(line);
        });
    }
    */
});