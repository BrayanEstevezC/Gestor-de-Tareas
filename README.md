# Gestor de Tareas

Aplicación web para la gestión y organización de tareas, desarrollada como prueba técnica utilizando **Laravel 13**, **Vue 3** y **MySQL**.

El sistema permite administrar tareas personales, consultar estadísticas, aplicar filtros y mantener los datos asociados a la cuenta de cada usuario.

## Tecnologías utilizadas

### Backend
- PHP 8.3+
- Laravel 13
- Laravel Sanctum para autenticación
- MySQL
- Eloquent ORM
- API REST

### Frontend
- Vue 3 (Composition API y `<script setup>`)
- Vite
- Vue Router
- Axios
- Tailwind CSS 4
- Lucide Vue Next
- SweetAlert2

## Funcionalidades

### Gestión de tareas
- Crear, consultar, editar y eliminar tareas.
- Título obligatorio y descripción opcional.
- Prioridades: baja, media y alta.
- Estados: pendiente y completada.
- Fecha límite opcional.
- Cambio rápido del estado de una tarea.

### Búsqueda y organización
- Búsqueda por título y descripción.
- Filtros por estado y prioridad.
- Combinación de filtros.
- Ordenamiento de tareas.
- Paginación de resultados.
- Estadísticas de tareas totales, pendientes y vencidas.

### Autenticación
- Registro de usuarios.
- Inicio y cierre de sesión.
- Autenticación mediante Laravel Sanctum.
- Protección de rutas privadas.
- Asociación de tareas con el usuario autenticado para que cada usuario consulte y administre únicamente sus propias tareas.

### Experiencia de usuario
- Interfaz adaptable y organizada.
- Indicadores de carga y mensajes de respuesta.
- Confirmación antes de eliminar tareas.
- Notificaciones mediante SweetAlert2.
- Validaciones y manejo de errores de la API.

## Arquitectura del proyecto

Se implementó una arquitectura desacoplada mediante una **API REST en Laravel** y una aplicación independiente en **Vue 3**.

```text
task-manager/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   └── Models/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   │   └── api.php
│   └── ...
│
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── router/
│   │   ├── services/
│   │   ├── views/
│   │   ├── App.vue
│   │   └── main.js
│   └── ...
│
└── README.md
```

### Decisiones técnicas

- **Laravel:** se utiliza para desarrollar la API, gestionar las reglas de negocio, validar las solicitudes y administrar la persistencia de datos mediante Eloquent.
- **Vue 3:** permite construir una interfaz reactiva utilizando Composition API y componentes reutilizables.
- **Axios:** centraliza la comunicación HTTP entre el frontend y el backend.
- **Vue Router:** administra la navegación y la protección de las rutas.
- **Sanctum:** permite gestionar la autenticación basada en sesiones para la aplicación SPA.
- **MySQL:** almacena usuarios y tareas, manteniendo la relación entre ambos mediante claves foráneas.
- **Tailwind CSS:** facilita la construcción de una interfaz consistente y adaptable.

## Requisitos previos

Antes de instalar el proyecto, asegúrate de contar con:

- PHP 8.3 o superior.
- Composer.
- Node.js y npm.
- MySQL o MariaDB.
- Git.

## Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/BrayanEstevezC/Gestor-de-Tareas.git
cd Gestor-de-Tareas
```

### 2. Configurar el backend

Ingresar a la carpeta del backend:

```bash
cd backend
```

Instalar dependencias:

```bash
composer install
```

Crear el archivo de entorno:

```bash
cp .env.example .env
```

En Windows también puedes copiarlo manualmente o ejecutar:

```powershell
Copy-Item .env.example .env
```

Generar la clave de aplicación:

```bash
php artisan key:generate
```

### 3. Configurar la base de datos

Crear una base de datos en MySQL, por ejemplo:

```sql
CREATE DATABASE task_manager;
```

Configurar las siguientes variables en el archivo `.env`:

```env
APP_NAME=TaskManager
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_DOMAIN=localhost

SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
```

Ajustar las credenciales de MySQL según la configuración de cada equipo.

Ejecutar las migraciones:

```bash
php artisan migrate
```

Si el proyecto incluye datos de prueba configurados en sus seeders, pueden ejecutarse con:

```bash
php artisan db:seed
```

### 4. Iniciar el backend

Desde la carpeta `backend`:

```bash
php artisan serve --port=8001
```

La API estará disponible en:

```text
http://localhost:8001/api
```

### 5. Configurar el frontend

Abrir una terminal nueva y entrar a la carpeta del frontend:

```bash
cd frontend
```

Instalar dependencias:

```bash
npm install
```

### 6. Iniciar el frontend

```bash
npm run dev
```

La aplicación estará disponible en:

```text
http://localhost:5173
```

**Importante:** mantener ejecutándose ambas terminales: una para Laravel y otra para Vite.

## Flujo de autenticación

La aplicación utiliza Laravel Sanctum con autenticación basada en cookies y sesiones.

1. El usuario se registra o inicia sesión desde Vue.
2. El frontend obtiene la cookie CSRF de Sanctum.
3. Axios envía las solicitudes incluyendo las credenciales necesarias.
4. Laravel valida la sesión del usuario.
5. Las rutas protegidas permiten acceder únicamente a usuarios autenticados.
6. Las tareas se consultan y administran de acuerdo con el usuario propietario.

## Endpoints principales

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/register` | Registrar usuario |
| POST | `/api/login` | Iniciar sesión |
| GET | `/api/user` | Consultar usuario autenticado |
| POST | `/api/logout` | Cerrar sesión |
| GET | `/api/tasks` | Consultar tareas |
| POST | `/api/tasks` | Crear tarea |
| GET | `/api/tasks/{id}` | Consultar una tarea |
| PUT/PATCH | `/api/tasks/{id}` | Actualizar tarea |
| DELETE | `/api/tasks/{id}` | Eliminar tarea |
| PATCH | `/api/tasks/{id}/status` | Cambiar estado |
| GET | `/api/tasks/stats` | Consultar estadísticas |

## Mejoras futuras

Con más tiempo, se podrían implementar las siguientes mejoras:

- Incorporar pruebas automatizadas unitarias y de integración para backend y frontend.
- Implementar validaciones mediante Form Requests y estandarizar las respuestas con API Resources.
- Agregar recuperación de contraseña y verificación de correo electrónico.
- Incorporar roles y permisos de usuario.
- Mejorar la experiencia de usuario con notificaciones en tiempo real.
- Implementar pruebas de accesibilidad y optimización del rendimiento.
- Agregar documentación interactiva de la API mediante Swagger/OpenAPI.
- Incorporar integración continua (CI/CD).

## Autor

Desarrollado como parte de una prueba técnica para evaluar conocimientos de desarrollo web Full Stack utilizando Laravel y Vue 3.
