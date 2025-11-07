# 🐳 Instalación con Docker - Guía Completa Paso a Paso

## 📋 Requisitos Previos

- Docker instalado y funcionando
- Docker Compose instalado

---

## 🚀 PASO 1: Verificar que Docker funciona

Abre tu terminal (PowerShell en Windows, Terminal en Linux/Mac) y ejecuta:

```bash
docker --version
```

Deberías ver algo como: `Docker version 24.0.0` o similar.

Si no tienes Docker instalado, descárgalo de: https://www.docker.com/products/docker-desktop

---

## 🔧 PASO 2: Navegar a la carpeta del proyecto

```bash
cd /ruta/a/tu/proyecto/app-web-corte2
```

O si estás en WSL:

```bash
cd ~/develop/university/5-sem/app-web/app-web-corte2
```

---

## 🗄️ PASO 3: Verificar el archivo docker-compose.yml

Ya creé el archivo `docker-compose.yml` en la raíz del proyecto. Verifica que existe:

```bash
ls -la docker-compose.yml
```

O en Windows:

```bash
dir docker-compose.yml
```

---

## 🛑 PASO 4: Detener MySQL local (si lo tienes)

Si tienes MySQL instalado localmente y corriendo en el puerto 3306, necesitas detenerlo:

**En Windows:**
```bash
net stop MySQL80
```

**En Linux:**
```bash
sudo service mysql stop
```

**En Mac:**
```bash
brew services stop mysql
```

**O verifica qué está usando el puerto 3306:**
```bash
# Windows
netstat -ano | findstr :3306

# Linux/Mac
sudo lsof -i :3306
```

---

## 🚀 PASO 5: Levantar el contenedor MySQL con Docker

Ejecuta este comando desde la raíz del proyecto:

```bash
docker-compose up -d
```

**¿Qué hace este comando?**
- `docker-compose up`: Levanta los servicios definidos en docker-compose.yml
- `-d`: Lo ejecuta en segundo plano (detached mode)

**Primera vez:** Docker descargará la imagen de MySQL 8.0 (puede tardar unos minutos).

Deberías ver algo como:
```
Creating corte2_mysql ... done
```

---

## ⏳ PASO 6: Esperar a que MySQL esté listo

Espera unos 10-15 segundos para que MySQL se inicie completamente. Puedes ver los logs:

```bash
docker-compose logs mysql
```

Cuando veas un mensaje como `ready for connections`, MySQL está listo.

---

## ✅ PASO 7: Verificar que el contenedor está corriendo

```bash
docker ps
```

Deberías ver algo como:
```
CONTAINER ID   IMAGE       COMMAND                  STATUS         PORTS                    NAMES
abc123def456   mysql:8.0   "docker-entrypoint..."   Up 2 minutes   0.0.0.0:3306->3306/tcp   corte2_mysql
```

---

## 🗃️ PASO 8: Verificar que la base de datos se creó

Ejecuta este comando:

```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "SHOW DATABASES;"
```

Deberías ver `corte2` en la lista.

---

## 📊 PASO 9: Verificar que las tablas se crearon

```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SHOW TABLES;"
```

Deberías ver todas las tablas:
- TIPO_DOCUMENTO
- PERSONA
- TIPO_ROL
- FACULTAD
- NIVEL_FORMACION
- PROGRAMA_ACADEMICO
- OPCION_GRADO
- EMPRESA
- ESTADO_TG
- TRABAJO_GRADO
- ACTORES
- accion_seg
- SEGUIMIENTO_TG
- DISTINCIONES
- DISTINCION_TG

---

## 👥 PASO 10: Verificar usuarios de ejemplo

```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SELECT nombres, apellidos, correo_electronico FROM PERSONA;"
```

Deberías ver:
- Admin Sistema - admin@sistema.com
- Juan Pérez - juan.perez@universidad.edu
- María García - maria.garcia@estudiante.edu

---

## 🎉 PASO 11: ¡Listo! Probar la aplicación

Ahora puedes:

1. **Acceder a tu aplicación PHP** en el navegador
2. **Iniciar sesión** con:
   - Email: `admin@sistema.com`
   - Password: `password`

---

## 🔄 Si el schema NO se ejecutó automáticamente

Si por alguna razón las tablas no se crearon, puedes ejecutarlo manualmente:

### Método 1: Desde fuera del contenedor

```bash
docker exec -i corte2_mysql mysql -uroot -proot < src/Infrastructure/Persistence/schema.sql
```

### Método 2: Desde dentro del contenedor

```bash
# 1. Entrar al contenedor
docker exec -it corte2_mysql bash

# 2. Dentro del contenedor, copiar el schema (si no está)
# El archivo debería estar en /docker-entrypoint-initdb.d/schema.sql

# 3. Ejecutar MySQL
mysql -uroot -proot

# 4. Dentro de MySQL, ejecutar:
source /docker-entrypoint-initdb.d/schema.sql

# O si el archivo está en otro lugar:
source /path/to/schema.sql

# 5. Salir de MySQL
exit

# 6. Salir del contenedor
exit
```

### Método 3: Ejecutar línea por línea

```bash
docker exec -it corte2_mysql mysql -uroot -proot
```

Luego dentro de MySQL, copia y pega el contenido de `schema.sql` línea por línea.

---

## 🛠️ Comandos Útiles

### Ver logs del contenedor
```bash
docker-compose logs mysql
```

### Ver logs en tiempo real
```bash
docker-compose logs -f mysql
```

### Detener el contenedor
```bash
docker-compose down
```

### Detener y eliminar los datos (empezar de cero)
```bash
docker-compose down -v
```

### Reiniciar el contenedor
```bash
docker-compose restart
```

### Acceder a MySQL interactivamente
```bash
docker exec -it corte2_mysql mysql -uroot -proot
```

Luego puedes ejecutar comandos SQL:
```sql
USE corte2;
SHOW TABLES;
SELECT * FROM PERSONA;
```

### Ejecutar un comando SQL específico
```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SELECT COUNT(*) FROM PERSONA;"
```

---

## ❌ Solución de Problemas

### Problema 1: "Puerto 3306 ya está en uso"

**Solución:** Cambia el puerto en `docker-compose.yml`:

```yaml
ports:
  - "3307:3306"  # Cambia 3306 por 3307
```

Y actualiza `config/database.php`:

```php
return [
    'host' => 'localhost',
    'database' => 'corte2',
    'username' => 'root',
    'password' => 'root',
    'port' => 3307,  // Agrega esta línea
    'charset' => 'utf8mb4'
];
```

### Problema 2: "Cannot connect to MySQL"

**Solución:** Espera unos segundos más y verifica que el contenedor esté corriendo:

```bash
docker ps
docker-compose logs mysql
```

### Problema 3: "Access denied for user 'root'"

**Solución:** Verifica las credenciales. El password por defecto en docker-compose.yml es `root`.

### Problema 4: El schema no se ejecutó

**Solución:** Ejecuta el schema manualmente (ver PASO 11 arriba).

### Problema 5: Quiero empezar de cero

**Solución:**
```bash
docker-compose down -v
docker-compose up -d
```

Esto eliminará todos los datos y volverá a ejecutar el schema.

---

## 📝 Notas Importantes

1. **Los datos persisten:** Los datos se guardan en un volumen de Docker. Si detienes el contenedor, los datos no se pierden.

2. **Eliminar datos:** Solo se eliminan si usas `docker-compose down -v`.

3. **El schema se ejecuta automáticamente** solo la primera vez que se crea el contenedor.

4. **Backup:** Para hacer backup de la base de datos:
   ```bash
   docker exec corte2_mysql mysqldump -uroot -proot corte2 > backup.sql
   ```

5. **Restaurar backup:**
   ```bash
   docker exec -i corte2_mysql mysql -uroot -proot corte2 < backup.sql
   ```

---

## ✅ Checklist Final

- [ ] Docker está instalado y funcionando
- [ ] El archivo `docker-compose.yml` existe
- [ ] MySQL local está detenido (si lo tienes)
- [ ] El contenedor `corte2_mysql` está corriendo
- [ ] La base de datos `corte2` existe
- [ ] Las tablas están creadas
- [ ] Los usuarios de ejemplo existen
- [ ] Puedo conectarme desde la aplicación PHP

---

¡Listo! Ahora tu base de datos está configurada y lista para usar. 🎉

