# Moodie

Aplicación web para gestionar cursos, estudiantes (identificados por cédula de 10 dígitos) e inscripciones. Está hecha en PHP 8.4 con patrón MVC, PostgreSQL 18 (PDO) y JavaScript puro.

## Estructura

```text
moodie/
├── config/database.php          # Conexión PDO a PostgreSQL
├── controllers/                 # Validación de peticiones y respuestas JSON
├── database/
│   ├── schema.sql               # Tablas y datos de prueba
│   └── migrate_cedula.sql       # Migración si ya tenías estudiante_id como INT
├── models/                      # Consultas SQL con sentencias preparadas
└── public/
    ├── api.php                  # Punto de entrada REST (?accion= o PATH_INFO)
    ├── index.php                # Interfaz HTML
    └── assets/                  # CSS y JS separados
```

## Variables de entorno

Copia `.env.example` a `.env` y coloca los datos de tu servidor PostgreSQL:

```bash
cp .env.example .env
```

```ini
DB_HOST=10.0.2.47
DB_PORT=5432
DB_NAME=moodie_db
DB_USER=moodie_user
DB_PASS=tu_clave
```

También puedes usar `config/config.local.php` o variables de entorno del sistema.

## Base de datos

Crea la base y carga el esquema inicial:

```bash
psql -h 10.0.2.47 -U moodie_user -d moodie_db -f database/schema.sql
```

Si ya tenías la versión anterior con `estudiante_id` numérico, ejecuta:

```bash
psql -h 10.0.2.47 -U moodie_user -d moodie_db -f database/migrate_cedula.sql
```

## Prueba local

Con PHP 8.4+ y `pdo_pgsql` habilitado:

```bash
php -S localhost:8000 -t public
```

Abre `http://localhost:8000` en el navegador.

## Despliegue con Nginx + PHP 8.4-FPM (Debian)

```nginx
server {
    listen 80;
    server_name moodie.example.com;

    root /var/www/moodie/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
