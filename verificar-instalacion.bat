@echo off
echo 🔍 Verificando instalacion de Docker...
echo.

REM Verificar Docker
docker --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Docker no esta instalado
    exit /b 1
) else (
    echo ✅ Docker esta instalado
    docker --version
)

REM Verificar Docker Compose
docker-compose --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Docker Compose no esta instalado
    exit /b 1
) else (
    echo ✅ Docker Compose esta instalado
    docker-compose --version
)

echo.
echo 🔍 Verificando contenedor MySQL...
echo.

REM Verificar si el contenedor está corriendo
docker ps | findstr corte2_mysql >nul 2>&1
if errorlevel 1 (
    echo ❌ Contenedor corte2_mysql NO esta corriendo
    echo    Ejecuta: docker-compose up -d
    exit /b 1
) else (
    echo ✅ Contenedor corte2_mysql esta corriendo
)

echo.
echo 🔍 Verificando base de datos...
echo.

REM Verificar base de datos
docker exec corte2_mysql mysql -uroot -proot -e "SHOW DATABASES;" 2>nul | findstr corte2 >nul 2>&1
if errorlevel 1 (
    echo ❌ Base de datos 'corte2' NO existe
    exit /b 1
) else (
    echo ✅ Base de datos 'corte2' existe
)

echo.
echo 🔍 Verificando tablas...
echo.

REM Verificar tablas
docker exec corte2_mysql mysql -uroot -proot -e "USE corte2; SHOW TABLES;" 2>nul | findstr /V "Tables_in" >nul 2>&1
if errorlevel 1 (
    echo ❌ No se encontraron tablas
    echo    Ejecuta el schema manualmente
    exit /b 1
) else (
    echo ✅ Se encontraron tablas en la base de datos
)

echo.
echo 🎉 ¡Todo parece estar correcto!
echo.
echo Puedes acceder a MySQL con:
echo   docker exec -it corte2_mysql mysql -uroot -proot
echo.
echo O ver las tablas con:
echo   docker exec -it corte2_mysql mysql -uroot -proot -e "USE corte2; SHOW TABLES;"

