# Sistema Web de Consulta de Inventario para Repuestos y Servicios Automotrices

## Idea Conceptual

Este documento define la idea conceptual para un sistema web simplificado enfocado en la consulta de inventario de repuestos y servicios automotrices para empleados de la empresa. El sistema permitirá a los trabajadores consultar el catálogo de productos y servicios disponibles, verificar stock en tiempo real, y acceder a reportes básicos de inventario. Inicialmente, se centra en funcionalidades de consulta interna, sin incluir carrito de compras, pagos o ventas directas, para facilitar un despliegue rápido y enfocado en la eficiencia operativa.

El enfoque principal es crear una plataforma segura, mantenible y fácil de desplegar, que pueda expandirse a funcionalidades completas de e-commerce en el futuro. El sistema será web-based, ejecutándose en contenedores Docker para facilitar el despliegue y la portabilidad.

## Funcionalidades Requeridas

- **Catálogo de Productos**: Navegación por categorías de repuestos (motor, suspensión, frenos, etc.), búsqueda avanzada, filtros por marca/modelo de vehículo, y visualización de detalles con imágenes, especificaciones y stock disponible.
- **Gestión de Inventario**: Consulta de stock en tiempo real, alertas de bajo inventario para empleados, y visualización de disponibilidad por ubicación (ej. almacén principal, sucursales).
- **Autenticación de Usuarios**: Login para empleados con roles (ej. consultor, administrador), perfiles de usuario, y recuperación de contraseña.
- **Reportes Básicos**: Dashboards simples para inventario actual, productos con bajo stock, y métricas de consultas realizadas.

## Evaluación de Arquitecturas de Programación

Para este sistema simplificado de consulta de inventario para empleados, evaluamos las siguientes arquitecturas considerando factores clave: escalabilidad (capacidad de manejar crecimiento en consultas y datos), mantenibilidad (facilidad de actualizar y depurar), seguridad (protección de datos de inventario y usuarios internos), y facilidad de despliegue (especialmente en Docker). Dado el enfoque en consultas simples, priorizamos simplicidad y rapidez de desarrollo sobre complejidad avanzada.

### 1. Arquitectura Monolítica
   - **Descripción**: Toda la aplicación se ejecuta como un solo proceso, con módulos interconectados (frontend, backend, base de datos).
   - **Ventajas**:
     - Simplicidad máxima: Ideal para sistemas pequeños con funcionalidades limitadas como este.
     - Despliegue fácil: Un solo contenedor Docker, rápido de configurar y ejecutar.
     - Mantenibilidad inicial: Código centralizado facilita debugging y actualizaciones rápidas.
   - **Desventajas**:
     - Escalabilidad limitada: Si el número de empleados o consultas crece, todo el sistema se ve afectado.
     - Seguridad básica: Un fallo puede exponer todo el inventario.
     - Flexibilidad baja: Difícil expandir a funcionalidades de e-commerce sin refactorización.
   - **Adecuación para Consulta de Inventario**: Excelente para inicio rápido. Para un sistema interno con pocos usuarios, reduce overhead y acelera el desarrollo.

### 2. Arquitectura MVC (Model-View-Controller)
   - **Descripción**: Separa la lógica en modelos (datos), vistas (UI), y controladores (lógica de negocio), típicamente en frameworks como Laravel o Django.
   - **Ventajas**:
     - Mantenibilidad: Separación clara facilita agregar reportes o filtros sin afectar el core.
     - Seguridad: Autenticación centralizada en controladores, adecuada para roles de empleados.
     - Facilidad de despliegue: Un contenedor Docker contiene todo, con separación lógica interna.
   - **Desventajas**:
     - Escalabilidad moderada: Mejor para crecimiento controlado, pero no óptima si consultas se vuelven intensas.
     - Complejidad innecesaria: Para funcionalidades simples, MVC puede ser overkill comparado con monolítica.
   - **Adecuación para Consulta de Inventario**: Buena opción si se anticipa expansión. La separación MVC permite futuras adiciones como gestión de stock sin reescribir todo.

### 3. Arquitectura de Microservicios
   - **Descripción**: La aplicación se divide en servicios independientes (ej. servicio de catálogo, autenticación, reportes), comunicados vía APIs.
   - **Ventajas**:
     - Escalabilidad: Servicios como reportes pueden escalar independientemente si crece el uso.
     - Mantenibilidad: Equipos separados pueden trabajar en catálogo vs. autenticación.
     - Seguridad: Aislamiento permite políticas específicas para datos sensibles.
   - **Desventajas**:
     - Complejidad excesiva: Para un sistema simple, la orquestación (ej. Kubernetes) añade overhead innecesario.
     - Costo operativo alto: Monitoreo y comunicación entre servicios para funcionalidades básicas.
     - Despliegue más lento: Múltiples contenedores Docker requieren configuración adicional.
   - **Adecuación para Consulta de Inventario**: Sobredimensionada para este alcance. Recomendada solo si se planea expansión inmediata a e-commerce completo.

### 4. Arquitectura Serverless
   - **Descripción**: Funciones ejecutadas en la nube activadas por eventos, sin gestionar servidores.
   - **Ventajas**:
     - Escalabilidad automática: Ideal para consultas variables (ej. picos en horarios de trabajo).
     - Despliegue fácil: Actualizaciones sin downtime, compatible con Docker.
     - Costo bajo: Paga solo por uso, perfecto para sistemas internos con bajo tráfico.
   - **Desventajas**:
     - Dependencia de vendor: Requiere nube, limitando opciones on-premise.
     - Latencia: No óptimo para consultas en tiempo real si hay delays.
     - Mantenibilidad: Debugging complejo para lógica simple.
   - **Adecuación para Consulta de Inventario**: Útil si se prioriza bajo costo y escalabilidad automática. Sin embargo, para un sistema interno, puede no justificar la complejidad si no hay necesidad de nube.

## Recomendaciones Arquitecturales

- **Arquitectura Principal Recomendada: Monolítica**. Para un sistema simplificado de consulta de inventario enfocado en empleados, la arquitectura monolítica es la más adecuada debido a su simplicidad y rapidez de desarrollo. Permite un despliegue rápido en un solo contenedor Docker, reduciendo complejidad para funcionalidades básicas como catálogo, autenticación y reportes simples. Es ideal para equipos pequeños o proyectos iniciales donde la prioridad es la velocidad sobre la escalabilidad extrema.

  **Pros de Monolítica para este caso**:
  - Desarrollo rápido: Menos componentes para integrar, facilitando prototipado.
  - Costo bajo: Sin necesidad de orquestación compleja o múltiples servicios.
  - Mantenibilidad inicial: Código centralizado facilita debugging y actualizaciones.

  **Contras de Monolítica para este caso**:
  - Escalabilidad limitada: Si el sistema crece a e-commerce completo, requerirá refactorización a MVC o microservicios.
  - Riesgos de seguridad: Un fallo afecta todo, aunque para consultas internas es manejable.
  - Flexibilidad baja: Difícil agregar funcionalidades complejas sin aumentar complejidad.

- **Alternativa Recomendada si se Anticipa Crecimiento: MVC**. Si hay planes de expansión a funcionalidades como gestión de stock editable o integración con proveedores, MVC ofrece mejor separación lógica sin la complejidad de microservicios.

- **Serverless como Opción para Bajo Tráfico**: Si el sistema se despliega en nube y consultas son esporádicas, serverless reduce costos, pero no es esencial para un sistema interno básico.

- **Consideraciones de Docker**: La monolítica se despliega fácilmente en un contenedor único. Para MVC o microservicios futuros, usar Docker Compose. Priorizar imágenes ligeras para eficiencia.

## Stack Tecnológico Recomendado

Basado en el enfoque simplificado del sistema de consulta de inventario para empleados, recomendamos un stack tecnológico que incorpore HTML, JavaScript, PHP y MySQL. Este stack se alinea con la arquitectura monolítica recomendada, priorizando simplicidad, mantenibilidad, seguridad y facilidad de despliegue en Docker. A continuación, evaluamos cada componente, justificaciones, alternativas y cómo se adapta a los requerimientos del sistema.

### 1. Frontend: HTML y JavaScript
   - **Descripción**: HTML para estructura de páginas (catálogo, reportes), JavaScript para interactividad (búsquedas, filtros dinámicos).
   - **Justificaciones**:
     - **Simplicidad**: Fácil de aprender y usar para interfaces básicas como listados de productos y dashboards simples.
     - **Mantenibilidad**: Código directo sin frameworks pesados, facilitando actualizaciones rápidas.
     - **Seguridad**: JavaScript del lado cliente no expone datos sensibles; validaciones básicas evitan inyecciones.
     - **Facilidad de Despliegue**: Se integra nativamente con PHP en un servidor web, sin dependencias adicionales en Docker.
   - **Alternativas**:
     - Frameworks como React o Vue.js para mayor interactividad, pero overkill para consultas simples (aumenta complejidad).
     - CSS puro o con Bootstrap para styling, manteniendo simplicidad.
   - **Adecuación al Sistema**: Ideal para mostrar catálogo con filtros y reportes básicos, sin necesidad de SPAs complejas.

### 2. Backend: PHP
   - **Descripción**: Lenguaje de scripting para lógica de servidor (autenticación, consultas a base de datos, generación de reportes).
   - **Justificaciones**:
     - **Simplicidad**: Sintaxis clara y rápida para prototipado; frameworks ligeros como CodeIgniter o puro PHP para monolítica.
     - **Mantenibilidad**: Código procedural o OOP básico facilita debugging y expansiones (ej. agregar roles de usuario).
     - **Seguridad**: Soporte nativo para sesiones, hashing de contraseñas (password_hash), y protección contra SQL injection con prepared statements.
     - **Facilidad de Despliegue**: Se ejecuta en Apache/Nginx con Docker, imagen oficial ligera (php:apache).
   - **Alternativas**:
     - Node.js con Express: Más moderno, pero requiere JavaScript full-stack; mejor para MVC si crece.
     - Python con Flask: Flexible, pero curva de aprendizaje mayor para equipos pequeños.
   - **Adecuación al Sistema**: Maneja autenticación de empleados y consultas de inventario eficientemente en una arquitectura monolítica.

### 3. Base de Datos: MySQL
   - **Descripción**: Sistema de gestión de bases de datos relacional para almacenar catálogo, usuarios y reportes.
   - **Justificaciones**:
     - **Simplicidad**: Consultas SQL estándar para relaciones (productos-categorías, usuarios-roles); fácil de configurar.
     - **Mantenibilidad**: Herramientas como phpMyAdmin para gestión; esquemas claros para inventario.
     - **Seguridad**: Autenticación de usuarios, encriptación de datos sensibles, y permisos granulares.
     - **Facilidad de Despliegue**: Contenedor Docker oficial (mysql:latest), integrable con PHP via Docker Compose.
   - **Alternativas**:
     - SQLite: Más simple y sin servidor, ideal para prototipos, pero limitado para múltiples usuarios concurrentes.
     - PostgreSQL: Más robusto para datos complejos, pero overkill para inventario básico.
   - **Adecuación al Sistema**: Soporta consultas de stock en tiempo real y reportes básicos, con relaciones para categorías y ubicaciones.

### Integración y Despliegue en Docker
- **Arquitectura Monolítica**: El stack se integra en un solo contenedor (PHP con Apache + MySQL en Compose), facilitando despliegue rápido.
- **Alineación con Requerimientos**: HTML/JS para UI de catálogo y reportes; PHP para lógica de negocio y auth; MySQL para datos persistentes. Prioriza velocidad para consultas internas.
- **Consideraciones Generales**: Mantener versiones estables (PHP 8.x, MySQL 8.x) para seguridad. Usar HTTPS en producción para auth.

## Despliegue con Docker

El sistema está configurado para ejecutarse en contenedores Docker, facilitando el despliegue y la mantenibilidad.

### Prerrequisitos

- Docker instalado en el sistema
- Docker Compose instalado

### Estructura del Proyecto

```
frm-KiloLearn/
├── Dockerfile              # Configuración del contenedor PHP con Apache
├── docker-compose.yml      # Orquestación de servicios (app y MySQL)
├── sql/
│   └── init.sql           # Esquema de base de datos y datos iniciales
└── src/
    ├── db.php             # Configuración de conexión a base de datos
    ├── index.php          # Dashboard principal
    ├── login.php          # Página de autenticación
    ├── catalog.php        # Catálogo de productos
    ├── reports.php        # Reportes de inventario
    └── logout.php         # Cierre de sesión
```

### Instrucciones de Despliegue

1. **Clonar o navegar al directorio del proyecto:**
   ```bash
   cd /workspaces/frm-KiloLearn
   ```

2. **Construir y ejecutar los contenedores:**
   ```bash
   docker-compose up --build
   ```

3. **Acceder a la aplicación:**
   - Abrir un navegador web y navegar a `http://localhost:8080`
   - Usuario de prueba: `admin` / Contraseña: `password`
   - Usuario consultor: `consultor1` / Contraseña: `password`

4. **Detener los contenedores:**
   ```bash
   docker-compose down
   ```

### Configuración de Servicios

- **Aplicación PHP (puerto 8080):** Contenedor con Apache, PHP 8.2 y extensiones necesarias (PDO, MySQLi, GD).
- **Base de Datos MySQL (puerto 3306):** MySQL 8.0 con base de datos `inventory_db` inicializada automáticamente.

### Notas de Desarrollo

- Los archivos de la aplicación están en el directorio `src/`, montado como volumen para desarrollo en vivo.
- La base de datos persiste en un volumen Docker nombrado `db_data`.
- Para desarrollo, modificar archivos en `src/` y recargar la página (no requiere reconstruir contenedores).

## Próximos Pasos

- Diseñar interfaz de usuario básica para consultas de empleados. ✓ Implementado
- Implementar autenticación básica y consultas de catálogo. ✓ Implementado
- Planificar expansión futura a funcionalidades completas de e-commerce si es necesario.

Este documento servirá como base para el desarrollo, priorizando la simplicidad para consultas de inventario interno.