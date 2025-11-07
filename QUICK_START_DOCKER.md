# ⚡ Quick Start - Docker

## 🚀 Inicio Rápido (3 pasos)

### 1. Levantar MySQL
```bash
docker-compose up -d
```

### 2. Verificar que funciona
```bash
docker ps
```

### 3. Verificar base de datos
```bash
docker exec -it corte2_mysql mysql -uroot -proot -e "SHOW DATABASES;"
```

## ✅ Comandos Esenciales

```bash
# Levantar contenedor
docker-compose up -d

# Ver logs
docker-compose logs mysql

# Detener contenedor
docker-compose down

# Reiniciar desde cero
docker-compose down -v
docker-compose up -d

# Acceder a MySQL
docker exec -it corte2_mysql mysql -uroot -proot

# Ver tablas
docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SHOW TABLES;"
```

## 🔑 Credenciales

- **Host:** localhost
- **Puerto:** 3306
- **Usuario:** root
- **Password:** root
- **Base de datos:** corte2

## 👤 Usuarios de ejemplo

- **Admin:** admin@sistema.com / password
- **Docente:** juan.perez@universidad.edu / password
- **Estudiante:** maria.garcia@estudiante.edu / password

---

📖 Para más detalles, ver `INSTALACION_DOCKER_PASO_A_PASO.md`

