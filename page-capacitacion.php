<?php
/*
Template Name: Capacitacion Visitadores Medicos B&S Training
Description: Plantilla comercial personalizada para la formación de visitadores médicos y consultoría de ventas farmacéuticas.
*/

get_header(); ?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B&S Training | Capacitación de Visitadores Médicos y Vendedores Farmacéuticos</title>
    
    <!-- Google Fonts & FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos de la Plantilla -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/wp-pharma-style.css">
    <?php wp_head(); ?>
</head>
<body class="pharma-body-wrapper">

    <!-- 1. BARRA SUPERIOR (TOPBAR) -->
    <div class="pharma-topbar">
        <div class="pharma-container pharma-topbar-flex">
            <div class="pharma-topbar-info">
                <span><i class="fas fa-envelope" style="color: var(--pharma-accent);"></i> gerencia@bystraining.com</span>
                <span><i class="fas fa-map-marker-alt" style="color: var(--pharma-accent);"></i> Surquillo, Lima - Perú</span>
                <span><i class="fas fa-award" style="color: var(--pharma-accent);"></i> +20 Años de Experiencia en Mercado Peruano</span>
            </div>
            <div class="pharma-social-links">
                <a href="https://facebook.com" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://linkedin.com" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <!-- 2. CABECERA Y NAVEGACIÓN PRINCIPAL -->
    <header class="pharma-header">
        <div class="pharma-container pharma-nav-container">
            <a href="#inicio" class="pharma-brand-logo">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/logo.png" alt="Business & Sales Training - Consultoría en Marketing y Gestión Comercial">
            </a>

            <nav>
                <ul class="pharma-menu">
                    <li><a href="#inicio" class="active">Inicio</a></li>
                    <li><a href="#quienes-somos">Quiénes Somos</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#noticias">Noticias</a></li>
                    <li><a href="#contacto">Contáctenos</a></li>
                </ul>
            </nav>

            <a href="#contacto" class="pharma-btn-primary">
                <i class="fas fa-paper-plane"></i> Solución Comercial
            </a>
        </div>
    </header>

    <!-- 3. BANNER ROTATIVO (HERO SLIDER) -->
    <section id="inicio" class="pharma-hero-slider">
        <!-- Slide 1 -->
        <div class="pharma-slide active" style="background-image: url('https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1920&q=80');">
            <div class="pharma-slide-overlay"></div>
            <div class="pharma-container">
                <div class="pharma-slide-content">
                    <span class="pharma-badge"><i class="fas fa-stethoscope"></i> Especialistas Farmacéuticos</span>
                    <h1 class="pharma-heading-xl">EXPERTOS EN GESTIÓN COMERCIAL Y DE MARKETING</h1>
                    <p>“El mercado le pertenece a la empresa mejor gestionada”. Diseñamos soluciones sostenibles alineadas a la estrategia comercial de mercados dinámicos.</p>
                    <div style="display: flex; gap: 16px;">
                        <a href="#servicios" class="pharma-btn-primary">Ver Programas de Capacitación</a>
                        <a href="#contacto" class="pharma-btn-primary" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3);">Contacto Directo</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="pharma-slide" style="background-image: url('https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1920&q=80');">
            <div class="pharma-slide-overlay"></div>
            <div class="pharma-container">
                <div class="pharma-slide-content">
                    <span class="pharma-badge"><i class="fas fa-user-graduate"></i> Visitadores Médicos & Vendedores</span>
                    <h1 class="pharma-heading-xl">CAPACITACIÓN Y ENTRENAMIENTO EN VENTAS DE ALTO NIVEL</h1>
                    <p>“La capacitación en ventas es un proceso que brinda herramientas nuevas a los vendedores que les ayudarán a vender más y mejor”.</p>
                    <div style="display: flex; gap: 16px;">
                        <a href="#quienes-somos" class="pharma-btn-primary">Conoce nuestra Metodología</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="pharma-slide" style="background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1920&q=80');">
            <div class="pharma-slide-overlay"></div>
            <div class="pharma-container">
                <div class="pharma-slide-content">
                    <span class="pharma-badge"><i class="fas fa-chart-line"></i> Consultoría In House</span>
                    <h1 class="pharma-heading-xl">SOLUCIONES INTEGRALES BASADAS EN INDICADORES (KPIs)</h1>
                    <p>Contamos con el respaldo de más de 20 años diseñando soluciones comerciales para empresas nacionales y multinacionales en el mercado peruano.</p>
                    <div style="display: flex; gap: 16px;">
                        <a href="#contacto" class="pharma-btn-primary">Solicitar Diagnóstico Comercial</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Indicadores de Slider -->
        <div class="pharma-hero-controls">
            <div class="pharma-slider-dot active"></div>
            <div class="pharma-slider-dot"></div>
            <div class="pharma-slider-dot"></div>
        </div>
    </section>

    <!-- 4. SECCIÓN QUIÉNES SOMOS -->
    <section id="quienes-somos" class="pharma-section pharma-bg-white">
        <div class="pharma-container">
            <div class="pharma-grid-2">
                <div class="pharma-about-img-box">
                    <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=800&q=80" alt="Capacitación Farmacéutica B&S Training">
                    <div class="pharma-experience-badge">
                        <div class="pharma-exp-number">+20</div>
                        <div style="font-weight: 700; font-size: 0.9rem; margin-top: 4px;">Años de Experiencia</div>
                        <div style="font-size: 0.8rem; opacity: 0.8;">Mercado Peruano</div>
                    </div>
                </div>

                <div>
                    <span class="pharma-badge"><i class="fas fa-building"></i> Nuestra Empresa</span>
                    <h2 class="pharma-heading-lg" style="margin: 16px 0 24px 0;">BUSINESS & SALES TRAINING E.I.R.L.</h2>
                    <p style="margin-bottom: 16px;"><strong>B&S Training</strong> es una empresa especializada en servicios de Consultoría en Marketing y Gestión Comercial. Nuestra naturaleza se orienta a facilitar a nuestros clientes una efectiva toma de decisiones y proporcionar apoyo de gestión en escenarios nuevos, complejos e inciertos.</p>
                    <p style="margin-bottom: 24px; color: var(--pharma-text-muted);">Integramos a un grupo de profesionales altamente calificados, con más de 27 años de experiencia comercial combinada, alta especialización en desarrollo de recursos técnicos y empleo de tecnología asociada a la capacitación y gestión de fuerzas de ventas.</p>

                    <!-- Tarjetas pequeñas de principios -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 32px;">
                        <div style="background: var(--pharma-light); padding: 16px; border-radius: 12px; border-left: 4px solid var(--pharma-accent);">
                            <h4 style="margin: 0 0 6px 0; font-size: 1rem; color: var(--pharma-primary);"><i class="fas fa-bullseye"></i> Propósito claro</h4>
                            <p style="margin: 0; font-size: 0.85rem; color: var(--pharma-text-muted);">Acompañar la gestión comercial con servicios precisos, efectivos y rentables.</p>
                        </div>
                        <div style="background: var(--pharma-light); padding: 16px; border-radius: 12px; border-left: 4px solid var(--pharma-accent);">
                            <h4 style="margin: 0 0 6px 0; font-size: 1rem; color: var(--pharma-primary);"><i class="fas fa-lightbulb"></i> Innovación</h4>
                            <p style="margin: 0; font-size: 0.85rem; color: var(--pharma-text-muted);">Aportando ideas frescas para desafíos de mercado emergentes.</p>
                        </div>
                    </div>

                    <!-- Dirección y Liderazgo -->
                    <div style="display: flex; align-items: center; gap: 16px; padding-top: 16px; border-top: 1px solid #E2E8F0;">
                        <div style="width: 54px; height: 54px; background: var(--pharma-primary); color: var(--pharma-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; font-weight: 800;">
                            LZ
                        </div>
                        <div>
                            <div style="font-weight: 800; color: var(--pharma-primary); font-size: 1.05rem;">MBA Luis Enrique Zevallos Hidalgo</div>
                            <div style="font-size: 0.85rem; color: var(--pharma-accent); font-weight: 600;">Fundador & Gerente General</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECCIÓN SERVICIOS Y PROGRAMAS -->
    <section id="servicios" class="pharma-section">
        <div class="pharma-container">
            <div style="text-align: center; max-width: 700px; margin: 0 auto;">
                <span class="pharma-badge"><i class="fas fa-cogs"></i> Soluciones a Medida</span>
                <h2 class="pharma-heading-lg" style="margin-top: 16px;">SERVICIOS DE CONSULTORÍA Y FORMACIÓN</h2>
                <p style="color: var(--pharma-text-muted);">No trabajamos con prefabricados. Diseñamos soluciones sostenibles alineadas a la Estrategia Comercial de mercados dinámicos.</p>
            </div>

            <div class="pharma-services-grid">
                <!-- Servicio 1 -->
                <div class="pharma-service-card">
                    <div class="pharma-service-icon"><i class="fas fa-chart-line"></i></div>
                    <h3 class="pharma-heading-md">Análisis y Diagnóstico Comercial</h3>
                    <p style="color: var(--pharma-text-muted); font-size: 0.92rem; margin-top: 12px;">Evaluación integral del mercado, fuerzas de ventas y áreas administrativas. Medición de potencialidades por competencias.</p>
                    <a href="#" class="pharma-service-btn" data-service="diagnostico">Ver detalles y temario <i class="fas fa-arrow-right"></i></a>
                </div>

                <!-- Servicio 2 -->
                <div class="pharma-service-card">
                    <div class="pharma-service-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3 class="pharma-heading-md">Desarrollo de Servicios IN HOUSE</h3>
                    <p style="color: var(--pharma-text-muted); font-size: 0.92rem; margin-top: 12px;">Programas ejecutados con recursos proyectados sobre escenarios futuros de mercado y requerimientos del cliente.</p>
                    <a href="#" class="pharma-service-btn" data-service="inhouse">Ver detalles y temario <i class="fas fa-arrow-right"></i></a>
                </div>

                <!-- Servicio 3 -->
                <div class="pharma-service-card">
                    <div class="pharma-service-icon"><i class="fas fa-tachometer-alt"></i></div>
                    <h3 class="pharma-heading-md">Gestión Comercial basada en KPIs</h3>
                    <p style="color: var(--pharma-text-muted); font-size: 0.92rem; margin-top: 12px;">Implementación y gestión sostenida de fuerzas de ventas basada en indicadores específicos de rendimiento comercial y servicio post venta.</p>
                    <a href="#" class="pharma-service-btn" data-service="kpis">Ver detalles y temario <i class="fas fa-arrow-right"></i></a>
                </div>

                <!-- Servicio 4 -->
                <div class="pharma-service-card">
                    <div class="pharma-service-icon"><i class="fas fa-user-md"></i></div>
                    <h3 class="pharma-heading-md">Capacitación de Visitadores Médicos</h3>
                    <p style="color: var(--pharma-text-muted); font-size: 0.92rem; margin-top: 12px;">Entrenamiento en técnicas modernas de entrevista médica, farmacología aplicada, negociación y herramientas digitales para visitadores.</p>
                    <a href="#" class="pharma-service-btn" data-service="capacitacion">Ver detalles y temario <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. SECCIÓN NOTICIAS AUTOMÁTICAS (WP REST API) -->
    <section id="noticias" class="pharma-section pharma-bg-white">
        <div class="pharma-container">
            <div class="pharma-news-header">
                <div>
                    <span class="pharma-badge"><i class="fas fa-newspaper"></i> Actualización Continua</span>
                    <h2 class="pharma-heading-lg" style="margin-top: 12px;">NOTICIAS Y TENDENCIAS FARMACÉUTICAS</h2>
                </div>
                <div class="pharma-news-categories">
                    <button class="pharma-cat-btn active" data-cat="todos">Todas</button>
                    <button class="pharma-cat-btn" data-cat="Tendencias">Tendencias</button>
                    <button class="pharma-cat-btn" data-cat="Gestión">Gestión</button>
                    <button class="pharma-cat-btn" data-cat="Capacitación">Capacitación</button>
                </div>
            </div>

            <!-- Contenedor donde la REST API de WordPress inyecta las entradas de noticias dinámicamente -->
            <div id="pharma-news-grid-container" class="pharma-news-grid">
                <!-- Se llena mediante script JS -->
            </div>
        </div>
    </section>

    <!-- 7. SECCIÓN CONTÁCTENOS Y REDES SOCIALES -->
    <section id="contacto" class="pharma-section">
        <div class="pharma-container">
            <div class="pharma-contact-wrapper">
                <div class="pharma-grid-2">
                    <div>
                        <span class="pharma-badge" style="background: rgba(255,255,255,0.15); color: #FFFFFF; border-color: rgba(255,255,255,0.3);"><i class="fas fa-envelope-open-text"></i> Hablemos</span>
                        <h2 class="pharma-heading-lg" style="color: #FFFFFF; margin: 16px 0;">SOLICITE UNA CONSULTORÍA O ASESORÍA COMERCIAL</h2>
                        <p style="color: #CBD5E1; margin-bottom: 32px;">Póngase en contacto con nuestro equipo directivo para diseñar una solución personalizada a las necesidades de su empresa o fuerza de ventas.</p>

                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            <div style="display: flex; align-items: center; gap: 16px;">
                                <div style="width: 48px; height: 48px; background: rgba(0,173,181,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--pharma-accent); font-size: 1.2rem;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; color: #94A3B8;">Correo Electrónico Directo</div>
                                    <div style="font-weight: 700; font-size: 1.1rem; color: #FFFFFF;">gerencia@bystraining.com</div>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 16px;">
                                <div style="width: 48px; height: 48px; background: rgba(0,173,181,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--pharma-accent); font-size: 1.2rem;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; color: #94A3B8;">Oficina Comercial</div>
                                    <div style="font-weight: 700; font-size: 1rem; color: #FFFFFF;">Calle Juan Bielovusic N° 176 - Urb. Jorge Chávez, Surquillo, Lima - Perú</div>
                                </div>
                            </div>
                        </div>

                        <!-- Redes Sociales en Contacto -->
                        <div style="margin-top: 36px;">
                            <div style="font-size: 0.9rem; color: #94A3B8; margin-bottom: 12px;">Síguenos en Redes Sociales:</div>
                            <div class="pharma-social-links">
                                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario de Contacto -->
                    <div>
                        <form id="pharma-contact-form-el" class="pharma-contact-form">
                            <input type="text" placeholder="Nombre completo o Empresa" required>
                            <input type="email" placeholder="Correo electrónico de contacto" required>
                            <input type="tel" placeholder="Teléfono / WhatsApp de contacto" required>
                            <select style="color: #334155;">
                                <option value="" disabled selected>Seleccione el servicio de interés</option>
                                <option value="diagnostico">Análisis y Diagnóstico Comercial</option>
                                <option value="inhouse">Capacitación In House para Fuerza de Ventas</option>
                                <option value="visitadores">Formación de Visitadores Médicos</option>
                                <option value="kpis">Gestión Comercial basada en KPIs</option>
                            </select>
                            <textarea rows="4" placeholder="Escriba su mensaje o requerimiento específico..." required></textarea>
                            <button type="submit" class="pharma-btn-primary" style="width: 100%; justify-content: center;">
                                Enviar Solicitud de Información <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                        <div id="form-feedback-alert" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. MODAL DE DETALLE DE SERVICIOS -->
    <div id="pharma-service-modal" class="pharma-modal">
        <div class="pharma-modal-content">
            <button id="pharma-modal-close-service" class="pharma-modal-close"><i class="fas fa-times"></i></button>
            <span id="service-modal-badge" class="pharma-badge">Detalle</span>
            <h2 id="service-modal-title" class="pharma-heading-lg" style="margin: 16px 0;">Título del Servicio</h2>
            <p id="service-modal-desc" style="color: var(--pharma-text-muted); font-size: 1.05rem; margin-bottom: 24px;"></p>
            <h4 style="margin-bottom: 12px; font-weight: 700;">Lo que incluye esta solución:</h4>
            <ul id="service-modal-list" style="list-style: none; padding: 0; margin-bottom: 32px;"></ul>
            <a href="#contacto" class="pharma-btn-primary" onclick="document.getElementById('pharma-service-modal').classList.remove('open');">Solicitar Asesoría para este Programa</a>
        </div>
    </div>

    <!-- 9. MODAL DE LECTURA DE NOTICIAS ESPECÍFICAS -->
    <div id="pharma-news-modal" class="pharma-modal">
        <div class="pharma-modal-content">
            <button id="pharma-modal-close-news" class="pharma-modal-close"><i class="fas fa-times"></i></button>
            <div id="news-modal-date" style="font-size: 0.85rem; color: var(--pharma-accent); font-weight: 700; margin-bottom: 8px;"></div>
            <h2 id="news-modal-title" class="pharma-heading-lg" style="margin-bottom: 20px;">Título de Noticia</h2>
            <img id="news-modal-img" src="" alt="Noticia" style="width: 100%; height: 320px; object-fit: cover; border-radius: 12px; margin-bottom: 24px;">
            <div id="news-modal-body" style="line-height: 1.8; color: var(--pharma-text);"></div>
        </div>
    </div>

    <!-- 10. BOTÓN FLOTANTE WHATSAPP -->
    <a href="https://wa.me/51999999999?text=Hola,%20quisiera%20informaci%C3%B3n%20sobre%20los%20servicios%20de%20capacitaci%C3%B3n%20de%20B%26S%20Training" class="pharma-whatsapp-float" target="_blank" title="Contactar por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- 11. PIE DE PÁGINA (FOOTER) -->
    <footer class="pharma-footer">
        <div class="pharma-container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 40px; margin-bottom: 48px;">
                <div>
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/logo-white.png" alt="Business & Sales Training Logo" style="height: 72px; width: auto; display: block; mix-blend-mode: screen; margin-bottom: 20px;">
                    <p style="font-size: 0.88rem; color: #94A3B8;">Business & Sales Training E.I.R.L., especialistas en gestión comercial, marketing y formación de visitadores médicos en el mercado peruano.</p>
                </div>
                <div>
                    <h4 style="color: #FFFFFF; margin: 0 0 16px 0; font-size: 1rem;">Navegación</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; line-height: 2;">
                        <li><a href="#inicio" style="color: #94A3B8; text-decoration: none;">Inicio</a></li>
                        <li><a href="#quienes-somos" style="color: #94A3B8; text-decoration: none;">Quiénes Somos</a></li>
                        <li><a href="#servicios" style="color: #94A3B8; text-decoration: none;">Servicios</a></li>
                        <li><a href="#noticias" style="color: #94A3B8; text-decoration: none;">Noticias</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="color: #FFFFFF; margin: 0 0 16px 0; font-size: 1rem;">Redes Sociales</h4>
                    <div class="pharma-social-links">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div style="text-align: center; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 24px; font-size: 0.82rem; color: #64748B;">
                © <?php echo date('Y'); ?> Business & Sales Training E.I.R.L. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    <!-- Script de interactividad -->
    <script src="<?php echo get_stylesheet_directory_uri(); ?>/wp-pharma-script.js"></script>
    <?php wp_footer(); ?>
</body>
</html>
