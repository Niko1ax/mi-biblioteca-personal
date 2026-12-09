<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).



# Mi Biblioteca Personal

## Segundo Trabajo Práctico Integrador

**Alumno:** Nicolás Armento  
**Institución:** Escuela Da Vinci  
**Materia:** Producción Web  

---

## Descripción del proyecto

Mi Biblioteca Personal es una aplicación web monolítica
desarrollada con Laravel que permite a los usuarios
administrar su colección personal de libros, realizar
un seguimiento de sus lecturas y establecer objetivos
mensuales y anuales.

La aplicación implementa la arquitectura MVC y utiliza
Eloquent ORM para la persistencia de datos, Blade para
la generación de vistas y SQLite como motor de base
de datos.

## Tecnologías utilizadas

- PHP 8.5
- Laravel 13
- Laravel Herd
- Composer
- SQLite
- Eloquent ORM
- Blade
- HTML5
- CSS3
- JavaScript
- Bootstrap Icons

## Funcionalidades

### Autenticación

- Registro de usuarios.
- Inicio y cierre de sesión.
- Protección de rutas privadas.
- Aislamiento de información entre usuarios.

### Gestión de libros

- Alta, consulta, modificación y eliminación.
- Clasificación mediante géneros literarios.
- Búsqueda por título y autor.
- Filtros por género, estado y puntuación.
- Paginación de resultados.
- Registro de reseñas personales.
- Puntuación de libros leídos.
- Registro automático de fechas de lectura.

### Dashboard

- Cantidad total de libros.
- Libros leídos, pendientes y en lectura.
- Puntuación promedio.
- Géneros más frecuentes.
- Últimos libros agregados.
- Últimos libros leídos.
- Objetivos activos y progreso.

### Objetivos de lectura

- Creación de objetivos mensuales y anuales.
- Consulta, modificación y eliminación.
- Cálculo automático del progreso.
- Cantidad de libros leídos y restantes.
- Porcentaje de cumplimiento.
- Estados activo, cumplido, vencido y programado.

### Historial de actividad

- Registro automático de libros agregados.
- Registro de modificaciones y eliminaciones.
- Registro de cambios de estado y puntuación.
- Registro de exportaciones CSV.
- Consulta exclusiva del historial personal.

### Exportación

- Exportación de la biblioteca personal a CSV.
- Compatibilidad con Excel.
- Almacenamiento privado de archivos.
- Registro mediante el sistema de logging de Laravel.
- Manejo de errores de exportación.

## Arquitectura

El proyecto utiliza la arquitectura MVC de Laravel.

### Modelos

- User
- Book
- Genre
- ReadingGoal
- ActivityLog

### Controladores

- AuthController
- DashboardController
- BookController
- ReadingGoalController
- ActivityLogController
- BookExportController

### Servicios

- DashboardService
- ReadingGoalService
- BookExportService

### Políticas de autorización

- BookPolicy
- ReadingGoalPolicy

### Observers

- BookObserver

El Observer permite registrar automáticamente las
operaciones realizadas sobre los libros.

## Base de datos

La aplicación utiliza SQLite, autorizado por el docente
como alternativa a MySQL.

La estructura se genera mediante las migraciones de
Laravel y los géneros literarios se cargan mediante
seeders.

Tablas principales:

- users
- genres
- books
- reading_goals
- activity_logs

## Requisitos de instalación

- Laravel Herd.
- PHP compatible con las dependencias del proyecto.
- Composer.
- Git, si se instala desde un repositorio.

## Instalación

1. Descargar o clonar el proyecto dentro del directorio
   administrado por Laravel Herd.

2. Abrir una terminal en la raíz del proyecto.

3. Instalar las dependencias de PHP:

   composer install

4. Crear el archivo de configuración:

   Copy-Item .env.example .env

5. Generar la clave de aplicación:

   php artisan key:generate

6. Crear la base de datos SQLite, si no existe:

   New-Item -ItemType File database/database.sqlite

7. Ejecutar las migraciones y seeders:

   php artisan migrate --seed

8. Limpiar la caché:

   php artisan optimize:clear

9. Iniciar Laravel Herd y acceder a:

   http://mi-biblioteca-personal.test

## Seguridad

La aplicación incorpora:

- Autenticación mediante sesiones.
- Middleware de autenticación.
- Policies de autorización.
- Validaciones mediante Form Requests.
- Protección CSRF.
- Contraseñas almacenadas mediante hashing.
- Escape de contenido mediante Blade.
- Almacenamiento privado de archivos exportados.

## Autor

Nicolás Armento

Segundo Trabajo Práctico Integrador - 2026.