# Sistema de Gestión Escolar

Aplicación web desarrollada con **Laravel (PHP)**, **Inertia.js** y **Vue 3**, utilizando **Tailwind CSS** para el diseño de la interfaz y **MySQL** como sistema de gestión de bases de datos.

## Requisitos previos

Antes de instalar el proyecto, asegúrate de tener instaladas las siguientes herramientas:

- **XAMPP:** versión 3.3 o compatible, con PHP 8.4.
- **Composer:** gestor de dependencias de PHP.
- **Node.js:** versión 26.13.0.
- **npm:** versión 11.20.0.
- **Git:** para clonar el repositorio.

> Es recomendable utilizar las mismas versiones indicadas para evitar posibles incompatibilidades.

## 1. Clonar el repositorio

Abre una terminal y ejecuta el siguiente comando:

```bash
git clone https://github.com/uvdevelop26/sistema-colegio.git
```

Luego, ingresa a la carpeta del proyecto:

```bash
cd sistema-colegio
```

## 2. Instalar las dependencias de PHP

Ejecuta el siguiente comando para instalar las dependencias del proyecto:

```bash
composer install
```

## 3. Instalar las dependencias de JavaScript

Ejecuta:

```bash
npm install
```

Esto instalará las dependencias necesarias para trabajar con Vue 3, Inertia.js, Vite y los demás paquetes del frontend.

## 4. Configurar las variables de entorno

Crea una copia del archivo de configuración `.env.example` y renómbrala como `.env`.

Ejecuta:

```bash
copy .env.example .env
```

> Este comando está pensado para ejecutarse en Windows. En Linux o macOS puedes utilizar `cp .env.example .env`.

## 5. Configurar la base de datos

1. Abre el panel de control de XAMPP.
2. Inicia el servicio **MySQL**.
3. Ingresa a phpMyAdmin desde tu navegador: http://localhost/phpmyadmin
4. Crea una nueva base de datos con el nombre que prefieras.

Luego, abre el archivo `.env` y configura los siguientes parámetros según los datos de tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=root
DB_PASSWORD=
```

> Si tu servidor MySQL utiliza una contraseña, debes especificarla en `DB_PASSWORD`.

## 6. Generar la clave de la aplicación

Ejecuta:

```bash
php artisan key:generate
```

Este comando generará automáticamente la clave de seguridad de Laravel en el archivo `.env`.

## 7. Ejecutar las migraciones y los seeders

Para crear las tablas de la base de datos y cargar los datos iniciales del sistema, ejecuta:

```bash
php artisan migrate:fresh --seed
```

Este comando realiza dos operaciones:

- **migrate:fresh:** elimina las tablas existentes y vuelve a ejecutar todas las migraciones.
- **--seed:** ejecuta los seeders para insertar los datos iniciales del sistema.

> **Importante:** Este comando elimina todas las tablas y los datos existentes de la base de datos seleccionada. Utilízalo únicamente cuando estés configurando el proyecto desde cero.

## 8. Ejecutar el proyecto

Para iniciar correctamente la aplicación, necesitas abrir dos terminales dentro de la carpeta del proyecto.

**Terminal 1: iniciar el servidor de desarrollo del frontend**

```bash
npm run dev
```

Este comando inicia Vite y permite compilar los recursos de Vue y CSS durante el desarrollo.

**Terminal 2: iniciar el servidor de Laravel**

```bash
php artisan serve
```

Una vez iniciados ambos servidores, abre el siguiente enlace en tu navegador:

http://127.0.0.1:8000

¡Listo! Ya puedes utilizar el sistema.

---

## Comandos adicionales

Si realizas cambios en las migraciones y necesitas reconstruir la base de datos junto con los datos iniciales:

```bash
php artisan migrate:fresh --seed
```

Para generar una versión optimizada de los recursos frontend:

```bash
npm run build
```

## Tecnologías utilizadas

- **Backend:** Laravel.
- **Frontend:** Vue 3.
- **Integración frontend/backend:** Inertia.js.
- **Estilos:** Tailwind CSS.
- **Compilación de recursos:** Vite.
- **Base de datos:** MySQL.
- **Gestor de dependencias PHP:** Composer.
- **Gestor de dependencias JavaScript:** npm.

---

**Desarrollado con Laravel + Inertia.js + Vue 3.**