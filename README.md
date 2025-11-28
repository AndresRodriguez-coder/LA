# Sistema de Gestión de PQRSF (Consola PHP)

Este proyecto es una implementación educativa de un sistema de gestión de Peticiones, Quejas, Reclamos, Sugerencias y Felicitaciones (PQRSF) utilizando **PHP Puro** y **SQLite** en consola.

## Características
- **Base de Datos**: SQLite (sin servidor externo).
- **Autenticación**: Login y Registro de usuarios.
- **CRUD Completo**: Gestión de PQRSF con estados, prioridades y asignaciones.
- **Generación de PDF**: Motor propio `SimplePDF` (sin librerías externas) para exportar reportes reales.
- **Simulaciones**: IA para análisis de sentimiento y notificaciones.

## Requisitos Previos
1. Tener instalado PHP (versión 7.4 o superior).
2. Asegurarse de que la extensión `pdo_sqlite` está habilitada en `php.ini`.
   - En Windows, descomenta la línea: `;extension=pdo_sqlite` quitando el `;`.

## Paso a Paso para Ejecutar

### 1. Configuración Inicial
Abre tu terminal en la carpeta del proyecto (`pqrsf_console_app`) y ejecuta el script de instalación. Esto creará el archivo `database.sqlite` y las tablas necesarias.

```bash
php setup.php
```

### 2. Iniciar la Aplicación
Ejecuta el archivo principal para entrar al menú de consola:

```bash
php main.php
```

### 3. Primeros Pasos en la App
Una vez dentro de la aplicación:

1.  **Generar Datos (Recomendado)**:
    - Selecciona la opción `3` ("Generar Datos de Prueba").
    - Esto creará 10 usuarios y 10 PQRSF de ejemplo automáticamente.

2.  **Iniciar Sesión**:
    - Selecciona la opción `1`.
    - Usa las credenciales de administrador:
      - **Email**: `admin@example.com`
      - **Password**: `password`

3.  **Probar Funcionalidades**:
    - **Listar**: Opción `2` para ver las solicitudes.
    - **Crear**: Opción `1` para registrar una nueva PQRSF.
    - **PDF**: Opción `4` para generar un reporte PDF real de una solicitud. Te pedirá el ID (puedes ver los IDs en la opción de Listar). El archivo PDF se guardará en la carpeta raíz del proyecto.

## Estructura del Proyecto
- `main.php`: Punto de entrada.
- `setup.php`: Script de instalación de BD.
- `src/`:
  - `App.php`: Lógica principal y menús.
  - `Database.php`: Conexión SQLite.
  - `User.php` / `PQRSF.php`: Modelos de datos.
  - `SimplePDF.php`: Motor de generación de PDFs (Pure PHP).
