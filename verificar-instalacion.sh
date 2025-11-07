#!/bin/bash

echo "🔍 Verificando instalación de Docker..."
echo ""

# Verificar Docker
if ! command -v docker &> /dev/null; then
    echo "❌ Docker no está instalado"
    exit 1
else
    echo "✅ Docker está instalado: $(docker --version)"
fi

# Verificar Docker Compose
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose no está instalado"
    exit 1
else
    echo "✅ Docker Compose está instalado: $(docker-compose --version)"
fi

echo ""
echo "🔍 Verificando contenedor MySQL..."
echo ""

# Verificar si el contenedor está corriendo
if docker ps | grep -q corte2_mysql; then
    echo "✅ Contenedor corte2_mysql está corriendo"
else
    echo "❌ Contenedor corte2_mysql NO está corriendo"
    echo "   Ejecuta: docker-compose up -d"
    exit 1
fi

echo ""
echo "🔍 Verificando base de datos..."
echo ""

# Verificar base de datos
if docker exec corte2_mysql mysql -uroot -proot -e "SHOW DATABASES;" 2>/dev/null | grep -q corte2; then
    echo "✅ Base de datos 'corte2' existe"
else
    echo "❌ Base de datos 'corte2' NO existe"
    exit 1
fi

echo ""
echo "🔍 Verificando tablas..."
echo ""

# Contar tablas
TABLES=$(docker exec corte2_mysql mysql -uroot -proot -e "USE corte2; SHOW TABLES;" 2>/dev/null | wc -l)

if [ "$TABLES" -gt 1 ]; then
    echo "✅ Se encontraron $((TABLES-1)) tablas"
else
    echo "❌ No se encontraron tablas"
    echo "   Ejecuta el schema manualmente"
    exit 1
fi

echo ""
echo "🔍 Verificando usuarios de ejemplo..."
echo ""

# Verificar usuarios
USERS=$(docker exec corte2_mysql mysql -uroot -proot -e "USE corte2; SELECT COUNT(*) FROM PERSONA;" 2>/dev/null | tail -n 1)

if [ "$USERS" -gt 0 ]; then
    echo "✅ Se encontraron $USERS usuarios en la tabla PERSONA"
else
    echo "⚠️  No se encontraron usuarios (esto puede ser normal si no se ejecutaron los INSERT)"
fi

echo ""
echo "🎉 ¡Todo parece estar correcto!"
echo ""
echo "Puedes acceder a MySQL con:"
echo "  docker exec -it corte2_mysql mysql -uroot -proot"
echo ""
echo "O ver las tablas con:"
echo "  docker exec -it corte2_mysql mysql -uroot -proot -e 'USE corte2; SHOW TABLES;'"

