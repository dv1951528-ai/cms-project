/**
 * Main JavaScript - Facebook CMS
 * Interacciones y animaciones principales
 */

// ===================================
// SMOOTH SCROLL
// ===================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ===================================
// TOOLTIPS SIMPLES
// ===================================
const Tooltip = {
    create(element, text) {
        const tooltip = document.createElement('div');
        tooltip.className = 'fb-tooltip';
        tooltip.textContent = text;
        tooltip.style.cssText = `
            position: absolute;
            background: #242526;
            color: #e4e6eb;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            z-index: 10000;
            pointer-events: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        `;
        document.body.appendChild(tooltip);

        const rect = element.getBoundingClientRect();
        tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
        tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';

        return tooltip;
    },

    init() {
        document.querySelectorAll('[title]').forEach(element => {
            let tooltip = null;

            element.addEventListener('mouseenter', () => {
                const title = element.getAttribute('title');
                if (title) {
                    tooltip = this.create(element, title);
                    element.removeAttribute('title');
                    element.dataset.originalTitle = title;
                }
            });

            element.addEventListener('mouseleave', () => {
                if (tooltip) {
                    tooltip.remove();
                    tooltip = null;
                }
                if (element.dataset.originalTitle) {
                    element.setAttribute('title', element.dataset.originalTitle);
                }
            });
        });
    }
};

// ===================================
// ANIMACIONES DE LIKE
// ===================================
const LikeAnimation = {
    createHeart(x, y) {
        const heart = document.createElement('div');
        heart.textContent = '❤️';
        heart.style.cssText = `
            position: fixed;
            left: ${x}px;
            top: ${y}px;
            font-size: 24px;
            pointer-events: none;
            z-index: 10000;
            animation: likeFloat 1s ease-out forwards;
        `;
        document.body.appendChild(heart);

        setTimeout(() => heart.remove(), 1000);
    },

    trigger(event) {
        const rect = event.target.getBoundingClientRect();
        this.createHeart(
            rect.left + rect.width / 2,
            rect.top + rect.height / 2
        );
    }
};

// Añadir keyframes para la animación
const style = document.createElement('style');
style.textContent = `
    @keyframes likeFloat {
        0% {
            opacity: 1;
            transform: translateY(0) scale(0.5);
        }
        50% {
            opacity: 1;
            transform: translateY(-30px) scale(1.2);
        }
        100% {
            opacity: 0;
            transform: translateY(-60px) scale(0.8);
        }
    }
    
    .fb-tooltip {
        animation: tooltipFadeIn 0.2s ease-out;
    }
    
    @keyframes tooltipFadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Stories scroll horizontal */
    .stories-container::-webkit-scrollbar {
        height: 8px;
    }
    
    .stories-container::-webkit-scrollbar-track {
        background: transparent;
    }
    
    .stories-container::-webkit-scrollbar-thumb {
        background: var(--fb-border);
        border-radius: 4px;
    }
    
    .stories-container::-webkit-scrollbar-thumb:hover {
        background: var(--fb-elevated);
    }
`;
document.head.appendChild(style);

// ===================================
// LAZY LOADING DE IMÁGENES
// ===================================
const LazyLoad = {
    observer: null,

    init() {
        if ('IntersectionObserver' in window) {
            this.observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            this.observer.unobserve(img);
                        }
                    }
                });
            }, {
                rootMargin: '50px'
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                this.observer.observe(img);
            });
        }
    }
};

// ===================================
// SCROLL INFINITO (opcional)
// ===================================
const InfiniteScroll = {
    loading: false,
    page: 1,

    init() {
        window.addEventListener('scroll', () => {
            if (this.loading) return;

            const scrollPosition = window.innerHeight + window.scrollY;
            const threshold = document.documentElement.scrollHeight - 500;

            if (scrollPosition >= threshold) {
                this.loadMore();
            }
        });
    },

    loadMore() {
        this.loading = true;
        console.log('Loading more posts...', this.page + 1);
        // Aquí iría la lógica para cargar más posts
        setTimeout(() => {
            this.loading = false;
            this.page++;
        }, 1000);
    }
};

// ===================================
// NOTIFICACIONES TOAST
// ===================================
const Toast = {
    show(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: ${type === 'success' ? '#31a24c' : '#ed4956'};
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            z-index: 10000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            animation: slideUp 0.3s ease-out;
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideDown 0.3s ease-out';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
};

// Agregar animaciones de toast
const toastStyle = document.createElement('style');
toastStyle.textContent = `
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideDown {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(20px);
        }
    }
`;
document.head.appendChild(toastStyle);

// ===================================
// INICIALIZACIÓN
// ===================================
document.addEventListener('DOMContentLoaded', () => {
    // Inicializar tooltips
    Tooltip.init();

    // Inicializar lazy loading
    LazyLoad.init();

    // Opcional: habilitar scroll infinito
    // InfiniteScroll.init();

    console.log('✨ Facebook CMS loaded successfully!');
});

// Exportar funciones globales para uso en HTML
window.Toast = Toast;
window.LikeAnimation = LikeAnimation;
