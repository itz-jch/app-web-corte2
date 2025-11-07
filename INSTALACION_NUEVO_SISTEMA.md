# Sistema de Gestión de Proyectos de Grado - Guía de Instalación

## 📋 Descripción

Este sistema permite gestionar trabajos de grado universitarios con un sistema completo de seguimiento e iteraciones. Incluye:

- **Gestión de Trabajos de Grado**: Crear, ver y gestionar trabajos de grado
- **Sistema de Seguimiento**: Historial completo de iteraciones, cambios de estado, documentos, etc.
- **Actores del Proyecto**: Estudiantes, directores, co-directores, jurados
- **Estados del Trabajo**: Propuesta, En Progreso, En Revisión, Correcciones, Aprobado, Rechazado, etc.
- **Documentos y Oficios**: Adjuntar documentos, registrar oficios y resoluciones
- **Calificaciones y Distinciones**: Registrar calificaciones y distinciones

## 🚀 Instalación

### 1. Base de Datos

Ejecuta el script SQL para crear todas las tablas:

```bash
mysql -u root -p < src/Infrastructure/Persistence/schema.sql
```

O importa el archivo desde phpMyAdmin o tu cliente MySQL preferido.

### 2. Configuración

Asegúrate de que el archivo `config/database.php` tenga las credenciales correctas:

```php
return [
    'host' => 'localhost',
    'database' => 'corte2',
    'username' => 'root',
    'password' => 'tu_password',
    'charset' => 'utf8mb4'
];
```

### 3. Dependencias

Si usas Composer, instala las dependencias:

```bash
composer install
```

## 📖 Uso del Sistema

### Acceso Inicial

El sistema viene con usuarios de ejemplo pre-cargados:

- **Admin**: 
  - Email: `admin@sistema.com`
  - Password: `password` (hash incluido en schema)
  
- **Docente**: 
  - Email: `juan.perez@universidad.edu`
  - Password: `password`

- **Estudiante**: 
  - Email: `maria.garcia@estudiante.edu`
  - Password: `password`

### Crear un Trabajo de Grado

1. Inicia sesión como estudiante
2. Ve a "Trabajos de Grado" → "Nuevo Trabajo de Grado"
3. Completa el formulario:
   - Título del trabajo
   - Programa académico
   - Opción de grado
   - Fecha de inicio
   - Resumen (opcional)
   - Director (opcional)
4. El trabajo se creará con estado "Propuesta"

### Agregar Seguimiento/Iteración

1. Ve a "Trabajos de Grado" → Selecciona un trabajo
2. Haz clic en "Agregar Seguimiento"
3. Completa el formulario:
   - **Acción**: Tipo de acción (Creación, Actualización, Revisión, etc.)
   - **Cambiar Estado**: Si quieres cambiar el estado del trabajo
   - **Resumen**: Descripción de la iteración
   - **Documento Adjunto**: Si hay documentos relacionados
   - **Oficio/Resolución**: Si aplica
   - **Calificación**: Si el trabajo fue calificado
4. El seguimiento se agregará al historial

### Ver Historial de Seguimiento

En la página de detalle del trabajo de grado, verás:

- Timeline completo de todas las iteraciones
- Cambios de estado
- Documentos adjuntos
- Calificaciones y distinciones
- Personas que realizaron cada acción

## 🗂️ Estructura de Tablas

### Tablas Principales

- **PERSONA**: Información de personas (estudiantes, docentes, admin)
- **TRABAJO_GRADO**: Trabajos de grado
- **ACTORES**: Relación entre personas y trabajos de grado (con roles)
- **SEGUIMIENTO_TG**: Historial de iteraciones y seguimientos
- **ESTADO_TG**: Estados posibles del trabajo
- **OPCION_GRADO**: Opciones de grado disponibles
- **PROGRAMA_ACADEMICO**: Programas académicos

### Estados del Trabajo

1. **Propuesta** - Trabajo en etapa de propuesta
2. **En Progreso** - Trabajo en desarrollo
3. **En Revisión** - Documento en revisión
4. **Correcciones** - Requiere correcciones
5. **Aprobado** - Trabajo aprobado
6. **Rechazado** - Trabajo rechazado
7. **Sustentación** - Listo para sustentación
8. **Calificado** - Trabajo calificado y finalizado

### Roles de Actores

- **ROL001**: Estudiante
- **ROL002**: Director
- **ROL003**: Co-director
- **ROL004**: Jurado
- **ROL005**: Administrador

## 🔧 Funcionalidades Clave

### Sistema de Seguimiento

El sistema permite registrar:
- Cambios de estado
- Documentos adjuntos
- Oficios y resoluciones
- Calificaciones
- Distinciones
- Observaciones y resúmenes

### Permisos

- **Estudiantes**: Pueden crear trabajos y agregar seguimientos a sus trabajos
- **Directores**: Pueden agregar seguimientos y cambiar estados
- **Administradores**: Acceso completo al sistema

## 📝 Notas Importantes

1. **IDs**: El sistema usa IDs alfanuméricos (ej: TG1234567890123) en lugar de IDs numéricos
2. **Roles**: Los roles se determinan desde la tabla ACTORES, no desde un campo directo en PERSONA
3. **Estados**: Los estados tienen un orden predefinido para facilitar el flujo del trabajo
4. **Documentos**: Los documentos se almacenan como BLOB en la base de datos

## 🐛 Solución de Problemas

### Error de conexión a la base de datos

Verifica que:
- MySQL esté corriendo
- Las credenciales en `config/database.php` sean correctas
- La base de datos `corte2` exista

### Usuario no puede autenticarse

- Verifica que el usuario exista en la tabla PERSONA
- Asegúrate de que el campo `confirmed` sea TRUE
- Verifica que el password esté correctamente hasheado

### No se pueden crear trabajos de grado

- Verifica que existan programas académicos y opciones de grado en la BD
- Asegúrate de que el usuario tenga el rol de estudiante

## 📞 Soporte

Para más información, consulta la documentación del código o contacta al administrador del sistema.

