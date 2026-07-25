# NL2SQL Engine: AI-Powered Intelligent Report Generator 🚀

**NL2SQL Engine** is an advanced software solution that democratizes access to data through Natural Language Processing (NLP). Utilizing state-of-the-art artificial intelligence models (Google Gemini AI), this platform allows users to interact with MySQL databases intuitively, generating visual reports, detailed analysis, and instant data exports—all without writing a single line of SQL code.

---

## 🌟 Key Features

- **Natural Language Processing (NLP)**: Precise conversion of natural language requests into valid, safe, and efficient SQL queries powered by Google Gemini AI models with automatic fallback cascade support (`gemini-3.6-flash`, `gemini-3.6-thinking-preview`, `gemini-3.1-flash-lite`, `gemini-1.5-flash`).
- **Dynamic Data Visualization**: A reactive engine driven by `Chart.js` that automatically determines the best visualization format (bar, line, pie, or table) based on query findings.
- **Smart Schema-Aware Suggestions**: Dynamic analysis of the active database schema to propose relevant contextual prompts when the page loads.
- **Hardened Security Architecture**:
  - Robust SQL query validation using strict regex filtering and keyword blacklists.
  - Mitigation of SQL injection and Cross-Site Scripting (XSS) risks.
  - Graceful database error handling and sanitization to prevent metadata leakage.
- **Automatic Model Cascade / Failover**: Smart API query dispatcher that transparently switches to the next available free Gemini model if token or rate limits (HTTP 429) are reached on the primary model.
- **Premium User Experience (UX)**: Modern, responsive, mobile-first interface designed using custom CSS variables and glassmorphism styling for seamless enterprise reporting.
- **Data Exporting**: Direct binary Blob CSV generation for uncorrupted offline data processing and print-optimized PDF outputs.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8+, MySQL / MariaDB (Optimized for read-only analytical executions).
- **AI/ML**: Google Gemini AI API (Generative AI for schema reasoning, SQL generation, and result synthesis).
- **Frontend**: JavaScript (Vanilla ES6+), Semantic HTML5, Vanilla CSS3 (Custom Properties & Glassmorphism).
- **Data Visualization**: Chart.js 4.4+.

---

## ⚙️ Setup and Installation Guide

### 1. Prerequisites
- A Web server running PHP 8.0+ (XAMPP, Laragon, Docker, or Linux/Apache/Nginx).
- A MySQL or MariaDB database instance.
- An API key from [Google AI Studio](https://aistudio.google.com/).

### 2. Database Setup
Import your relational schema into your MySQL server. The engine is completely schema-agnostic and will parse any tables configured within the connected database.

### 3. Environment Configuration
Edit the `config.php` file to set your database credentials and API key:

```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'your_database_name');

// Gemini AI Configuration
define('GEMINI_API_KEY', 'YOUR_API_KEY_HERE');
```
🛡️ Quality Assurance & Security (QA)
This project incorporates built-in safeguards:

Output Truncation Limits: Hard-capped query result limits (500 rows) to prevent browser memory exhaustion and DoS vectors.

XSS Mitigation: DOM rendering done entirely via textContent bindings rather than innerHTML interpolation.

Sanitized Execution: Strictly enforces SELECT operations while preventing multi-statement executions and SQL comments.

👨‍💻 Developer
Ronald Mora - Software Engineer

NL2SQL Engine - Data is Power.



Motor NL2SQL: Generador Inteligente de Reportes con IA 🚀
NL2SQL Engine es una solución avanzada de software que democratiza el acceso a la data mediante el Procesamiento del Lenguaje Natural (NLP). Utilizando modelos de inteligencia artificial de última generación (Google Gemini AI), esta plataforma permite a los usuarios interactuar con bases de datos MySQL de forma intuitiva, generando reportes visuales, análisis detallados y exportaciones de datos al instante, todo sin redactar una sola línea de código SQL.

🌟 Características Principales
Procesamiento de Lenguaje Natural (NLP): Conversión precisa de preguntas en lenguaje cotidiano a consultas SQL válidas, seguras y eficientes impulsadas por la API de Google Gemini con sistema en cascada (gemini-3.6-flash, gemini-3.6-thinking-preview, gemini-3.1-flash-lite, gemini-1.5-flash).

Visualización Dinámica de Datos: Motor reactivo con Chart.js que selecciona automáticamente el tipo de gráfico (barras, líneas, pastel o tabla) más adecuado según los resultados obtenidos.

Sugerencias Inteligentes (Schema-Aware): Análisis dinámico de la estructura de la base de datos para proponer consultas relevantes al usuario al cargar la página.

Arquitectura de Seguridad Endurecida (Hardened Security):

Validación robusta de sentencias SQL mediante expresiones regulares y listas negras de comandos peligrosos.

Prevención activa de ataques de inyección SQL y Cross-Site Scripting (XSS).

Sanitización de errores de base de datos para evitar la exposición indeseada de metadatos.

Cascada Automática de Modelos (Failover): Despachador inteligente que cambia de modelo automáticamente al siguiente disponible si el modelo principal agota su cuota de tokens o peticiones por minuto (HTTP 429).

Experiencia de Usuario (UX) Premium: Interfaz moderna, responsiva y mobile-first diseñada con propiedades personalizadas de CSS3 y efectos de Glassmorphism.

Exportación Robusta: Descarga directa de reportes en formato CSV mediante blobs binarios y vistas de impresión optimizadas para PDF.

🛠️ Stack Tecnológico
Backend: PHP 8+, MySQL / MariaDB (Optimizado para consultas analíticas de solo lectura).

IA/ML: Google Gemini AI API (IA Generativa para análisis de esquemas, generación de SQL y sintetizado de datos).

Frontend: JavaScript (Vanilla ES6+), HTML5 Semántico, CSS3 (Custom Properties & Glassmorphism).

Visualización: Chart.js 4.4+.

⚙️ Guía de Configuración e Instalación
1. Requisitos Previos
Servidor web con soporte para PHP 8.0+ (XAMPP, Laragon, Docker o entorno Linux/Apache/Nginx).

Base de datos MySQL o MariaDB.

Clave de API de Google AI Studio.

2. Estructura de Base de Datos
Importa tu estructura de tablas en tu servidor MySQL. El sistema es agnóstico al esquema: analizará cualquier tabla que tengas configurada dentro de la base de datos conectada.

3. Configuración del Entorno
Edita el archivo config.php y actualiza tus credenciales de base de datos y clave de API:
```php
// Configuración de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
define('DB_NAME', 'nombre_de_tu_bd');

// Configuración de Gemini AI
define('GEMINI_API_KEY', 'TU_API_KEY_AQUI');
```
🛡️ Auditoría de Calidad y Seguridad (QA)
Este proyecto cuenta con salvaguardas integradas:

Límites de Seguridad: Restricción automática de resultados a un máximo de 500 filas para prevenir saturación de memoria y ataques DoS a nivel de navegador.

Sanitización de Datos: Renderizado seguro mediante textContent para neutralizar posibles vectores XSS.

Ejecución Protegida: Restricción estricta a operaciones SELECT, bloqueando la ejecución de múltiples sentencias y comentarios SQL.

👨‍💻 Desarrollador
Ronald Mora - Software Engineer

NL2SQL Engine - Data is Power.
