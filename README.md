# Módulo 10 - Seguridad Web con PHP

## Datos de la participante

- **Nombre:** Yendali Viridiana Fajardo Zavala
- **Correo electrónico:** yendi1621@gmail.com
- **Diplomado:** Desarrollo y Optimización de Sitios Web
- **Institución:** DGTIC - UNAM

## Descripción

Repositorio destinado a las prácticas y ejercicios del Módulo 10: Seguridad Web con PHP, del Diplomado Desarrollo y Optimización de Sitios Web.

## Ambiente de trabajo

- Docker Desktop
- Docker Compose
- PHP 8.5.13
- PostgreSQL 18.7
- Composer 2.11.2
- PsySh 0.12.24
- Mailpit
- DBeaver Community Edition
- Visual Studio Code
- Git y GitHub

## Configuración del ambiente

### 1. Configurar las variables de entorno

Crear el archivo `.env` a partir de `.env.example`:

```bash
cp .env.example .env
```

Configurar las credenciales de PostgreSQL en el archivo `.env`.

### 2. Levantar los contenedores

```bash
docker compose up -d
```

### 3. Instalar las dependencias

```bash
docker exec webserver composer install
```

### 4. Verificar los servicios

| Servicio           | Dirección                        |
| ------------------ | -------------------------------- |
| Servidor web       | http://localhost                 |
| Información de PHP | http://localhost/public/info.php |
| Mailpit            | http://localhost:8025            |
| PostgreSQL         | localhost:5432                   |

La base de datos `modulo10` debe crearse desde DBeaver o PostgreSQL.

### 5. Consola interactiva de PHP

```bash
docker exec -it webserver php -a
```

### 6. Consola PsySh

```bash
docker exec -it webserver ./vendor/bin/psysh
```

## Consideraciones técnicas y de seguridad

- Se configuró la plataforma `linux/amd64` para ejecutar la imagen del servidor web en macOS con Apple Silicon.
- Las credenciales de PostgreSQL se almacenan en un archivo `.env`, excluido del control de versiones.
- El archivo `.env.example` contiene la plantilla de las variables de entorno.
- El directorio `vendor/` se encuentra excluido mediante `.gitignore`.
- El archivo `info.php` se utiliza exclusivamente para pruebas locales y no debe exponerse en producción.

## Control de versiones

Las prácticas y ejercicios del módulo se desarrollarán en la rama `develop`.
