-- =====================================
-- BASE DE DATOS MEJORADA - CMS Facebook Style
-- Sistema Completo con Perfiles y Social Features
-- =====================================

USE `cms-project`;

-- =====================================
-- ACTUALIZAR TABLA USERS - Agregar campos de perfil
-- =====================================
ALTER TABLE `users` 
ADD COLUMN IF NOT EXISTS `bio` TEXT,
ADD COLUMN IF NOT EXISTS `cover_photo` VARCHAR(255),
ADD COLUMN IF NOT EXISTS `location` VARCHAR(100),
ADD COLUMN IF NOT EXISTS `website` VARCHAR(255),
ADD COLUMN IF NOT EXISTS `birthday` DATE,
ADD COLUMN IF NOT EXISTS `is_verified` BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS `is_active` BOOLEAN DEFAULT TRUE;

-- =====================================
-- TABLA: FRIENDSHIPS (Seguimiento/Amigos)
-- =====================================
CREATE TABLE IF NOT EXISTS `friendships` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `friend_id` INT NOT NULL,
  `status` ENUM('pending', 'accepted', 'rejected', 'blocked') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (friend_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY unique_friendship (user_id, friend_id),
  INDEX idx_user_id (user_id),
  INDEX idx_friend_id (friend_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================
-- TABLA: NOTIFICATIONS (Notificaciones)
-- =====================================
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `type` VARCHAR(50) NOT NULL COMMENT 'like, comment, friend_request, mention, share',
  `content` TEXT NOT NULL,
  `is_read` BOOLEAN DEFAULT FALSE,
  `related_id` INT COMMENT 'ID del post, comentario, o usuario relacionado',
  `related_type` VARCHAR(50) COMMENT 'post, comment, user',
  `actor_id` INT COMMENT 'Usuario que generó la notificación',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_is_read (is_read),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================
-- ACTUALIZAR TABLA POSTS - Agregar privacidad
-- =====================================
ALTER TABLE `posts`
ADD COLUMN IF NOT EXISTS `privacy` ENUM('public', 'friends', 'private') DEFAULT 'public',
ADD COLUMN IF NOT EXISTS `is_pinned` BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS `scheduled_for` DATETIME NULL;

-- =====================================
-- TABLA: POST_SHARES (Compartidos)
-- =====================================
CREATE TABLE IF NOT EXISTS `post_shares` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `post_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `shared_text` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_post_id (post_id),
  INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================
-- TABLA: SAVED_POSTS (Posts guardados)
-- =====================================
CREATE TABLE IF NOT EXISTS `saved_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `post_id` INT NOT NULL,
  `collection_name` VARCHAR(100) DEFAULT 'General',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
  UNIQUE KEY unique_save (user_id, post_id),
  INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================
-- TABLA: USER_ACTIVITY (Registro de actividad)
-- =====================================
CREATE TABLE IF NOT EXISTS `user_activity` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `activity_type` VARCHAR(50) NOT NULL COMMENT 'login, logout, post_create, post_edit, etc',
  `details` TEXT,
  `ip_address` VARCHAR(45),
  `user_agent` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_activity_type (activity_type),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================
-- INSERTAR USUARIOS DE PRUEBA
-- =====================================

-- Usuario 2: Editor
INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `bio`, `location`, `website`) VALUES
('editor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor@cms.local', 'Editor Principal', 'editor', 'Apasionado por crear contenido de calidad', 'Ciudad de México', 'https://editor.ejemplo.com')
ON DUPLICATE KEY UPDATE username=username;

-- Usuario 3: Viewer
INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `bio`, `location`) VALUES
('usuario', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario@cms.local', 'Usuario Demo', 'viewer', 'Me gusta explorar y descubrir contenido interesante', 'Guadalajara')
ON DUPLICATE KEY UPDATE username=username;

-- Usuario 4: Viewer
INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `bio`) VALUES
('maria', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maria@cms.local', 'María García', 'viewer', 'Entusiasta de la tecnología y las redes sociales')
ON DUPLICATE KEY UPDATE username=username;

-- Usuario 5: Editor
INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `bio`, `location`) VALUES
('carlos', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'carlos@cms.local', 'Carlos Ruiz', 'editor', 'Creador de contenido digital', 'Monterrey')
ON DUPLICATE KEY UPDATE username=username;

-- =====================================
-- INSERTAR RELACIONES DE AMISTAD DE PRUEBA
-- =====================================
INSERT INTO `friendships` (`user_id`, `friend_id`, `status`) VALUES
(1, 2, 'accepted'),
(1, 3, 'accepted'),
(2, 3, 'accepted'),
(1, 4, 'pending'),
(3, 5, 'accepted')
ON DUPLICATE KEY UPDATE status=status;

-- =====================================
-- INSERTAR POSTS ADICIONALES DE EJEMPLO
-- =====================================
INSERT INTO `posts` (`author_id`, `titulo`, `contenido`, `estado`, `privacy`) VALUES
(2, '5 Tips para Crear Contenido Atractivo', '¡Hola comunidad! Hoy quiero compartir algunos consejos que me han ayudado:\n\n1. Conoce a tu audiencia\n2. Sé auténtico\n3. Usa visuales atractivos\n4. Publica consistentemente\n5. Interactúa con tu comunidad\n\n¿Qué otros tips agregarías?', 'publicado', 'public'),
(3, 'Mi primer día en MiCMS', 'Acabo de unirme a esta increíble plataforma. ¡Emocionado por compartir y conectar con todos ustedes! 🎉', 'publicado', 'public'),
(4, 'Reflexiones sobre Redes Sociales', 'Las redes sociales han cambiado la forma en que nos comunicamos. Es importante usarlas de manera consciente y positiva.', 'publicado', 'friends'),
(5, 'Tutorial: Cómo Optimizar tus Posts', 'Después de meses de experiencia, he aprendido que la clave está en la calidad sobre la cantidad. Aquí te comparto mis secretos...', 'publicado', 'public')
ON DUPLICATE KEY UPDATE titulo=titulo;

-- =====================================
-- INSERTAR COMENTARIOS DE EJEMPLO
-- =====================================
INSERT INTO `comments` (`post_id`, `user_id`, `author_name`, `content`) VALUES
(1, 2, 'Editor Principal', '¡Excelente post! Me encanta el nuevo diseño.'),
(1, 3, 'Usuario Demo', 'Totalmente de acuerdo, se ve increíble 👍'),
(2, 1, 'Administrador', 'Gracias por la bienvenida. Estamos trabajando en más mejoras'),
(3, 2, 'Editor Principal', 'Gran consejo sobre conocer a la audiencia')
ON DUPLICATE KEY UPDATE content=content;

-- =====================================
-- INSERTAR REACCIONES DE EJEMPLO
-- =====================================
INSERT INTO `post_reactions` (`post_id`, `user_id`, `reaction_type`) VALUES
(1, 1, 'like'),
(1, 2, 'love'),
(1, 3, 'like'),
(2, 1, 'like'),
(2, 4, 'love'),
(3, 1, 'like'),
(3, 2, 'like'),
(3, 3, 'like')
ON DUPLICATE KEY UPDATE reaction_type=reaction_type;

-- =====================================
-- VERIFICACIÓN FINAL
-- =====================================
SELECT 'Base de datos actualizada exitosamente!' AS Estado;
SELECT COUNT(*) AS 'Total Usuarios' FROM users;
SELECT COUNT(*) AS 'Total Posts' FROM posts;
SELECT COUNT(*) AS 'Total Comentarios' FROM comments;
SELECT COUNT(*) AS 'Total Amistades' FROM friendships;
SHOW TABLES;
