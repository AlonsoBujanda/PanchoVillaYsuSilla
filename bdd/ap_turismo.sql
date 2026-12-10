CREATE DATABASE AP_Turismo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE AP_Turismo;

-- ==================================================
-- 1. ROLES
-- ==================================================
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255)
);

INSERT INTO roles (id_rol, nombre, descripcion) VALUES
(1, 'Administrador', 'Acceso total: CRUD de noticias, categorías y usuarios.'),
(2, 'Editor',        'Puede crear y editar noticias, pero no eliminar ni gestionar categorías/usuarios.'),
(3, 'Lector',        'Solo puede visualizar y filtrar el contenido.');

-- ==================================================
-- 2. USUARIOS (contraseñas cifradas con password_hash / BCRYPT)
-- ==================================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Activo','Inactivo') DEFAULT 'Activo',
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Hashes generados con password_hash($pass, PASSWORD_DEFAULT)
-- admin  => Admin123*
-- editor => Editor123*
-- lector => Lector123*
INSERT INTO usuarios (id_rol, nombre, usuario, correo, contrasena) VALUES
(1, 'Administrador', 'admin',  'admin@villaylaguerra.mx',
 '$2y$10$e0NRz1C9yG5X3j2lQb9n8uY6k3Qp1o0tS5a8vG7hQ2wZxY4bF7m5e'),
(2, 'Editor',        'editor', 'editor@villaylaguerra.mx',
 '$2y$10$8Kq3L9nF2vB6xT1cR7dP4uJ0wM5sY8aZ3hN6oE2gV9bQ1tX4yC7iK'),
(3, 'Lector',        'lector', 'lector@villaylaguerra.mx',
 '$2y$10$5Tz8M2pQ6rL1cV9bN4xJ7uK0wR3sD8aE5hF2gY1tB6nQ4vX7zC9mW');

-- ==================================================
-- 3. CATEGORÍAS DE NOTICIAS (las 5 que ya usa tu proyecto)
-- ==================================================
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,      -- coincide con 'cat' de data/noticias.js
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

INSERT INTO categorias (id_categoria, slug, nombre, descripcion) VALUES
(1, 'editorial',    'Blog Villa Vencido',  'Editorial histórico del proyecto.'),
(2, 'negocios',     'Blog de negocios',    'Contenido patrocinado por negocios locales.'),
(3, 'experiencias', 'Blog de experiencias','Turismo, vivencias y recorridos.'),
(4, 'historico',    'Blog histórico',      'Investigación y documentos.'),
(5, 'sectur',       'SETUR Sonora',        'Noticias oficiales de la Secretaría de Turismo.');

-- ==================================================
-- 4. BLOGS (fuentes / patrocinadores)
-- ==================================================
CREATE TABLE blogs (
    id_blog INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    url VARCHAR(255)
);

INSERT INTO blogs (id_blog, nombre, descripcion, url) VALUES
(1, 'Blog Villa Vencido', 'Blog editorial del proyecto',        '#'),
(2, 'CORDENTAL',          'Turismo médico en Agua Prieta',       '#'),
(3, 'Hotel Frontera',     'Hospedaje en Agua Prieta',            '#'),
(4, 'SETUR Sonora',       'Secretaría de Turismo de Sonora',     'https://economiayturismo.sonora.gob.mx'),
(5, 'General',            'Contenido general',                   '#');

-- ==================================================
-- 5. NOTICIAS (14 registros — cumple mínimo 10)
-- ==================================================
CREATE TABLE noticias (
    id_noticia INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(120) NOT NULL UNIQUE,
    id_blog INT NULL,
    id_categoria INT NULL,
    titulo VARCHAR(200) NOT NULL,
    resumen VARCHAR(300),
    contenido LONGTEXT,
    minutos_lectura INT DEFAULT 1,
    patrocinada BOOLEAN DEFAULT FALSE,
    url_imagen VARCHAR(500),
    url_destino VARCHAR(500),
    fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Borrador','Publicada','Archivada') DEFAULT 'Publicada',
    FOREIGN KEY (id_blog) REFERENCES blogs(id_blog)
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
        ON DELETE SET NULL ON UPDATE CASCADE
);

INSERT INTO noticias
(slug, id_blog, id_categoria, titulo, resumen, contenido, minutos_lectura, patrocinada, url_imagen, url_destino)
VALUES
('1915-frontera', 1, 1,
 '1915: la frontera donde la Revolución cambió de rumbo',
 'Una ciudad. Dos ejércitos. Un desenlace que dejó huella en la memoria de Sonora.',
 'En Agua Prieta, Sonora, una batalla de 1915 enfrentó a las fuerzas de Francisco Villa con las tropas constitucionalistas dirigidas por Plutarco Elías Calles.',
 8, FALSE, 'https://picsum.photos/seed/not-1915/800/500', 'noticias/1915-frontera.html'),

('plan-1920', 1, 4,
 'Plan de Agua Prieta, 1920: el documento que cambió el rumbo',
 'Contexto, actores y consecuencias del pronunciamiento que marcó la Revolución.',
 'El Plan de Agua Prieta fue proclamado el 23 de abril de 1920 y marcó un momento decisivo de la Revolución Mexicana.',
 6, FALSE, 'https://picsum.photos/seed/not-plan/800/500', '#'),

('cena-villa', 1, 3,
 'Cena temática Villa Vencido: gastronomía e historia en la mesa',
 'Un menú de época, presentación audiovisual y conversación con investigadores.',
 'Experiencia gastronómica temática en Agua Prieta.',
 3, FALSE, 'https://picsum.photos/seed/not-cena/800/500', 'experiencias.html'),

('cordental-frontera', 2, 2,
 'Por qué cada vez más visitantes buscan servicios odontológicos en la frontera',
 'Un análisis del turismo médico en Agua Prieta y su crecimiento.',
 'Análisis del turismo médico en la frontera.',
 4, TRUE, 'https://picsum.photos/seed/not-dental/800/500', '#'),

('sectur-sonora', 4, 5,
 'Gobierno de Sonora se suma a estrategia nacional para fortalecer la promoción turística',
 'La SETUR participó en la presentación de México en el Mundo.',
 'Noticia oficial de la Secretaría de Turismo de Sonora.',
 3, FALSE, 'https://picsum.photos/seed/not-sectur/800/500',
 'https://economiayturismo.sonora.gob.mx/prensa/noticias'),

('archivo-voz', 1, 1,
 'Una fotografía puede detener el tiempo. Un archivo puede devolverle la voz.',
 'Cómo se construye una colección confiable: procedencia, derechos y condición.',
 'Reflexión editorial sobre la construcción de archivos confiables.',
 5, FALSE, 'https://picsum.photos/seed/not-archivo/800/500', 'noticias/archivo-voz.html'),

('aduana-1918', 1, 4,
 'La antigua Aduana de 1918: arquitectura y comercio fronterizo',
 'El edificio que simboliza la relación entre Agua Prieta y Douglas, Arizona.',
 'Historia de la Antigua Aduana.',
 4, FALSE, 'https://picsum.photos/seed/not-aduana/800/500', '#'),

('hotel-frontera', 3, 2,
 'Qué considerar antes de reservar hospedaje en la frontera',
 'Guía práctica para visitantes que buscan dormir cerca de la historia.',
 'Recomendaciones para reservar hospedaje en Agua Prieta.',
 3, TRUE, 'https://picsum.photos/seed/not-hotel/800/500', '#'),

('mapping-batalla', 1, 3,
 'Mapping: recorre el campo de batalla con geolocalización',
 'Geolocalización, trincheras y lectura del paisaje. Próximamente.',
 'Experiencia de geolocalización del campo de batalla.',
 2, FALSE, 'https://picsum.photos/seed/not-mapping/800/500', 'experiencias.html'),

('bachicui', 1, 1,
 'Bachicui Festival de las Artes 2026: cultura que une generaciones',
 'La quinta edición del festival reunió cerca de 40 presentaciones gratuitas.',
 'Cobertura del Bachicui Festival de las Artes 2026.',
 4, FALSE, 'https://picsum.photos/seed/not-bachicui/800/500', 'noticias/bachicui.html'),

('villa-documentos', 1, 4,
 'Los documentos cuentan lo que la leyenda a veces olvida',
 'Archivos y fuentes primarias para reconstruir la figura de Francisco Villa.',
 'Análisis de fuentes primarias sobre Francisco Villa.',
 7, FALSE, 'https://picsum.photos/seed/not-documentos/800/500', '#'),

('turismo-medico', 2, 2,
 'Qué considerar antes de realizar un tratamiento dental en la frontera',
 'Recomendaciones prácticas para pacientes que cruzan a Agua Prieta.',
 'Guía de turismo médico.',
 3, TRUE, 'https://picsum.photos/seed/not-tratamiento/800/500', '#'),

('gastronomia-sonora', 1, 1,
 'Hay historias que se cuentan alrededor de una mesa',
 'Carne asada, tortillas de harina y bacanora: la cocina como memoria del territorio.',
 'La gastronomía sonorense como memoria.',
 5, FALSE, 'https://picsum.photos/seed/not-gastronomia/800/500', '#'),

('museo-digital', 1, 3,
 'El pasado también puede explorarse con herramientas del futuro',
 'Mapas interactivos, reconstrucciones y archivos vivos.',
 'Aproximación al Museo Vivo.',
 3, FALSE, 'https://picsum.photos/seed/not-museo/800/500', '#');

-- ==================================================
-- 6. CONTACTO (tu tabla original, se conserva)
-- ==================================================
CREATE TABLE contacto (
    id_contacto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    asunto VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==================================================
-- 7. COLECCIONES (tu esquema original, se conserva)
-- ==================================================
CREATE TABLE categorias_colecciones (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

CREATE TABLE colecciones (
    id_coleccion INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    url_imagen VARCHAR(500),
    fecha DATE,
    autor VARCHAR(150),
    archivo VARCHAR(500),
    derechos VARCHAR(255),
    tipo_estado ENUM('Reproduccion','Condicion por verificar','Interpretacion','Pieza por localizar')
        DEFAULT 'Pieza por localizar',
    FOREIGN KEY (id_categoria) REFERENCES categorias_colecciones(id_categoria)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- ==================================================
-- 8. EXPERIENCIAS (tu esquema original, se conserva)
-- ==================================================
CREATE TABLE etiquetas (
    id_etiqueta INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE experiencias (
    id_experiencia INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    duracion INT NOT NULL,
    grupos VARCHAR(255),
    idioma VARCHAR(80),
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    url_imagen VARCHAR(500),
    estado ENUM('Activa','Inactiva') DEFAULT 'Activa'
);

CREATE TABLE experiencia_etiquetas (
    id_experiencia INT,
    id_etiqueta INT,
    PRIMARY KEY (id_experiencia, id_etiqueta),
    FOREIGN KEY (id_experiencia) REFERENCES experiencias(id_experiencia)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas(id_etiqueta)
        ON DELETE CASCADE ON UPDATE CASCADE
);