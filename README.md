# Gestión de Tareas - Laravel + Vue 3

Aplicación web full-stack para gestionar tareas con palabras clave reutilizables. Desarrollada con Laravel 12 (backend API REST) y Vue 3 (frontend SPA).

## 📋 Características

- ✅ Crear, listar y gestionar tareas
- ✅ Asignar múltiples palabras clave (keywords) a cada tarea
- ✅ Cambiar estado de tareas: completada ↔ pendiente
- ✅ Gestionar palabras clave reutilizables
- ✅ Relación many-to-many entre tareas y keywords
- ✅ Interfaz moderna con Bootstrap 5
- ✅ Persistencia en base de datos SQLite

## 🛠️ Tecnologías Utilizadas

### Backend
- **Laravel 12** - Framework PHP
- **PHP 8.2+**
- **SQLite** - Base de datos
- **Eloquent ORM** - Para relaciones de base de datos
- **Laravel Sanctum** - Autenticación API

### Frontend
- **Vue 3** - Framework JavaScript
- **Vite 7** - Build tool
- **Composition API** - Con sintaxis `<script setup>`
- **Axios** - Cliente HTTP
- **Bootstrap 5** - Framework CSS

## 📦 Requisitos Previos

Asegúrate de tener instalado:

- **PHP 8.2 o superior**
- **Composer** (gestor de dependencias PHP)
- **Node.js 20 o superior**
- **npm** (gestor de paquetes JavaScript)

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd <NOMBRE_DEL_PROYECTO>
```

### 2. Configurar el Backend (Laravel)

```bash
# Entrar a la carpeta del backend
cd backend

# Instalar dependencias de PHP
composer install

# Copiar archivo de configuración
cp .env.example .env

# Generar key de aplicación
php artisan key:generate

# Crear base de datos SQLite (ya debería existir)
touch database/database.sqlite

# Ejecutar migraciones
php artisan migrate

# Publicar configuración de CORS
php artisan config:publish cors
```

### 3. Configurar el Frontend (Vue 3)

```bash
# Desde la raíz del proyecto, entrar a frontend
cd ../frontend

# Instalar dependencias de Node.js
npm install

# Crear archivo .env para la configuración
# Copiar el contenido del archivo .env existente o crear uno nuevo:
# VITE_API_URL=http://localhost:8000/api
```

**Nota importante:** Si estás en Replit, el archivo `.env` ya está configurado con la URL correcta del backend.

## ▶️ Ejecutar el Proyecto

Necesitas **DOS terminales** abiertas simultáneamente:

### Terminal 1 - Backend (Laravel)

```bash
cd backend
php artisan serve --host=0.0.0.0 --port=8000
```

Deberías ver:
```
INFO  Server running on [http://0.0.0.0:8000]
```

### Terminal 2 - Frontend (Vue)

```bash
cd frontend
npm run dev
```

Deberías ver:
```
VITE v7.1.8  ready in XXX ms
➜  Local:   http://localhost:5000/
```

## 🌐 Acceder a la Aplicación

- **Frontend:** http://localhost:5000
- **Backend API:** http://localhost:8000/api

En Replit, usa el botón de **Preview** que aparece automáticamente.

## 📚 Uso de la Aplicación

### Crear Palabras Clave (Keywords)

1. En el panel derecho "Palabras Clave"
2. Escribe el nombre de la keyword (ej: "Urgente", "Trabajo", "Personal")
3. Haz clic en "Crear Keyword"
4. La keyword aparecerá en la lista y estará disponible para asignar a tareas

### Crear Tareas

1. En el panel izquierdo "Nueva Tarea"
2. Escribe el título de la tarea
3. Selecciona una o más keywords del select múltiple:
   - **Windows/Linux:** Mantén `Ctrl` y haz clic en las keywords que deseas
   - **Mac:** Mantén `Cmd` y haz clic en las keywords que deseas
4. Haz clic en "Crear Tarea"
5. La tarea aparecerá inmediatamente en la lista de abajo

### Cambiar Estado de Tareas

- **Para marcar como completada:** Haz clic en el botón verde "Completar"
- **Para marcar como pendiente:** Haz clic en el botón naranja "Marcar Pendiente"
- El estado cambia instantáneamente y se guarda en la base de datos

### Visualización de Tareas

Cada tarea muestra:
- **Título** (tachado si está completada)
- **Estado:** "Completada" o "Pendiente"
- **Keywords:** Etiquetas azules con las palabras clave asignadas
- **Botón de acción** para cambiar el estado

## 📁 Estructura del Proyecto

```
.
├── backend/                    # Backend Laravel
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/   # TaskController, KeywordController
│   │   │   └── Requests/      # TaskRequest (validaciones)
│   │   └── Models/            # Task, Keyword (modelos Eloquent)
│   ├── database/
│   │   ├── migrations/        # Migraciones de base de datos
│   │   └── database.sqlite    # Base de datos SQLite
│   ├── routes/
│   │   └── api.php           # Rutas de la API
│   └── config/
│       └── cors.php          # Configuración CORS
│
├── frontend/                   # Frontend Vue 3
│   ├── src/
│   │   ├── components/
│   │   │   └── TaskList.vue  # Componente principal
│   │   ├── App.vue           # Componente raíz
│   │   └── main.js           # Punto de entrada
│   ├── vite.config.js        # Configuración de Vite
│   └── .env                  # Variables de entorno
│
└── README.md                  # Este archivo
```

## 🔌 API Endpoints

### Tareas

- **GET** `/api/tasks` - Listar todas las tareas con sus keywords
- **POST** `/api/tasks` - Crear nueva tarea
  ```json
  {
    "title": "Título de la tarea",
    "keyword_ids": [1, 2, 3]  // Opcional
  }
  ```
- **PUT** `/api/tasks/{id}/toggle` - Cambiar estado de tarea (completada ↔ pendiente)

### Keywords

- **GET** `/api/keywords` - Listar todas las keywords
- **POST** `/api/keywords` - Crear nueva keyword
  ```json
  {
    "name": "Nombre de la keyword"
  }
  ```

## 🗃️ Base de Datos

### Tablas

**tasks**
- `id` - ID autoincremental
- `title` - Título de la tarea (string)
- `is_done` - Estado de completado (boolean, default: false)
- `created_at`, `updated_at` - Timestamps

**keywords**
- `id` - ID autoincremental
- `name` - Nombre de la keyword (string, único)
- `created_at`, `updated_at` - Timestamps

**keyword_task** (tabla pivote)
- `id` - ID autoincremental
- `keyword_id` - Foreign key a keywords
- `task_id` - Foreign key a tasks
- `created_at`, `updated_at` - Timestamps

### Relaciones

- Una tarea puede tener **muchas keywords**
- Una keyword puede estar en **muchas tareas**
- Relación **many-to-many** implementada con Eloquent

## ✅ Validaciones

### TaskRequest
- `title` - Requerido, string, máximo 255 caracteres
- `keyword_ids` - Opcional, array de IDs válidos de keywords existentes

### KeywordRequest
- `name` - Requerido, string, máximo 255 caracteres, único en la tabla

## 🧪 Probar la API con cURL

```bash
# Listar todas las tareas
curl http://localhost:8000/api/tasks

# Listar todas las keywords
curl http://localhost:8000/api/keywords

# Crear una keyword
curl -X POST http://localhost:8000/api/keywords \
  -H "Content-Type: application/json" \
  -d '{"name":"Urgente"}'

# Crear una tarea con keywords
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Mi nueva tarea","keyword_ids":[1,2]}'

# Cambiar estado de una tarea
curl -X PUT http://localhost:8000/api/tasks/1/toggle
```

## 🐛 Solución de Problemas

### Error: "CORS policy"
- Verifica que `backend/config/cors.php` tenga `'allowed_origins' => ['*']`
- Ejecuta: `php artisan config:cache`

### Error: "Connection refused"
- Asegúrate de que ambos servidores estén corriendo (Laravel y Vite)
- Verifica los puertos: Backend (8000), Frontend (5000)

### No aparecen las tareas
- Abre la consola del navegador (F12) para ver errores
- Verifica que el archivo `.env` del frontend tenga la URL correcta del backend
- Asegúrate de que el backend esté respondiendo: `curl http://localhost:8000/api/tasks`

### En Replit: "Host not allowed"
- Verifica que `frontend/vite.config.js` tenga `allowedHosts: true`
- Reinicia el workflow del frontend

## 📝 Notas Importantes

1. **CORS:** La configuración actual permite todos los orígenes (`*`) para desarrollo. En producción, especifica los dominios permitidos.

2. **Base de datos:** SQLite es ideal para desarrollo. Para producción, considera migrar a MySQL o PostgreSQL.

3. **Seguridad:** Este proyecto es para evaluación técnica. En producción, implementa:
   - Autenticación de usuarios
   - Autorización por roles
   - Validación más estricta
   - Rate limiting

4. **Variables de entorno:** En Replit, el archivo `.env` del frontend contiene la URL del backend de Replit. En local, usa `http://localhost:8000/api`.

## 👤 Autor

Desarrollado como proyecto de evaluación técnica para demostrar conocimientos en:
- Laravel (Eloquent ORM, API REST, migraciones)
- Vue 3 (Composition API, `<script setup>`)
- Arquitectura full-stack
- Relaciones many-to-many en bases de datos
- Integración frontend-backend

## 📄 Licencia

Este proyecto es de uso educativo y evaluación técnica.
