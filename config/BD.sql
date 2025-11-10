CREATE DATABASE IF NOT EXISTS instituto_ibct_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE instituto_ibct_db;

-- ============================================
-- TABLAS DE USUARIOS Y ROLES
-- ============================================

-- Tabla de roles del sistema
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla principal de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido_paterno VARCHAR(100) NOT NULL,
    apellido_materno VARCHAR(100),
    ci VARCHAR(20) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    celular VARCHAR(20),
    direccion TEXT,
    fecha_nacimiento DATE,
    genero ENUM('M', 'F', 'Otro') DEFAULT 'M',
    foto_perfil VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    estado ENUM('activo', 'inactivo', 'suspendido') DEFAULT 'activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE RESTRICT
);

-- ============================================
-- TABLAS DE ESTRUCTURA ACADÉMICA
-- ============================================

-- Tabla de modalidades (Nivelación, Carrera)
CREATE TABLE modalidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    duracion_meses INT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de carreras
CREATE TABLE carreras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modalidad_id INT NOT NULL,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    duracion_semestres INT NOT NULL,
    creditos_totales INT,
    requisitos TEXT,
    perfil_egreso TEXT,
    campo_laboral TEXT,
    costo_inscripcion DECIMAL(10, 2),
    costo_mensual DECIMAL(10, 2),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (modalidad_id) REFERENCES modalidades(id) ON DELETE RESTRICT
);

-- Tabla de materias/asignaturas
CREATE TABLE materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    creditos INT NOT NULL,
    horas_teoricas INT,
    horas_practicas INT,
    tipo ENUM('obligatoria', 'optativa', 'nivelacion') DEFAULT 'obligatoria',
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de malla curricular (relación carrera-materia)
CREATE TABLE malla_curricular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    carrera_id INT NOT NULL,
    materia_id INT NOT NULL,
    semestre INT NOT NULL,
    es_obligatoria BOOLEAN DEFAULT TRUE,
    orden INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    UNIQUE KEY unique_carrera_materia (carrera_id, materia_id)
);

-- Tabla de prerequisitos
CREATE TABLE prerequisitos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    materia_id INT NOT NULL,
    materia_prerequisito_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_prerequisito_id) REFERENCES materias(id) ON DELETE CASCADE,
    UNIQUE KEY unique_prerequisito (materia_id, materia_prerequisito_id)
);

-- ============================================
-- TABLAS DE GESTIÓN ACADÉMICA
-- ============================================

-- Tabla de periodos académicos (gestiones)
CREATE TABLE periodos_academicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    anio INT NOT NULL,
    tipo ENUM('1/2024', '2/2024', 'verano') NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    fecha_inicio_inscripciones DATE,
    fecha_fin_inscripciones DATE,
    estado ENUM('planificado', 'en_curso', 'finalizado') DEFAULT 'planificado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de grupos/cursos
CREATE TABLE grupos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    materia_id INT NOT NULL,
    periodo_academico_id INT NOT NULL,
    profesor_id INT,
    cupo_maximo INT NOT NULL,
    cupo_actual INT DEFAULT 0,
    aula VARCHAR(50),
    horario TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    modalidad_clase ENUM('presencial', 'virtual', 'hibrida') DEFAULT 'presencial',
    estado ENUM('abierto', 'en_curso', 'finalizado', 'cancelado') DEFAULT 'abierto',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE RESTRICT,
    FOREIGN KEY (periodo_academico_id) REFERENCES periodos_academicos(id) ON DELETE RESTRICT,
    FOREIGN KEY (profesor_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de horarios
CREATE TABLE horarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grupo_id INT NOT NULL,
    dia_semana ENUM('Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo') NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    aula VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE
);

-- ============================================
-- TABLAS DE ESTUDIANTES
-- ============================================

-- Tabla de estudiantes (extiende usuarios)
CREATE TABLE estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNIQUE NOT NULL,
    codigo_estudiante VARCHAR(20) UNIQUE NOT NULL,
    carrera_id INT,
    nivel_actual INT DEFAULT 1,
    estado_academico ENUM('regular', 'irregular', 'egresado', 'retirado') DEFAULT 'regular',
    tipo_estudiante ENUM('nivelacion', 'carrera') NOT NULL,
    promedio_general DECIMAL(4, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id) ON DELETE SET NULL
);

-- Tabla de inscripciones de estudiantes a grupos
CREATE TABLE inscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    grupo_id INT NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('inscrito', 'cursando', 'aprobado', 'reprobado', 'retirado') DEFAULT 'inscrito',
    nota_final DECIMAL(4, 2),
    observaciones TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_inscripcion (estudiante_id, grupo_id)
);

-- ============================================
-- TABLAS DE PROFESORES
-- ============================================

-- Tabla de profesores (extiende usuarios)
CREATE TABLE profesores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNIQUE NOT NULL,
    codigo_profesor VARCHAR(20) UNIQUE NOT NULL,
    especialidad VARCHAR(200),
    grado_academico VARCHAR(100),
    experiencia_anios INT,
    cv_url VARCHAR(255),
    tipo_contrato ENUM('tiempo_completo', 'medio_tiempo', 'hora_clase') DEFAULT 'hora_clase',
    fecha_contratacion DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabla de materias asignadas a profesores
CREATE TABLE profesor_materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    profesor_id INT NOT NULL,
    materia_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (profesor_id) REFERENCES profesores(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    UNIQUE KEY unique_profesor_materia (profesor_id, materia_id)
);

-- ============================================
-- TABLAS DE EVALUACIÓN
-- ============================================

-- Tabla de tipos de evaluación
CREATE TABLE tipos_evaluacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    porcentaje_defecto DECIMAL(5, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de evaluaciones/exámenes
CREATE TABLE evaluaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grupo_id INT NOT NULL,
    tipo_evaluacion_id INT NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha DATE NOT NULL,
    hora_inicio TIME,
    duracion_minutos INT,
    puntaje_maximo DECIMAL(5, 2) NOT NULL,
    porcentaje DECIMAL(5, 2) NOT NULL,
    estado ENUM('programado', 'en_curso', 'finalizado', 'cancelado') DEFAULT 'programado',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE,
    FOREIGN KEY (tipo_evaluacion_id) REFERENCES tipos_evaluacion(id) ON DELETE RESTRICT
);

-- Tabla de notas
CREATE TABLE notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evaluacion_id INT NOT NULL,
    estudiante_id INT NOT NULL,
    puntaje DECIMAL(5, 2),
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (evaluacion_id) REFERENCES evaluaciones(id) ON DELETE CASCADE,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evaluacion_estudiante (evaluacion_id, estudiante_id)
);

-- ============================================
-- TABLAS DE ASISTENCIA
-- ============================================

-- Tabla de asistencias
CREATE TABLE asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grupo_id INT NOT NULL,
    estudiante_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME,
    estado ENUM('presente', 'ausente', 'tardanza', 'justificado') NOT NULL,
    observaciones TEXT,
    registrado_por INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (grupo_id) REFERENCES grupos(id) ON DELETE CASCADE,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
    UNIQUE KEY unique_asistencia (grupo_id, estudiante_id, fecha)
);

-- ============================================
-- TABLAS DE PAGOS Y FINANZAS
-- ============================================

-- Tabla de conceptos de pago
CREATE TABLE conceptos_pago (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    monto_base DECIMAL(10, 2) NOT NULL,
    tipo ENUM('inscripcion', 'mensualidad', 'examen', 'certificado', 'otro') NOT NULL,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de pagos
CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    concepto_pago_id INT NOT NULL,
    periodo_academico_id INT,
    monto DECIMAL(10, 2) NOT NULL,
    fecha_emision DATE NOT NULL,
    fecha_vencimiento DATE,
    fecha_pago DATE,
    metodo_pago ENUM('efectivo', 'transferencia', 'tarjeta', 'cheque') DEFAULT 'efectivo',
    numero_recibo VARCHAR(50) UNIQUE,
    estado ENUM('pendiente', 'pagado', 'vencido', 'anulado') DEFAULT 'pendiente',
    observaciones TEXT,
    registrado_por INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (concepto_pago_id) REFERENCES conceptos_pago(id) ON DELETE RESTRICT,
    FOREIGN KEY (periodo_academico_id) REFERENCES periodos_academicos(id) ON DELETE SET NULL,
    FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL
);
-- ============================================
-- TABLA DE EGRESOS / GASTOS DEL INSTITUTO
-- ============================================
CREATE TABLE egresos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    concepto VARCHAR(255) NOT NULL,
    descripcion TEXT,
    monto DECIMAL(10, 2) NOT NULL,
    fecha DATE NOT NULL,
    categoria ENUM(
        'sueldos', 
        'servicios', 
        'mantenimiento', 
        'materiales', 
        'marketing', 
        'impuestos', 
        'alquiler', 
        'transporte', 
        'otros'
    ) NOT NULL,
    metodo_pago ENUM('efectivo', 'transferencia', 'tarjeta', 'qr') DEFAULT 'efectivo',
    numero_comprobante VARCHAR(50),
    registrado_por INT NOT NULL,  
    proveedor VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE RESTRICT
);


-- ============================================
-- INSERCIÓN DE DATOS INICIALES
-- ============================================

-- Roles del sistema
INSERT INTO roles (nombre, descripcion) VALUES
('Administrador', 'Acceso completo al sistema'),
('Estudiante', 'Estudiante regular o de nivelación'),
('Profesor', 'Docente del instituto'),
('Secretaria', 'Personal administrativo');

-- Modalidades
INSERT INTO modalidades (nombre, descripcion, duracion_meses) VALUES
('Nivelación', 'Cursos de nivelación preuniversitaria', 6),
('Carrera Técnica', 'Carreras técnicas de nivel superior', 24),
('Carrera Profesional', 'Carreras profesionales de nivel licenciatura', 48);

-- Tipos de evaluación
INSERT INTO tipos_evaluacion (nombre, descripcion, porcentaje_defecto) VALUES
('Examen Parcial', 'Evaluación parcial del contenido', 30.00),
('Examen Final', 'Evaluación final de la materia', 40.00),
('Trabajo Práctico', 'Trabajos y prácticas', 15.00),
('Participación', 'Participación en clase', 15.00);

-- Conceptos de pago
INSERT INTO conceptos_pago (nombre, descripcion, monto_base, tipo) VALUES
('Inscripción Nivelación', 'Inscripción a cursos de nivelación', 500.00, 'inscripcion'),
('Inscripción Carrera', 'Inscripción a carrera', 1000.00, 'inscripcion'),
('Mensualidad Nivelación', 'Pago mensual nivelación', 400.00, 'mensualidad'),
('Mensualidad Carrera', 'Pago mensual carrera', 800.00, 'mensualidad'),
('Certificado', 'Emisión de certificado', 50.00, 'certificado');

-- Usuario Administrador por defecto (password: admin123)
INSERT INTO usuarios (rol_id, nombre, apellido_paterno, apellido_materno, ci, email, password, estado) VALUES
(1, 'Admin', 'Sistema', 'Principal', '0000000', 'admin@instituto.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'activo');

-- Carreras de ejemplo
INSERT INTO carreras (modalidad_id, codigo, nombre, descripcion, duracion_semestres, creditos_totales, costo_inscripcion, costo_mensual) VALUES
(2, 'TEC-INF', 'Técnico Superior en Informática', 'Carrera técnica en desarrollo de software', 4, 120, 1000.00, 800.00),
(2, 'TEC-ADM', 'Técnico Superior en Administración', 'Carrera técnica en administración de empresas', 4, 120, 1000.00, 800.00),
(3, 'ING-SIS', 'Ingeniería de Sistemas', 'Carrera profesional en ingeniería de sistemas', 10, 240, 1500.00, 1200.00);

-- Materias de ejemplo para nivelación
INSERT INTO materias (codigo, nombre, descripcion, creditos, horas_teoricas, horas_practicas, tipo) VALUES
('NIV-MAT', 'Matemática Básica', 'Nivelación en matemáticas', 4, 3, 2, 'nivelacion'),
('NIV-FIS', 'Física Básica', 'Nivelación en física', 4, 3, 2, 'nivelacion'),
('NIV-QUI', 'Química Básica', 'Nivelación en química', 4, 3, 2, 'nivelacion'),
('NIV-LEN', 'Lenguaje y Comunicación', 'Nivelación en lenguaje', 3, 3, 0, 'nivelacion');

-- Materias de ejemplo para carrera
INSERT INTO materias (codigo, nombre, descripcion, creditos, horas_teoricas, horas_practicas, tipo) VALUES
('INF-101', 'Introducción a la Programación', 'Fundamentos de programación', 6, 4, 4, 'obligatoria'),
('INF-102', 'Estructura de Datos', 'Estructuras de datos y algoritmos', 6, 4, 4, 'obligatoria'),
('INF-103', 'Base de Datos I', 'Fundamentos de bases de datos', 6, 4, 4, 'obligatoria'),
('MAT-101', 'Cálculo I', 'Cálculo diferencial', 6, 6, 0, 'obligatoria'),
('MAT-102', 'Álgebra Lineal', 'Álgebra lineal y matrices', 6, 6, 0, 'obligatoria');

-- Periodo académico actual
INSERT INTO periodos_academicos (nombre, anio, tipo, fecha_inicio, fecha_fin, fecha_inicio_inscripciones, fecha_fin_inscripciones, estado) VALUES
('Primer Semestre 2024', 2024, '1/2024', '2024-03-01', '2024-07-31', '2024-02-01', '2024-02-28', 'en_curso');

-- Índices adicionales para optimización
CREATE INDEX idx_usuarios_email ON usuarios(email);
CREATE INDEX idx_usuarios_ci ON usuarios(ci);
CREATE INDEX idx_estudiantes_codigo ON estudiantes(codigo_estudiante);
CREATE INDEX idx_profesores_codigo ON profesores(codigo_profesor);
CREATE INDEX idx_inscripciones_estado ON inscripciones(estado);
CREATE INDEX idx_pagos_estado ON pagos(estado);
CREATE INDEX idx_grupos_estado ON grupos(estado);
CREATE INDEX idx_asistencias_fecha ON asistencias(fecha);
CREATE INDEX idx_notas_estudiante ON notas(estudiante_id);