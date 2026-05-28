# ⚡ Sistema Inteligente de Gestión Deportiva — DUBSS UAGRM

Este proyecto ha sido desarrollado por el **Grupo 17 SC** para la materia de **Ingeniería de Software (INF513)** en la **Universidad Autónoma Gabriel René Moreno (UAGRM)**. Consiste en una plataforma web empresarial diseñada de forma robusta para automatizar la gestión de torneos y optimizar el emparejamiento de encuentros deportivos institucionales mediante algoritmos avanzados.

---

## 🏗️ Arquitectura de Software y Tecnologías

El ecosistema aplica el principio de responsabilidad única mediante un modelo desacoplado de microservicios:

* **Backend (Core Empresarial):** Desarrollado sobre **PHP 8.5** utilizando **Laminas Framework (Zend Project)** bajo el patrón de diseño **MVC (Modelo-Vista-Controlador)**.
* **Motor de Inteligencia Artificial:** Script independiente desarrollado en **Python 3** encargado del procesamiento por lotes para el cálculo probabilístico y asignación óptima de fixtures.
* **Base de Datos:** Motor relacional **MySQL** operado de forma segura mediante sentencias preparadas y PDO para mitigar riesgos de inyección SQL (SQLi).
* **Frontend (Diseño Líquido):** Interfaz adaptativa armada sobre **Bootstrap**, potenciada con **SweetAlert2** para la captura asíncrona de eventos y control del flujo de experiencia de usuario (UX).

---

## 🧠 Características Principales

1.  **Seguridad y Control de Roles:** Implementación estricta de `Laminas\Session\Container` para validar las credenciales de acceso y segmentar privilegios administrativos.
2.  **CRUD de Gestión de Carreras:** Panel integrado para añadir, dar de baja o actualizar los nombres de las facultades y carreras registradas en tiempo real.
3.  **Optimizador en un Clic:** Botón de despacho rápido que invoca de forma nativa al motor de Python para calcular los emparejamientos dinámicos de la DUBSS sin solapar horarios ni sedes.

---

## 🚀 Requisitos e Instalación Local

### Entorno de Servidor Recomendado
* Sistema Operativo basado en Unix (**Fedora Linux** / Ubuntu Server)
* PHP 8.5 o superior (con extensiones PDO y MySQL activas)
* Python 3.x
* Composer v2

### Despliegue en 3 Pasos

1.  **Clonar e instalar dependencias del Framework:**
    ```bash
    git clone [https://github.com/Calvimontes99/dubss_gestion.git](https://github.com/Calvimontes99/dubss_gestion.git)
    cd dubss_gestion
    composer install
    ```

2.  **Configurar la Persistencia de Datos:**
    * Importar el esquema relacional en su servidor MySQL local.
    * Verificar las credenciales de acceso dentro del método `getDbConnection` en el controlador `IndexController.php`.

3.  **Iniciar el Servidor de Desarrollo:**
    ```bash
    composer serve
    ```
    Una vez levantado el entorno, acceda nativamente desde su navegador web a: `http://localhost:8080`

---

## 👥 Integrantes - Grupo 17 SC
* Miguel Angel Calvimontes Vedia
* *Facultad de Ciencias de la Computación y Telecomunicaciones (FICCT)*

---
*© 2026 — Ingeniería de Software. Desarrollado con fines institucionales para la UAGRM.*
