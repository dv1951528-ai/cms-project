# 🎨 MiCMS - Sistema de Gestión de Contenidos Estilo Facebook

Un CMS moderno con diseño inspirado en Facebook Dark Mode, construido con PHP, MySQL y JavaScript vanilla.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4)
![License](https://img.shields.io/badge/license-MIT-green)

## ✨ Características

- 🎨 **Diseño Premium**: Interfaz moderna con estilo Facebook Dark Mode
- 👤 **Sistema de Usuarios**: Autenticación, perfiles personalizables
- 📝 **Gestión de Posts**: Crear, editar y eliminar publicaciones
- 🎭 **Avatares Automáticos**: Generación dinámica con iniciales y gradientes
- 📊 **Dashboard Admin**: Panel de control con estadísticas en tiempo real
- 🔔 **Notificaciones**: Sistema básico de notificaciones
- 👥 **Perfiles Sociales**: Cover photo, bio, ubicación, website
- 🎯 **Responsive**: Diseño adaptable a mobile, tablet y desktop

## 🚀 Capturas de Pantalla

### Login Premium
![Login](docs/screenshots/login.png)

### Dashboard Admin
![Dashboard](docs/screenshots/dashboard.png)

### Perfil de Usuario
![Profile](docs/screenshots/profile.png)

## 📋 Requisitos

- PHP 8.0 o superior
- MySQL 5.7 o superior
- Apache/Nginx o servidor PHP integrado
- Extensiones PHP: PDO, mysqli

## ⚙️ Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/TU_USUARIO/cms-project.git
cd cms-project
```

### 2. Configurar Base de Datos

```sql
-- Crear base de datos
CREATE DATABASE `cms-project` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Importar estructura
mysql -u root -p cms-project < config/database_enhanced.sql
```

### 3. Configurar Conexión (si es necesario)

Edita `config/db_connect.php` si tus credenciales son diferentes:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Tu contraseña
define('DB_NAME', 'cms-project');
```

### 4. Iniciar Servidor

**Opción A - Servidor PHP Integrado:**
```bash
php -S localhost:8000
```

**Opción B - XAMPP/WAMP:**
- Coloca el proyecto en `htdocs/` o `www/`
- Accede a `http://localhost/cms-project/`

## 🔐 Credenciales de Prueba

| Usuario | Contraseña | Rol |
|---------|-----------|-----|
| admin | password | Administrador |
| editor | password | Editor |
| usuario | password | Viewer |

## 📁 Estructura del Proyecto

```
cms-project/
├── admin/              # Panel administrativo
│   ├── dashboard.php   # Dashboard principal
│   ├── login.php       # Login premium
│   ├── crear_post.php  # Crear publicaciones
│   └── manage_users.php # Gestión de usuarios
├── api/                # Endpoints REST
│   ├── friends/        # API de amistades
│   └── notifications/  # API de notificaciones
├── components/         # Componentes reutilizables
│   └── header.php      # Header global
├── config/             # Configuración
│   ├── db_connect.php  # Conexión a BD
│   └── database_enhanced.sql # Schema completo
├── css/                # Estilos
│   ├── variables.css   # Variables de diseño
│   ├── header.css      # Estilos del header
│   ├── admin.css       # Estilos admin
│   └── style.css       # Estilos base
├── js/                 # JavaScript
│   ├── avatar-generator.js
│   └── main.js
├── user/               # Funcionalidades de usuario
│   ├── profile.php     # Perfil
│   ├── edit-profile.php # Editar perfil
│   └── create-post.php  # Crear post
└── index.php           # Feed principal
```

## 🎯 Uso

### Acceder al Sistema

1. Abrir `http://localhost:8000/admin/login.php`
2. Ingresar credenciales (admin/password)
3. Explorar dashboard y funcionalidades

### Crear una Publicación

1. Click en ➕ en el header
2. Escribir título y contenido
3. Ver preview en vivo
4. Publicar

### Editar Perfil

1. Click en avatar → "Ver perfil"
2. Click en "Editar perfil"
3. Actualizar información
4. Guardar cambios

## 🛠️ Tecnologías

- **Backend**: PHP 8+ con PDO
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3 (Custom Properties), JavaScript ES6+
- **Diseño**: Facebook Dark Mode inspired
- **Seguridad**: Prepared statements, password hashing, XSS protection

## 🎨 Paleta de Colores

```css
--fb-bg-primary: #18191a;      /* Fondo principal */
--fb-bg-secondary: #242526;    /* Fondo cards */
--fb-text-primary: #e4e6eb;    /* Texto principal */
--fb-blue-primary: #2374e1;    /* Azul Facebook */
```

## 📊 Características Técnicas

- ✅ Sesiones seguras con PHP
- ✅ Prepared statements para prevenir SQL injection
- ✅ Password hashing con `password_hash()`
- ✅ XSS protection con `htmlspecialchars()`
- ✅ Responsive design con CSS Grid y Flexbox
- ✅ Animaciones CSS suaves
- ✅ Sistema de componentes reutilizables

## 🔮 Funcionalidades Futuras

- [ ] Sistema de amigos completo (aceptar/rechazar)
- [ ] Mensajería directa
- [ ] Notificaciones en tiempo real (WebSockets)
- [ ] Upload de imágenes real
- [ ] Sistema de comentarios en posts
- [ ] Reacciones (like, love, etc.)
- [ ] Modo claro/oscuro toggle
- [ ] Búsqueda avanzada

## 🐛 Problemas Conocidos

- La página de amigos es un placeholder
- Settings no está implementado
- Sistema de comentarios básico

## 📝 Licencia

MIT License - Ver archivo [LICENSE](LICENSE) para más detalles

## 👨‍💻 Autor

TU NOMBRE - [@tu_usuario](https://github.com/TU_USUARIO)

## 🙏 Agradecimientos

- Diseño inspirado en Facebook
- Íconos SVG personalizados
- Comunidad PHP

---

**⭐ Si te gusta este proyecto, dale una estrella!**

---

### 📖 Documentación Adicional

- [Guía de Instalación Completa](docs/installation.md)
- [Guía de Desarrollo](docs/development.md)
- [API Documentation](docs/api.md)
