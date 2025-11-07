# 🐳 Instalación con Docker - Paso a Paso

## Prerrequisitos
- Docker instalado
- Docker Compose instalado

## Paso 1: Verificar Docker

Abre una terminal y verifica que Docker esté funcionando:

```bash
docker --version
docker-compose --version
```

## Paso 2: Configurar el archivo de base de datos

Edita el archivo `config/database.php` y asegúrate de que tenga estas credenciales (que coinciden con docker-compose.yml):

```php
return [
    'host' => 'localhost',
    'database' => 'corte2',
    'username' => 'root',
    'password' => 'root',
    'charset' => 'utf8mb4'
];
```

## Paso 3: Detener contenedores MySQL existentes (si los hay)

Si ya tienes MySQL corriendo en el puerto 3306, detén los contenedores:

```bash
docker ps
# Busca contenedores MySQL y deténlos si es necesario
docker stop <nombre_del_contenedor>
```

O detén todos los contenedores:

```bash
docker-compose down
```

## Paso 4: Levantar el contenedor MySQL

Desde la raíz del proyecto, ejecuta:

```bash
docker-compose up -d
```

Esto hará:
- Descargar la imagen de MySQL 8.0 (si no la tienes)
- Crear un contenedor llamado `corte2_mysql`
- Crear automáticamente la base de datos `corte2`
- Ejecutar el script `schema.sql` automáticamente al iniciar

## Paso 5: Verificar que el contenedor esté corriendo

```bash
docker ps
```

Deberías ver el contenedor `corte2_mysql` corriendo.

## Paso 6: Verificar que la base de datos se creó correctamente

### Opción A: Desde dentro del contenedor

```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "SHOW DATABASES;"
```

Deberías ver `corte2` en la lista.

### Opción B: Verificar las tablas

```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SHOW TABLES;"
```

Deberías ver todas las tablas creadas:
- TIPO_DOCUMENTO
- PERSONA
- TIPO_ROL
- FACULTAD
- etc.

## Paso 7: Verificar datos iniciales

```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SELECT * FROM PERSONA;"
```

Deberías ver los usuarios de ejemplo.

## ✅ Listo!

Ahora tu base de datos está lista. Puedes:

1. **Iniciar sesión** con:
   - Email: `admin@sistema.com`
   - Password: `password`

2. **Acceder a la aplicación** en tu navegador

## Comandos útiles

### Ver logs del contenedor
```bash
docker-compose logs mysql
```

### Detener el contenedor
```bash
docker-compose down
```

### Detener y eliminar los datos
```bash
docker-compose down -v
```

### Reiniciar el contenedor
```bash
docker-compose restart
```

### Acceder a MySQL desde el contenedor
```bash
docker exec -it corte2_mysql mysql -uroot -proot
```

### Ejecutar comandos SQL directamente
```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SELECT * FROM TRABAJO_GRADO;"
```

## Solución de problemas

### Error: Puerto 3306 ya está en uso

Si tienes MySQL corriendo localmente, detén el servicio:

**Windows:**
```bash
net stop MySQL80
```

**Linux/Mac:**
```bash
sudo service mysql stop
```

O cambia el puerto en `docker-compose.yml`:
```yaml
ports:
  - "3307:3306"  # Usa el puerto 3307 en lugar de 3306
```

Y actualiza `config/database.php`:
```php
'host' => 'localhost',
'port' => 3307,  // Agrega esta línea
```

### Error: El schema no se ejecutó

Si el schema no se ejecutó automáticamente, puedes ejecutarlo manualmente:

```bash
docker exec -i corte2_mysql mysql -uroot -proot < src/Infrastructure/Persistence/schema.sql
```

O desde dentro del contenedor:

```bash
docker exec -it corte2_mysql mysql -uroot -proot
```

Luego dentro de MySQL:
```sql
source /docker-entrypoint-initdb.d/schema.sql
```

### Reiniciar desde cero

Si quieres empezar de nuevo con una base de datos limpia:

```bash
docker-compose down -v
docker-compose up -d
```

Esto eliminará todos los datos y volverá a ejecutar el schema.

## Notas importantes

- Los datos se guardan en un volumen de Docker llamado `mysql_data`
- Si eliminas el contenedor sin el flag `-v`, los datos se mantienen
- El schema se ejecuta automáticamente solo la primera vez que se crea el contenedor
- Para volver a ejecutar el schema, necesitas eliminar el volumen: `docker-compose down -v`

