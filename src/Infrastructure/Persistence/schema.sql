CREATE DATABASE IF NOT EXISTS corte2;
USE corte2;

-- Tabla de tipos de documento
CREATE TABLE IF NOT EXISTS TIPO_DOCUMENTO (
    id_tipo_documento VARCHAR(50) PRIMARY KEY,
    documento VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de personas (reemplaza usuarios con más campos)
CREATE TABLE IF NOT EXISTS PERSONA (
    id_persona VARCHAR(50) PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    id_tipo_doc_identidad VARCHAR(50) NOT NULL,
    num_doc_identidad VARCHAR(50) UNIQUE NOT NULL,
    numero_celular VARCHAR(20),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    correo_electronico VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    token VARCHAR(6) UNIQUE,
    confirmed BOOLEAN DEFAULT FALSE,
    ultimo_acceso DATETIME,
    intentos_fallidos INT DEFAULT 0,
    bloqueado_hasta DATETIME,
    INDEX idx_tipo_doc (id_tipo_doc_identidad),
    INDEX idx_email (correo_electronico),
    INDEX idx_token (token),
    FOREIGN KEY (id_tipo_doc_identidad) REFERENCES TIPO_DOCUMENTO(id_tipo_documento)
);

-- Tabla de tipos de rol
CREATE TABLE IF NOT EXISTS TIPO_ROL (
    id_rol VARCHAR(50) PRIMARY KEY,
    nombre_rol VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de facultades
CREATE TABLE IF NOT EXISTS FACULTAD (
    id_facultad VARCHAR(50) PRIMARY KEY,
    nombre_facultad VARCHAR(200) NOT NULL,
    codigo_facultad VARCHAR(20) NOT NULL
);

-- Tabla de niveles de formación
CREATE TABLE IF NOT EXISTS NIVEL_FORMACION (
    id_nivel VARCHAR(50) PRIMARY KEY,
    nombre_nivel VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Tabla de programas académicos
CREATE TABLE IF NOT EXISTS PROGRAMA_ACADEMICO (
    id_programa VARCHAR(50) PRIMARY KEY,
    nombre_programa VARCHAR(200) NOT NULL,
    id_nivel_formacion VARCHAR(50) NOT NULL,
    estado VARCHAR(20) DEFAULT 'activo',
    id_facultad VARCHAR(50) NOT NULL,
    INDEX idx_nivel (id_nivel_formacion),
    INDEX idx_facultad (id_facultad),
    FOREIGN KEY (id_nivel_formacion) REFERENCES NIVEL_FORMACION(id_nivel),
    FOREIGN KEY (id_facultad) REFERENCES FACULTAD(id_facultad)
);

-- Tabla de opciones de grado
CREATE TABLE IF NOT EXISTS OPCION_GRADO (
    id_opcion_grado VARCHAR(50) PRIMARY KEY,
    nombre_opcion_grado VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado VARCHAR(20) DEFAULT 'activo',
    tipo_modalidad VARCHAR(50),
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de relación opción de grado - nivel de formación
CREATE TABLE IF NOT EXISTS opcion_grado_formacion (
    id_opcion_grado_formacion VARCHAR(50) PRIMARY KEY,
    id_opcion_grado VARCHAR(50) NOT NULL,
    id_nivel_formacion VARCHAR(50) NOT NULL,
    INDEX idx_opcion (id_opcion_grado),
    INDEX idx_nivel (id_nivel_formacion),
    FOREIGN KEY (id_opcion_grado) REFERENCES OPCION_GRADO(id_opcion_grado),
    FOREIGN KEY (id_nivel_formacion) REFERENCES NIVEL_FORMACION(id_nivel)
);

-- Tabla de empresas
CREATE TABLE IF NOT EXISTS EMPRESA (
    id_empresa VARCHAR(50) PRIMARY KEY,
    nit_empresa VARCHAR(50) NOT NULL,
    nombre_empresa VARCHAR(200) NOT NULL,
    direccion VARCHAR(200),
    email VARCHAR(100),
    telefono VARCHAR(20),
    estado VARCHAR(20) DEFAULT 'activo'
);

-- Tabla de estados de trabajo de grado
CREATE TABLE IF NOT EXISTS ESTADO_TG (
    id_estado_tg VARCHAR(50) PRIMARY KEY,
    nombre_estado VARCHAR(100) NOT NULL,
    descripcion TEXT,
    orden INT NOT NULL
);

-- Tabla de trabajos de grado (proyectos mejorados)
CREATE TABLE IF NOT EXISTS TRABAJO_GRADO (
    id_trabajo_grado VARCHAR(50) PRIMARY KEY,
    titulo_trabajo VARCHAR(500) NOT NULL,
    fecha_fin_estima DATE,
    fecha_inicio DATE NOT NULL,
    resumen TEXT,
    id_opcion_grado VARCHAR(50) NOT NULL,
    id_estado_actual VARCHAR(50) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_empresa_practica VARCHAR(50),
    id_programa_academico VARCHAR(50) NOT NULL,
    INDEX idx_opcion (id_opcion_grado),
    INDEX idx_estado (id_estado_actual),
    INDEX idx_empresa (id_empresa_practica),
    INDEX idx_programa (id_programa_academico),
    FOREIGN KEY (id_opcion_grado) REFERENCES OPCION_GRADO(id_opcion_grado),
    FOREIGN KEY (id_estado_actual) REFERENCES ESTADO_TG(id_estado_tg),
    FOREIGN KEY (id_empresa_practica) REFERENCES EMPRESA(id_empresa),
    FOREIGN KEY (id_programa_academico) REFERENCES PROGRAMA_ACADEMICO(id_programa)
);

-- Tabla de actores (personas relacionadas con trabajos de grado)
CREATE TABLE IF NOT EXISTS ACTORES (
    id_actor VARCHAR(50) PRIMARY KEY,
    id_persona VARCHAR(50) NOT NULL,
    id_trabajo_grado VARCHAR(50) NOT NULL,
    id_tipo_rol VARCHAR(50) NOT NULL,
    fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_retiro DATETIME,
    estado VARCHAR(20) DEFAULT 'activo',
    observaciones TEXT,
    INDEX idx_persona (id_persona),
    INDEX idx_trabajo (id_trabajo_grado),
    INDEX idx_rol (id_tipo_rol),
    FOREIGN KEY (id_persona) REFERENCES PERSONA(id_persona),
    FOREIGN KEY (id_trabajo_grado) REFERENCES TRABAJO_GRADO(id_trabajo_grado),
    FOREIGN KEY (id_tipo_rol) REFERENCES TIPO_ROL(id_rol)
);

-- Tabla de acciones de seguimiento
CREATE TABLE IF NOT EXISTS accion_seg (
    id_accion VARCHAR(50) PRIMARY KEY,
    tipo_accion VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Tabla de seguimiento de trabajos de grado (HISTORIAL DE ITERACIONES)
CREATE TABLE IF NOT EXISTS SEGUIMIENTO_TG (
    id_seguimiento VARCHAR(50) PRIMARY KEY,
    id_trabajo_grado VARCHAR(50) NOT NULL,
    id_actor VARCHAR(50) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_accion VARCHAR(50) NOT NULL,
    resumen TEXT,
    id_estado_anterior VARCHAR(50),
    id_estado_nuevo VARCHAR(50),
    numero_oficio VARCHAR(50),
    fecha_oficio DATE,
    nombre_documento VARCHAR(200),
    tipo_documento VARCHAR(50),
    archivo LONGBLOB,
    calificacion DECIMAL(3,2),
    distincion VARCHAR(100),
    fecha DATE,
    numero_resolucion VARCHAR(50),
    INDEX idx_trabajo (id_trabajo_grado),
    INDEX idx_actor (id_actor),
    INDEX idx_accion (id_accion),
    INDEX idx_estado_anterior (id_estado_anterior),
    INDEX idx_estado_nuevo (id_estado_nuevo),
    FOREIGN KEY (id_trabajo_grado) REFERENCES TRABAJO_GRADO(id_trabajo_grado),
    FOREIGN KEY (id_actor) REFERENCES ACTORES(id_actor),
    FOREIGN KEY (id_accion) REFERENCES accion_seg(id_accion),
    FOREIGN KEY (id_estado_anterior) REFERENCES ESTADO_TG(id_estado_tg),
    FOREIGN KEY (id_estado_nuevo) REFERENCES ESTADO_TG(id_estado_tg)
);

-- Tabla de distinciones
CREATE TABLE IF NOT EXISTS DISTINCIONES (
    id_distincion VARCHAR(50) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla de distinciones de trabajos de grado
CREATE TABLE IF NOT EXISTS DISTINCION_TG (
    id_distincion_tg VARCHAR(50) PRIMARY KEY,
    calificacion DECIMAL(3,2) NOT NULL,
    fecha DATE NOT NULL,
    numero_resolucion VARCHAR(50) NOT NULL,
    id_distincion VARCHAR(50) NOT NULL,
    id_trabajo_grado VARCHAR(50) NOT NULL,
    id_seguimiento VARCHAR(50) NOT NULL,
    INDEX idx_distincion (id_distincion),
    INDEX idx_trabajo (id_trabajo_grado),
    INDEX idx_seguimiento (id_seguimiento),
    FOREIGN KEY (id_distincion) REFERENCES DISTINCIONES(id_distincion),
    FOREIGN KEY (id_trabajo_grado) REFERENCES TRABAJO_GRADO(id_trabajo_grado),
    FOREIGN KEY (id_seguimiento) REFERENCES SEGUIMIENTO_TG(id_seguimiento)
);

-- Tabla de sesiones (mantener compatibilidad)
CREATE TABLE IF NOT EXISTS sesiones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id VARCHAR(50) NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    expira_en DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES PERSONA(id_persona)
);

-- ============================================
-- DATOS INICIALES
-- ============================================

-- Tipos de documento
INSERT INTO TIPO_DOCUMENTO (id_tipo_documento, documento) VALUES
('TD001', 'Cédula de Ciudadanía'),
('TD002', 'Cédula de Extranjería'),
('TD003', 'Pasaporte'),
('TD004', 'Tarjeta de Identidad');

-- Tipos de rol
INSERT INTO TIPO_ROL (id_rol, nombre_rol, descripcion) VALUES
('ROL001', 'Estudiante', 'Estudiante que desarrolla el trabajo de grado'),
('ROL002', 'Director', 'Docente director del trabajo de grado'),
('ROL003', 'Co-director', 'Docente co-director del trabajo de grado'),
('ROL004', 'Jurado', 'Miembro del jurado evaluador'),
('ROL005', 'Administrador', 'Administrador del sistema');

-- Estados de trabajo de grado
INSERT INTO ESTADO_TG (id_estado_tg, nombre_estado, descripcion, orden) VALUES
('EST001', 'Propuesta', 'Proyecto en etapa de propuesta', 1),
('EST002', 'En Progreso', 'Trabajo de grado en desarrollo', 2),
('EST003', 'En Revisión', 'Documento en revisión por el director', 3),
('EST004', 'Correcciones', 'Requiere correcciones por parte del estudiante', 4),
('EST005', 'Aprobado', 'Trabajo de grado aprobado', 5),
('EST006', 'Rechazado', 'Trabajo de grado rechazado', 6),
('EST007', 'Sustentación', 'Listo para sustentación', 7),
('EST008', 'Calificado', 'Trabajo calificado y finalizado', 8);

-- Acciones de seguimiento
INSERT INTO accion_seg (id_accion, tipo_accion, descripcion) VALUES
('ACC001', 'Creación', 'Creación del trabajo de grado'),
('ACC002', 'Actualización', 'Actualización de información'),
('ACC003', 'Revisión', 'Revisión del documento'),
('ACC004', 'Corrección', 'Solicitud de correcciones'),
('ACC005', 'Aprobación', 'Aprobación del trabajo'),
('ACC006', 'Rechazo', 'Rechazo del trabajo'),
('ACC007', 'Asignación', 'Asignación de director o jurado'),
('ACC008', 'Sustentación', 'Programación de sustentación'),
('ACC009', 'Calificación', 'Registro de calificación'),
('ACC010', 'Cambio de Estado', 'Cambio de estado del trabajo');

-- Niveles de formación
INSERT INTO NIVEL_FORMACION (id_nivel, nombre_nivel, descripcion) VALUES
('NF001', 'Pregrado', 'Nivel de pregrado'),
('NF002', 'Especialización', 'Nivel de especialización'),
('NF003', 'Maestría', 'Nivel de maestría'),
('NF004', 'Doctorado', 'Nivel de doctorado');

-- Facultades
INSERT INTO FACULTAD (id_facultad, nombre_facultad, codigo_facultad) VALUES
('FAC001', 'Facultad de Ingeniería', 'FING'),
('FAC002', 'Facultad de Ciencias', 'FACI'),
('FAC003', 'Facultad de Administración', 'FADM');

-- Programas académicos
INSERT INTO PROGRAMA_ACADEMICO (id_programa, nombre_programa, id_nivel_formacion, estado, id_facultad) VALUES
('PROG001', 'Ingeniería de Sistemas', 'NF001', 'activo', 'FAC001'),
('PROG002', 'Ingeniería Industrial', 'NF001', 'activo', 'FAC001'),
('PROG003', 'Administración de Empresas', 'NF001', 'activo', 'FAC003');

-- Opciones de grado
INSERT INTO OPCION_GRADO (id_opcion_grado, nombre_opcion_grado, descripcion, estado, tipo_modalidad) VALUES
('OPG001', 'Trabajo de Grado', 'Modalidad de trabajo de grado tradicional', 'activo', 'Investigación'),
('OPG002', 'Práctica Profesional', 'Modalidad de práctica profesional', 'activo', 'Práctica'),
('OPG003', 'Monografía', 'Modalidad de monografía', 'activo', 'Investigación');

-- Relación opción de grado - nivel de formación
INSERT INTO opcion_grado_formacion (id_opcion_grado_formacion, id_opcion_grado, id_nivel_formacion) VALUES
('OGF001', 'OPG001', 'NF001'),
('OGF002', 'OPG002', 'NF001'),
('OGF003', 'OPG003', 'NF001');

-- Distinciones
INSERT INTO DISTINCIONES (id_distincion, nombre) VALUES
('DIS001', 'Meritorio'),
('DIS002', 'Laudatorio'),
('DIS003', 'Summa Cum Laude');

-- Personas de ejemplo (mantener compatibilidad con sistema anterior)
INSERT INTO PERSONA (id_persona, nombres, apellidos, id_tipo_doc_identidad, num_doc_identidad, numero_celular, correo_electronico, password, confirmed) VALUES
('PERS001', 'Admin', 'Sistema', 'TD001', '1234567890', '3001234567', 'admin@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE),
('PERS002', 'Juan', 'Pérez', 'TD001', '1234567891', '3001234568', 'juan.perez@universidad.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE),
('PERS003', 'María', 'García', 'TD001', '1234567892', '3001234569', 'maria.garcia@estudiante.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', TRUE);
