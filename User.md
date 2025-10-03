# Overview

This is a task management application (Gestión de Tareas) built with a full-stack architecture featuring a Laravel 12 backend API and a Vue 3 frontend. The application allows users to create tasks, assign reusable keywords to them, and toggle their completion status.

**Core Features:**
- View all tasks with their associated keywords
- Create new tasks with multiple keywords
- Toggle task completion status (pending ↔ completed)
- Manage reusable keywords that can be assigned to multiple tasks
- Many-to-many relationship between tasks and keywords

The backend is built on Laravel 12 using PHP 8.2+ with SQLite database, providing a RESTful API. The frontend is a Vue 3 application using Vite for development, styled with Bootstrap 5 for a responsive UI.

# User Preferences

Preferred communication style: Simple, everyday language.

# System Architecture

## Frontend Architecture

**Technology Stack:**
- **Framework:** Vue 3 with Composition API (`<script setup>` syntax)
- **Build Tool:** Vite 7.x for fast development and optimized production builds
- **Styling:** Bootstrap 5.3.8 for component styling and responsive layout
- **HTTP Client:** Axios for API communication with the backend

**Key Design Decisions:**
- Single Page Application (SPA) architecture for smooth user experience
- Component-based architecture using Vue 3's modern composition patterns with `<script setup>` syntax
- Custom Vite configuration for Replit deployment (WebSocket HMR over port 443, server listening on all interfaces at port 5000)
- Bootstrap provides a consistent, mobile-first design system without custom CSS framework overhead
- Environment variable configuration (`.env`) for API URL to support different deployment environments

## Backend Architecture

**Technology Stack:**
- **Framework:** Laravel 12 (latest version) with PHP 8.2+
- **Authentication:** Laravel Sanctum for API token authentication and SPA authentication
- **Asset Building:** Laravel Vite plugin with Tailwind CSS 4.0 for admin/backend views
- **ORM:** Eloquent (Laravel's built-in ORM)
- **API Structure:** RESTful API design serving JSON responses

**Key Design Decisions:**
- API-first architecture: Backend serves as a stateless API for the Vue frontend
- Token-based authentication using Sanctum allows both SPA cookie-based auth and API token auth for flexibility
- CORS handling via `fruitcake/php-cors` package for cross-origin requests from the frontend
- Axios is configured in the backend's bootstrap.js for any backend-initiated HTTP requests
- Separation of frontend assets (Vue/Vite) and backend assets (Laravel/Vite with Tailwind) allows independent development

**Database Strategy:**
- Uses Laravel's migration system for database schema version control
- Eloquent ORM provides database abstraction layer
- SQLite database for lightweight, file-based storage
- Production-ready for MySQL, PostgreSQL, or other relational databases

**Database Schema:**
- **tasks** table: id, title, is_done (boolean), timestamps
- **keywords** table: id, name, timestamps
- **keyword_task** pivot table: id, keyword_id, task_id, timestamps (many-to-many relationship)

**Error Handling:**
- Whoops for detailed error pages in development
- Laravel's exception handling for production environments

## API Endpoints

The backend exposes the following RESTful API endpoints:

**Tasks:**
- `GET /api/tasks` - List all tasks with their keywords
- `POST /api/tasks` - Create a new task (requires: title, optional: keyword_ids array)
- `PUT /api/tasks/{id}/toggle` - Toggle task completion status

**Keywords:**
- `GET /api/keywords` - List all keywords
- `POST /api/keywords` - Create a new keyword (requires: name)

**CORS:** Configured to accept requests from any origin for development

## Development Tools & Quality

**Backend Development:**
- **Laravel Pail:** Real-time log tailing from command line
- **Laravel Sail:** Docker-based development environment (optional)
- **Laravel Pint:** Opinionated PHP code formatter using PHP-CS-Fixer rules
- **Laravel Tinker:** REPL for interacting with the application

**Testing Infrastructure:**
- PHPUnit for backend testing
- Faker for generating test data
- Mockery for mocking in tests

**Frontend Development:**
- Vite's fast HMR for instant feedback during development
- Configured for Replit's environment with WebSocket support over HTTPS

# External Dependencies

## Backend Third-Party Services

**HTTP & API Client:**
- **Guzzle HTTP:** Full-featured HTTP client for making external API requests
- Supports PSR-7/PSR-18 standards for interoperability

**Utility Libraries:**
- **Carbon:** Advanced date/time manipulation library
- **Monolog:** Flexible logging library supporting multiple channels and handlers
- **Ramsey UUID:** RFC 4122 compliant UUID generation
- **Symfony Components:** Console, Error Handler, HTTP Foundation, and other components provide foundational functionality

**Code Quality & Formatting:**
- **Doctrine Inflector:** String manipulation for singular/plural word forms
- **Doctrine Lexer:** Base lexer for parsing
- **Brick Math:** Arbitrary-precision arithmetic library

**Scheduling:**
- **Cron Expression Parser:** Handles cron schedule parsing and calculation

## Frontend Third-Party Services

**None currently integrated.** The frontend uses only:
- Axios for HTTP requests (communicating with the Laravel backend)
- Bootstrap for styling (CSS framework, no external service)

## Potential Integration Points

The architecture supports easy integration of:
- External payment processors (Stripe, PayPal) via backend API
- Email services (SMTP, Mailgun, SendGrid) via Laravel's Mail facade
- File storage services (AWS S3, DigitalOcean Spaces) via Laravel Flysystem
- Queue systems (Redis, Beanstalkd, Amazon SQS) for background job processing
- Cache systems (Redis, Memcached) for performance optimization

## Development Environment

**Docker Support:** Laravel Sail provides containerized development environment with:
- PHP-FPM
- MySQL/PostgreSQL/Redis options
- Node.js for frontend asset compilation
- Mailpit for local email testing

**Version Control:** Composer for PHP dependencies, npm for JavaScript dependencies, both with lock files for reproducible builds.