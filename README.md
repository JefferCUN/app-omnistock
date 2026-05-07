# OmniStock 📦
> Sistema Avanzado de Gestión de Inventario y Ventas

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-323330?style=for-the-badge&logo=javascript&logoColor=F7DF1E)

**OmniStock** es una solución integral desarrollada como Trabajo Final para la asignatura de **Programación Avanzada**. Su objetivo principal es automatizar y administrar de forma eficiente los productos, clientes, transacciones de ventas y el control estricto del inventario en pequeñas y medianas empresas.

---

## 🚀 Características y Cumplimiento de Requerimientos

Este proyecto fue estructurado meticulosamente para cubrir todos los objetivos académicos solicitados:

* **Autenticación y Seguridad**: Sistema de login robusto con contraseñas encriptadas (hashing) mediante la función nativa `password_hash()` de PHP, previniendo vulnerabilidades en caso de fuga de datos.
* **Arquitectura de Base de Datos Segura**: Conexión implementada exclusivamente a través de **PDO (PHP Data Objects)** utilizando consultas preparadas para neutralizar cualquier intento de Inyección SQL.
* **Manejo de Transacciones (Atomicidad)**: Implementación de sentencias `BEGIN TRANSACTION`, `COMMIT` y `ROLLBACK` en el módulo de ventas. Esto garantiza que la inserción de la factura, el registro de cada detalle de producto, y la resta automática del stock ocurran de forma atómica y segura.
* **Módulos CRUD Completos**:
  * 👥 **Gestión de Usuarios:** Control de roles (Administrador y Vendedor).
  * 👤 **Gestión de Clientes:** Altas, bajas, modificaciones y listados.
  * 🏷️ **Gestión de Productos:** Catálogo detallado con control de precio y stock en tiempo real.
  * 🛒 **Registro de Ventas:** Interfaz dinámica con Javascript para agregar múltiples productos a una misma factura y calcular subtotales de forma instantánea.
* **Diseño e Interfaz de Usuario (UI/UX)**: Diseño *custom* creado desde cero utilizando CSS Vanilla (sin frameworks pesados), implementando variables globales, *Grid*, *Flexbox* y un diseño estilo Dashboard moderno y corporativo.

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 8+ (Opción B de la rúbrica)
* **Motor de Base de Datos:** MySQL
* **Frontend:** HTML5 Semántico, CSS3 Vanilla, Vanilla Javascript (DOM Manipulation)
* **Iconografía:** Phosphor Icons

---

## ⚙️ Instalación y Despliegue Local

Para evaluar y ejecutar este proyecto en un entorno local (macOS/Windows), sigue los pasos a continuación:

### 1. Clonar el repositorio
```bash
git clone https://github.com/JefferCUN/app-omnistock.git
```

### 2. Configurar el Servidor Web
Mueve la carpeta `app-omnistock` al directorio público de tu servidor local (por ejemplo, la carpeta `htdocs` en **XAMPP** o **MAMP**).

### 3. Importar la Base de Datos
1. Inicia los servicios de Apache y MySQL.
2. Abre `phpMyAdmin` en tu navegador.
3. Crea una base de datos nueva llamada `omnistock`.
4. Ve a la pestaña "Importar" y selecciona el archivo ubicado en la ruta del proyecto: `database/omnistock.sql`.

### 4. Configurar la Conexión a Base de Datos
Abre el archivo `includes/db.php` y verifica que los credenciales coincidan con los de tu entorno. (Por defecto, están configurados para MAMP en macOS):
```php
$host = 'localhost';
$port = '8889'; // 3306 para XAMPP/Windows
$dbname = 'omnistock';
$username = 'root'; 
$password = 'root'; // Dejar vacío para XAMPP en Windows
```

### 5. Iniciar Sesión
Navega a `http://localhost:8888/app-omnistock` (o el puerto correspondiente) e inicia sesión con las siguientes credenciales de prueba:
* **Usuario:** `admin`
* **Contraseña:** `admin123`

---

## 👨‍💻 Autor

Desarrollo realizado como evidencia de la integración y dominio técnico de lenguajes de programación Backend/Frontend y motores de base de datos relacionales para la materia de Programación Avanzada.
