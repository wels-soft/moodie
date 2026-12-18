# Moodie — Sistema de Gestión de Cursos

Sistema de Gestión de Cursos desarrollado en **PHP 8.4+** bajo arquitectura **MVC estricta**, con **HTML, CSS y JavaScript totalmente separados** y conexión a **PostgreSQL 18** mediante **PDO (`pdo_pgsql`)**.

## Estructura del proyecto

```text
moodie/
├── config/
│   └── database.php
├── controllers/
│   ├── BaseController.php
│   ├── CursoController.php
│   ├── EstudianteController.php
│   └── InscripcionController.php
├── database/
│   └── schema.sql
├── models/
│   ├── Curso.php
│   ├── Estudiante.php
│   └── Inscripcion.php
├── public/
│   ├── api.php
│   ├── index.php
│   └── assets/
│       ├── css/styles.css
│       └── js/app.js
├── .env.example
├── .gitignore
└── README.md
```

## 1. Base de datos (PostgreSQL 18)

Crea el usuario y la base de datos en PostgreSQL y luego ejecuta `database/schema.sql`:

```bash
sudo -u postgres psql -c "CREATE USER moodie_user WITH PASSWORD 'tu_clave';"
sudo -u postgres psql -c "CREATE DATABASE moodie_db OWNER moodie_user;"
psql -h 10.0.2.47 -U moodie_user -d moodie_db -f database/schema.sql
```

## 2. Configuración de credenciales

Copia `.env.example` a `.env` y ajusta las credenciales de PostgreSQL:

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

Alternativamente, puedes crear `config/config.local.php` retornando un arreglo asociativo con las mismas claves (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).

## 3. Prueba local

Asegúrate de tener habilitada la extensión `pdo_pgsql` en PHP 8.4+ y ejecuta el servidor embebido apuntando a `public/`:

```bash
php -S localhost:8000 -t public
```

Luego abre `http://localhost:8000` en tu navegador.

## 4. Despliegue en Debian con Nginx + PHP 8.4-FPM

Ejemplo de bloque `server` para Nginx (`/etc/nginx/sites-available/moodie`):

```nginx
server {
    listen 80;
    server_name moodie.example.com;

    root /var/www/moodie/public;
    index index.php index.html;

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

Recuerda instalar `php8.4-fpm` y `php8.4-pgsql`, habilitar el sitio y recargar Nginx:

```bash
sudo apt install -y php8.4-fpm php8.4-pgsql nginx
sudo ln -s /etc/nginx/sites-available/moodie /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```
