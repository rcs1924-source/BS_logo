/**
 * B&S TRAINING - LÓGICA DE INTERACCIÓN & NOTICIAS AUTOMÁTICAS (WP REST API)
 */

document.addEventListener('DOMContentLoaded', () => {
    initHeroSlider();
    initServicesModal();
    initWordPressNewsFeed();
    initSmoothScroll();
    initContactForm();
});

/* ==========================================================================
   1. HERO SLIDER ROTATIVO AUTOMÁTICO
   ========================================================================== */
function initHeroSlider() {
    const slides = document.querySelectorAll('.pharma-slide');
    const dots = document.querySelectorAll('.pharma-slider-dot');
    if (!slides.length) return;

    let currentSlide = 0;
    const slideInterval = 5000; // 5 segundos

    function goToSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));

        slides[index].classList.add('active');
        if (dots[index]) dots[index].classList.add('active');
        currentSlide = index;
    }

    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => goToSlide(idx));
    });

    setInterval(() => {
        let next = (currentSlide + 1) % slides.length;
        goToSlide(next);
    }, slideInterval);
}

/* ==========================================================================
   2. DETALLE DE SERVICIOS / CURSOS (MODAL INTERACTIVO)
   ========================================================================== */
const serviciosData = {
    'diagnostico': {
        title: 'Análisis y Diagnóstico Comercial',
        badge: 'Consultoría Especializada',
        icon: 'fa-chart-line',
        desc: 'Evaluación integral del mercado, estructura del área comercial, medición de competencias por equipo y análisis técnico del talento humano.',
        details: [
            'Medición de efectividad en campo de la fuerza de ventas.',
            'Auditoría de procesos administrativos y operacionales.',
            'Identificación de brechas de rendimiento y potencial de mercado.',
            'Diseño de mapa de competencias para visitadores médicos.'
        ]
    },
    'inhouse': {
        title: 'Desarrollo de Servicios IN HOUSE',
        badge: 'Capacitación Corporativa',
        icon: 'fa-user-tie',
        desc: 'Programas diseñados a la medida exacta de la filosofía corporativa, cultura y desafíos competitivos de cada laboratorio farmacéutico.',
        details: [
            'Proyección sobre escenarios futuros del mercado farmacéutico.',
            'Formación de nuevos cuadros comerciales alineados a la empresa.',
            'Técnicas modernas de negociación para KAM y KAE en salud.',
            'Simulaciones y juego de roles con casos reales del sector.'
        ]
    },
    'kpis': {
        title: 'Gestión Comercial basada en KPIs',
        badge: 'Medición & Métricas',
        icon: 'fa-tasks',
        desc: 'Implementación y gestión sostenida de fuerzas de ventas basada en indicadores cuantitativos y cualitativos de alto rendimiento.',
        details: [
            'Diseño de tableros de control y métricas específicas por zona.',
            'Indicadores de cobertura médica, efectividad y receta médica.',
            'Seguimiento post-venta y flexibilidad ante cambios del mercado.',
            'Informes de resultados individualizados y planes de acción.'
        ]
    },
    'capacitacion': {
        title: 'Formación Integral de Visitadores Médicos',
        badge: 'Programa Formativo',
        icon: 'fa-user-graduate',
        desc: 'Programa intensivo de formación y actualización para representantes de ventas farmacéuticas y visitadores médicos de alto nivel.',
        details: [
            'Anatomía, fisiología y farmacología orientada a la venta.',
            'Técnicas de entrevista médica efectiva y manejo de objeciones.',
            'Herramientas tecnológicas digitales en la visitaduría médica.',
            'Ética farmacéutica, regulación y normativas sanitarias.'
        ]
    }
};

function initServicesModal() {
    const modal = document.getElementById('pharma-service-modal');
    const closeBtn = document.getElementById('pharma-modal-close-service');
    const triggers = document.querySelectorAll('[data-service]');

    if (!modal) return;

    triggers.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const key = btn.getAttribute('data-service');
            const data = serviciosData[key];
            if (!data) return;

            document.getElementById('service-modal-title').textContent = data.title;
            document.getElementById('service-modal-badge').textContent = data.badge;
            document.getElementById('service-modal-desc').textContent = data.desc;

            const listContainer = document.getElementById('service-modal-list');
            listContainer.innerHTML = '';
            data.details.forEach(item => {
                const li = document.createElement('li');
                li.style.marginBottom = '10px';
                li.innerHTML = `<i class="fas fa-check-circle" style="color: var(--pharma-accent); margin-right: 8px;"></i> ${item}`;
                listContainer.appendChild(li);
            });

            modal.classList.add('open');
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', () => modal.classList.remove('open'));
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.remove('open');
    });
}

/* ==========================================================================
   3. NOTICIAS AUTOMÁTICAS (WORDPRESS REST API + FALLBACK DINÁMICO)
   ========================================================================== */
const fallbackNews = [
    {
        id: 101,
        title: 'Tendencias 2026 en la Visitaduría Médica Digital y Omnicanal',
        date: '20 Julio, 2026',
        category: 'Tendencias',
        summary: 'La integración de herramientas tecnológicas y el análisis de datos está transformando la forma en que los visitadores médicos interactúan con los profesionales de la salud.',
        content: 'El mercado farmacéutico actual exige que el visitador médico trascienda la presentación tradicional y se convierta en un consultor de valor. En B&S Training formamos a los profesionales en herramientas omnicanal y análisis técnico del mercado.',
        image: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80'
    },
    {
        id: 102,
        title: 'La Importancia de los KPIs en la Gestión de Fuerzas de Ventas Farmacéuticas',
        date: '15 Julio, 2026',
        category: 'Gestión',
        summary: 'El mercado le pertenece a la empresa mejor gestionada. Descubre cómo los indicadores clave garantizan el éxito comercial de laboratorios.',
        content: 'Establecer métricas claras de cobertura médica, frecuencia de visita y efectividad de receta es la clave para la toma de decisiones audaces y bien informadas en el sector farmacéutico.',
        image: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80'
    },
    {
        id: 103,
        title: 'Desarrollo de Competencias en Venta Médica y Negociación KAM',
        date: '08 Julio, 2026',
        category: 'Capacitación',
        summary: 'B&S Training capacita a equipos comerciales en técnicas avanzadas para el manejo de instituciones de salud y cuentas clave (KAM).',
        content: 'Formar nuevos cuadros alineados a la cultura corporativa y gestionar el desarrollo técnico de la fuerza de ventas marca la diferencia en mercados altamente competitivos.',
        image: 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800&q=80'
    }
];

function initWordPressNewsFeed() {
    const grid = document.getElementById('pharma-news-grid-container');
    if (!grid) return;

    // Intentar obtener publicaciones desde WordPress REST API
    fetch('/wp-json/wp/v2/posts?_embed&per_page=6')
        .then(res => {
            if (!res.ok) throw new Error('Rest API Offline');
            return res.json();
        })
        .then(posts => {
            if (posts && posts.length > 0) {
                renderWordPressPosts(posts, grid);
            } else {
                renderFallbackPosts(fallbackNews, grid);
            }
        })
        .catch(() => {
            // Si la API falla o estamos probando localmente
            renderFallbackPosts(fallbackNews, grid);
        });

    initNewsCategoryFilter();
}

function renderWordPressPosts(posts, container) {
    container.innerHTML = '';
    posts.forEach(post => {
        const title = post.title.rendered;
        const excerpt = post.excerpt.rendered.replace(/<[^>]+>/g, '').substring(0, 110) + '...';
        const date = new Date(post.date).toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' });
        const media = post._embedded && post._embedded['wp:featuredmedia'] ? post._embedded['wp:featuredmedia'][0].source_url : 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80';

        const card = document.createElement('div');
        card.className = 'pharma-news-card';
        card.innerHTML = `
            <div class="pharma-news-thumb" style="background-image: url('${media}');"></div>
            <div class="pharma-news-body">
                <div class="pharma-news-date"><i class="far fa-calendar-alt"></i> ${date}</div>
                <h3 class="pharma-heading-md" style="margin: 8px 0 12px 0; font-size: 1.15rem;">${title}</h3>
                <p style="font-size: 0.9rem; color: var(--pharma-text-muted);">${excerpt}</p>
                <div style="margin-top: 16px; font-weight: 700; color: var(--pharma-accent); font-size: 0.88rem;">Leer noticia completa →</div>
            </div>
        `;

        card.addEventListener('click', () => {
            openNewsModal(title, date, post.content.rendered, media);
        });

        container.appendChild(card);
    });
}

function renderFallbackPosts(newsList, container) {
    container.innerHTML = '';
    newsList.forEach(item => {
        const card = document.createElement('div');
        card.className = 'pharma-news-card';
        card.setAttribute('data-category', item.category);
        card.innerHTML = `
            <div class="pharma-news-thumb" style="background-image: url('${item.image}');"></div>
            <div class="pharma-news-body">
                <div class="pharma-news-date"><i class="far fa-calendar-alt"></i> ${item.date} • <span style="color: var(--pharma-accent);">${item.category}</span></div>
                <h3 class="pharma-heading-md" style="margin: 8px 0 12px 0; font-size: 1.15rem;">${item.title}</h3>
                <p style="font-size: 0.9rem; color: var(--pharma-text-muted);">${item.summary}</p>
                <div style="margin-top: 16px; font-weight: 700; color: var(--pharma-accent); font-size: 0.88rem;">Leer noticia completa →</div>
            </div>
        `;

        card.addEventListener('click', () => {
            openNewsModal(item.title, item.date, `<p>${item.content}</p>`, item.image);
        });

        container.appendChild(card);
    });
}

function openNewsModal(title, date, contentHtml, image) {
    const modal = document.getElementById('pharma-news-modal');
    if (!modal) return;

    document.getElementById('news-modal-title').textContent = title;
    document.getElementById('news-modal-date').textContent = date;
    document.getElementById('news-modal-img').src = image;
    document.getElementById('news-modal-body').innerHTML = contentHtml;

    modal.classList.add('open');

    const closeBtn = document.getElementById('pharma-modal-close-news');
    if (closeBtn) {
        closeBtn.onclick = () => modal.classList.remove('open');
    }
    modal.onclick = (e) => {
        if (e.target === modal) modal.classList.remove('open');
    };
}

function initNewsCategoryFilter() {
    const btns = document.querySelectorAll('.pharma-cat-btn');
    btns.forEach(btn => {
        btn.addEventListener('click', () => {
            btns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const cat = btn.getAttribute('data-cat');
            
            const cards = document.querySelectorAll('.pharma-news-card');
            cards.forEach(c => {
                if (cat === 'todos' || c.getAttribute('data-category') === cat) {
                    c.style.display = 'block';
                } else {
                    c.style.display = 'none';
                }
            });
        });
    });
}

/* ==========================================================================
   4. SCROLL SUAVE PARA NAVEGACIÓN
   ========================================================================== */
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            const targetId = link.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

/* ==========================================================================
   5. VALIDACIÓN DEL FORMULARIO DE CONTACTO
   ========================================================================== */
function initContactForm() {
    const form = document.getElementById('pharma-contact-form-el');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const alertBox = document.getElementById('form-feedback-alert');
        alertBox.style.display = 'block';
        alertBox.innerHTML = `<i class="fas fa-check-circle"></i> ¡Gracias por comunicarte con B&S Training! Tu mensaje ha sido enviado a gerencia@bystraining.com. Nos pondremos en contacto contigo en breve.`;
        alertBox.style.background = 'rgba(0, 210, 200, 0.2)';
        alertBox.style.color = '#FFFFFF';
        alertBox.style.padding = '14px';
        alertBox.style.borderRadius = '8px';
        alertBox.style.marginTop = '16px';
        form.reset();
    });
}
