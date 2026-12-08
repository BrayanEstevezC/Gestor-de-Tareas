# Gestor de Tareas (To-Do App) — Laravel + Vue 3

Aplicación web de gestión de tareas desarrollada con **Laravel** en el backend y **Vue 3 (Composition API)** en el frontend, enfocada en una experiencia reactiva, validación robusta de datos, filtros combinables y código desacoplado.

---

## Tabla de Contenidos

- [Características Principales](#-características-principales)
- [Stack Tecnológico](#-stack-tecnológico)
- [Arquitectura y Decisiones Técnicas](#-arquitectura-y-decisiones-técnicas)
- [Requisitos Previos](#-requisitos-previos)
- [Instalación y Ejecución en Local (Laragon)](#-instalación-y-ejecución-en-local-laragon)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Mejoras Futuras](#-mejoras-futuras)

---

## Características Principales

- **CRUD Completo:** Creación, edición, cambio rápido de estado (`pendiente` / `completada`) y eliminación segura con confirmación/opción de deshacer (*undo*).
- **Validación Estricta:** Rechazo de títulos vacíos o compuestos únicamente por espacios en blanco, validación de fechas límite y prioridades (`baja`, `media`, `alta`), reflejando mensajes claros desde Laravel.
- **Filtros Combinables y Ordenamiento:** Filtrado simultáneo por estado, prioridad y texto de búsqueda (en título y descripción), además de ordenamiento dinámico ascendente/descendente por fecha de creación, fecha límite o prioridad.
- **Indicadores en Tiempo Real:** Contadores visibles del total de tareas, tareas pendientes y tareas vencidas (`due_date` pasada y estado `pendiente`).
- **UX y Sincronización:** Estados de carga (*loading*), estados vacíos (*empty states*) y bloqueo de envíos duplicados durante peticiones HTTP.

---

## Stack Tecnológico

- **Backend:** PHP 8.2+ / Laravel 11
- **Frontend:** Vue 3 (`<script setup>` / Composition API), Vite, Tailwind CSS
- **Base de Datos:** MySQL 8.0 / MariaDB
- **Entorno Local:** Laragon

---

## Arquitectura y Decisiones Técnicas

### 1. Arquitectura Desacoplada: API REST (Laravel) + SPA / Componentes Reactivos (Vue 3)
Se optó por una arquitectura basada en **API RESTful** consumida desde **Vue 3** mediante Axios:
- **Separación de responsabilidades:** El backend se encarga exclusivamente de la lógica de negocio, persistencia, validación y serialización JSON, mientras que el frontend gestiona la reactividad de la interfaz y el estado local sin recargas de página.
- **Mantenibilidad:** Facilita escalar el cliente web o conectar futuros clientes (como una app móvil) reutilizando los mismos endpoints.

### 2. Decisiones en el Backend (Laravel)
- **Modelado e Índices (`database/migrations`):** Se definieron índices compuestos/individuales en `status`, `priority` y `due_date` para optimizar las consultas de filtrado combinable y el cálculo de tareas vencidas.
- **Query Scopes en Eloquent (`app/Models/Task.php`):** Se encapsuló la lógica de filtrado (`scopeFilter`) y ordenamiento (`scopeSortBy`) dentro del modelo para mantener el controlador limpio, legible y reutilizable.
- **Validación con Form Requests (`app/Http/Requests`):** Se delegó la validación y sanitización (incluyendo `trim` para evitar títulos con solo espacios en blanco) a clases `StoreTaskRequest` y `UpdateTaskRequest`, garantizando respuestas HTTP `422` consistentes.
- **API Resources (`app/Http/Resources/TaskResource.php`):** Estandariza el contrato JSON entregado al frontend (incluyendo banderas calculadas como `is_overdue`).

### 3. Decisiones en el Frontend (Vue 3)
- **Composition API y Modularidad:** Uso estricto de `<script setup>` dividiendo la UI en componentes pequeños y cohesivos (`TaskForm`, `TaskFilters`, `TaskList`, `TaskItem`, `TaskStats`).
- **Capa de Datos con Composables / Pinia:** Se extrajo la comunicación con la API y el manejo de estados (`loading`, `submitting`, `errors`) fuera de los componentes visuales para evitar lógica duplicada.
- **Reactividad:** Uso de `watch` con *debounce* en el buscador de texto para evitar saturar el servidor con peticiones innecesarias mientras el usuario escribe, y `computed` para derivar indicadores y estados de interfaz.

---

## Requisitos Previos

- **Laragon** (con PHP >= 8.2, Composer, MySQL/MariaDB y Node.js >= 18).
- **Git** instalado.

---

## Instalación y Ejecución en Local (Laragon)

1. **Clonar el repositorio dentro de la carpeta `www` de Laragon:**
