/**
 * Avatar Generator - Facebook Style
 * Genera avatares con iniciales y colores variados para usuarios sin foto
 */

const AvatarGenerator = {
    // Paleta de colores inspirada en Facebook
    colors: [
        '#1877f2', // Facebook blue
        '#42b72a', // Green
        '#f02849', // Red
        '#7c5cff', // Purple
        '#ff6b35', // Orange
        '#06c755', // Bright green
        '#ff3e9a', // Pink
        '#00b8d4', // Cyan
    ],

    /**
     * Obtiene las iniciales de un nombre
     */
    getInitials(name) {
        if (!name || name === 'Usuario' || name === 'Admin') {
            return name.charAt(0).toUpperCase();
        }
        
        const parts = name.trim().split(' ');
        if (parts.length >= 2) {
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        }
        return name.substring(0, 2).toUpperCase();
    },

    /**
     * Genera un color consistente basado en el nombre
     */
    getColorForName(name) {
        let hash = 0;
        for (let i = 0; i < name.length; i++) {
            hash = name.charCodeAt(i) + ((hash << 5) - hash);
        }
        const index = Math.abs(hash) % this.colors.length;
        return this.colors[index];
    },

    /**
     * Genera el HTML para un avatar
     */
    generateAvatar(name, size = 40, className = '') {
        const initials = this.getInitials(name);
        const color = this.getColorForName(name);
        
        return `
            <div class="avatar-circle ${className}" style="
                width: ${size}px;
                height: ${size}px;
                background: ${color};
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: ${size * 0.4}px;
                flex-shrink: 0;
            ">
                ${initials}
            </div>
        `;
    },

    /**
     * Inicializa todos los avatares en la página
     */
    initializeAvatars() {
        // Actualizar avatares vacíos con iniciales
        document.querySelectorAll('.composer-avatar, .post-avatar, .contact-avatar').forEach(avatar => {
            if (avatar.innerHTML.trim() === '' && !avatar.dataset.initialized) {
                const article = avatar.closest('article') || avatar.closest('.post-composer') || avatar.closest('.contact-item');
                let name = 'Usuario';
                
                if (article) {
                    const authorElement = article.querySelector('.post-author');
                    if (authorElement) {
                        name = authorElement.textContent.trim();
                    }
                } else if (avatar.closest('.contact-item')) {
                    const contactName = avatar.nextElementSibling;
                    if (contactName) {
                        name = contactName.textContent.trim();
                    }
                }
                
                const size = parseInt(getComputedStyle(avatar).width) || 40;
                avatar.innerHTML = this.generateAvatar(name, size).replace(/<div[^>]*>(.*?)<\/div>/, '$1');
                avatar.style.background = this.getColorForName(name);
                avatar.style.color = 'white';
                avatar.style.display = 'flex';
                avatar.style.alignItems = 'center';
                avatar.style.justifyContent = 'center';
                avatar.style.fontWeight = '600';
                avatar.style.fontSize = (size * 0.4) + 'px';
                avatar.textContent = this.getInitials(name);
                avatar.dataset.initialized = 'true';
            }
        });
    }
};

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AvatarGenerator.initializeAvatars());
} else {
    AvatarGenerator.initializeAvatars();
}
