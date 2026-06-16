# Sistema de Gestión de Equipos Biomédicos

## Descripción

Sistema web desarrollado para la gestión y mantenimiento de equipos biomédicos.

Tecnologías utilizadas:

- PHP 8.1
- Laravel
- PostgreSQL
- Stored Procedures
- MVC
- Repository Pattern
- DTO
- Bootstrap 5
- APIs Externas

---

## Arquitectura

MVC + Service + Repository

app

├── DTOs

├── Controllers

├── Services

├── Repositories

├── Models

---

## Base de datos

Tablas:

- equipos

- mantenimientos

Stored Procedures:

- sp_insert_equipo

- sp_update_equipo

- sp_delete_equipo

- sp_insert_mantenimiento

Funciones:

- fn_listar_equipos

---

## Instalación

1.

Clonar proyecto

```bash

git clone URL

```

2.

Instalar dependencias

```bash

composer install

```

3.

Copiar archivo .env

```bash

cp .env.example .env

```

4.

Configurar PostgreSQL

```env

DB_CONNECTION=pgsql

DB_HOST=127.0.0.1

DB_PORT=5432

DB_DATABASE=hospital_biomedico

DB_USERNAME=postgres

DB_PASSWORD=xxxx

```

5.

Ejecutar servidor

```bash

php artisan serve

```

---

## Rutas

### Blade

```text

/equipos

/mantenimientos

```

### APIs

```text

/api/equipos

/api/mantenimientos

/api/api-externa/equipos

/api/api-externa/mantenimientos

```

---

## APIs Externas

### Inventario

GET

https://jsonplaceholder.typicode.com/users

Mapeo:

name -> nombre

email -> codigo

company.name -> area


### CMMS

GET

https://jsonplaceholder.typicode.com/posts

Mapeo:

title -> tipo

body -> descripcion

userId -> tecnico

---

## Evidencias

Ver carpeta:

docs/evidencias
