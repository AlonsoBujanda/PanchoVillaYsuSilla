
-- ==================================================
-- CREACION DE LA BASE DE DATOS
-- ==================================================

CREATE DATABASE AP_Turismo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE AP_Turismo;


-- ==================================================
-- 1. TABLA CONTACTO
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
-- 2. TABLAS DE NOTICIAS
-- ==================================================

-- Blogs o fuentes de noticias
CREATE TABLE blogs (
    id_blog INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    url VARCHAR(255)
);

-- Categorias de noticias
CREATE TABLE categorias_noticias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Noticias
CREATE TABLE noticias (
    id_noticia INT AUTO_INCREMENT PRIMARY KEY,
    id_blog INT,
    id_categoria INT,
    titulo VARCHAR(200) NOT NULL,
    resumen VARCHAR(300),
    contenido LONGTEXT NOT NULL,
    minutos_lectura INT DEFAULT 1,
    patrocinada BOOLEAN DEFAULT FALSE,
    url_imagen VARCHAR(500),
    fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Borrador', 'Publicada', 'Archivada')
        DEFAULT 'Borrador',

    FOREIGN KEY (id_blog)
        REFERENCES blogs(id_blog)
        ON DELETE SET NULL ON UPDATE CASCADE,

    FOREIGN KEY (id_categoria)
        REFERENCES categorias_noticias(id_categoria)
        ON DELETE SET NULL ON UPDATE CASCADE
);


-- ==================================================
-- 3. TABLAS DE COLECCIONES
-- ==================================================

-- Categorias de colecciones
CREATE TABLE categorias_colecciones (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Colecciones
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

    tipo_estado ENUM(
        'Reproduccion',
        'Condicion por verificar',
        'Interpretacion',
        'Pieza por localizar'
    ) DEFAULT 'Pieza por localizar',

    FOREIGN KEY (id_categoria)
        REFERENCES categorias_colecciones(id_categoria)
        ON DELETE SET NULL ON UPDATE CASCADE
);


-- ==================================================
-- 4. TABLAS DE EXPERIENCIAS
-- ==================================================

-- Etiquetas
CREATE TABLE etiquetas (
    id_etiqueta INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE
);

-- Experiencias
CREATE TABLE experiencias (
    id_experiencia INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    duracion INT NOT NULL,
    grupos VARCHAR(255),
    idioma VARCHAR(80),
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    url_imagen VARCHAR(500),
    estado ENUM('Activa', 'Inactiva')
        DEFAULT 'Activa'
);

-- Relacion entre experiencias y etiquetas
CREATE TABLE experiencia_etiquetas (
    id_experiencia INT,
    id_etiqueta INT,

    PRIMARY KEY (id_experiencia, id_etiqueta),

    FOREIGN KEY (id_experiencia)
        REFERENCES experiencias(id_experiencia)
        ON DELETE CASCADE ON UPDATE CASCADE,

    FOREIGN KEY (id_etiqueta)
        REFERENCES etiquetas(id_etiqueta)
        ON DELETE CASCADE ON UPDATE CASCADE
);


-- ==================================================
-- 5. TABLAS DE USUARIOS Y ROLES
-- ==================================================

-- Roles
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255)
);

-- Usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',

    FOREIGN KEY (id_rol)
        REFERENCES roles(id_rol)
        ON DELETE RESTRICT ON UPDATE CASCADE
);


-- ==================================================
-- 6. INSERTAR ROLES INICIALES
-- ==================================================

INSERT INTO roles (nombre, descripcion) VALUES
('Administrador',
 'Tiene acceso completo al sistema.'),

('Editor',
 'Puede crear, modificar y publicar contenido.'),

('Colaborador',
 'Puede registrar y proponer contenido, sin administrar usuarios ni configuraciones.');


-- ==================================================
-- FIN DE LA BASE DE DATOS
-- ==================================================
