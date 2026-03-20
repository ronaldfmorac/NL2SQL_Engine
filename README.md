# NL2SQL Engine: AI-Powered Intelligent Report Generator 🚀

**NL2SQL Engine** es una solución avanzada de software que democratiza el acceso a la data mediante el procesamiento de lenguaje natural (NLP). Utilizando modelos de inteligencia artificial de última generación (Google Gemini AI), esta plataforma permite a los usuarios interactuar con bases de datos MySQL de forma intuitiva, generando reportes visuales, análisis detallados y exportaciones de datos al instante, todo sin redactar una sola línea de código SQL.

---

## 🌟 Características Principales

- **Natural Language Processing (NLP)**: Conversión precisa de preguntas simples en consultas SQL complejas utilizando el modelo Gemini 1.5 Flash.
- **Visualización Dinámica de Datos**: Motor reactivo con `Chart.js` que selecciona automáticamente el tipo de gráfico (barras, líneas, pastel) más adecuado según los resultados.
- **Sugerencias Inteligentes (Schema-Aware)**: Análisis dinámico de la estructura de la base de datos para proponer consultas relevantes al usuario al cargar la página.
- **Seguridad Endurecida (Hardened Security)**:
    - Validación robusta de sentencias SQL mediante expresiones regulares y listas blancas/negras.
    - Prevención de ataques de inyección SQL y Cross-Site Scripting (XSS).
    - Sanitización profunda de errores de base de datos para evitar la exposición de metadatos.
- **Experiencia de Usuario (UX) Premium**: Interfaz moderna, mobile-first y totalmente responsiva diseñada para entornos profesionales y de toma de decisiones.
- **Exportación Robusta**: Descarga de reportes en formato CSV mediante tecnología de Blobs binarios para integridad total de la información.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8+, MySQL (Optimizado para consultas de alto rendimiento).
- **IA/ML**: Google Gemini AI (IA Generativa para análisis de esquemas y traducción NL2SQL).
- **Frontend**: JavaScript (Vanilla ES6+), HTML5 Semántico, Vanilla CSS3 (Custom Properties & Glassmorphism).
- **Visualización**: Chart.js 4.4+.

---

## ⚙️ Guía de Configuración e Instalación

### 1. Requisitos Previos
- Servidor web con soporte PHP (XAMPP, Laragon, o entorno Linux/Apache).
- Base de datos MySQL/MariaDB.
- Clave de API de [Google AI Studio](https://aistudio.google.com/).

### 2. Estructura de Base de Datos
Importa tu estructura de tablas en tu servidor MySQL. El sistema es agnóstico al esquema: analizará cualquier tabla que tengas configurada.

### 3. Configuración del Entorno
Edita el archivo `config.php` y actualiza las siguientes constantes:

```php
// Configuración de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
define('DB_NAME', 'nombre_de_tu_bd'); // Pon el nombre de tu base de datos aquí

// Configuración de Gemini AI
define('GEMINI_API_KEY', 'TU_APLI_KEY_AQUI'); // Pon aquí tu API Key de Google AI Studio
```

---

## 🛡️ Auditoría de Calidad y Seguridad (QA)

Este proyecto ha pasado por un proceso de auditoría y control de calidad (QA Engine) que incluye:
- **Límites de Seguridad**: Restricción automática de resultados a 500 filas para prevenir saturación de memoria y ataques DoS a nivel de navegador.
- **Sanitización de Datos**: Renderizado 100% seguro mediante `textContent` para neutralizar ataques XSS.
- **Blackbox Testing**: Pruebas de elusión de seguridad y jailbreaking sobre el motor de lenguaje natural.

---

## 👨‍💻 Autor
**Ronald Mora** - *Software Engineer*

En este proyecto se muestra competencias en:
- Integración de Modelos de Inteligencia Artificial (LLMs).
- Seguridad en desarrollo web y prevención de vulnerabilidades crítica.
- Diseño de interfaces de usuario escalables y orientadas al negocio.
- Arquitectura de software modular y fácil de mantener.

---
*NL2SQL Engine - Data is Power.*
