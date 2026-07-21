# Mi Proyecto PHP + MySQL (MAMP)

Esta es una plicación web sencilla y rápida construida con PHP nativo y MySQL que permite registrar y listar nombres. El proyecto cuenta con un diseño limpio y validaciones de seguridad tanto en el cliente (HTML) como en el servidor (PHP) para garantizar que solo se guarden nombres válidos (sin números ni caracteres especiales).

---

## 📂 Estructura del Proyecto

```text
MiProyectoPHP/
├── config/
│   └── db.php          # Configuración y conexión segura PDO a MySQL
├── guardar.php         # Script que procesa y valida los datos recibidos por POST
├── index.php           # Vista principal (formulario de registro y tabla de nombres)
├── schema.sql          # Estructura SQL de la base de datos y la tabla nombres
├── .gitignore          # Archivos y carpetas ignorados por Git
└── README.md           # Documentación general 
```

---

## 🚀 Requisitos e Instalación

### 1. Servidor Local y Base de Datos (MAMP)
1. Descarga e instala **[MAMP]** en tu equipo.
2. Abre MAMP e inicia los servidores haciendo clic en **Start Servers**.
3. Haz clic en el botón **WebStart** de la aplicación MAMP.
4. En la página web que se abre, ve al menú superior: **Tools** -> **phpMyAdmin**.
5. Selecciona la pestaña **SQL** arriba, pega el contenido del archivo `schema.sql` y presiona **Go o continuar** para crear la base de datos (`app_nombre`) y la tabla (`nombres`).

### 2. Configuración de Conexión
La configuración se encuentra en `config/db.php`. Por defecto, está adaptada a los valores predeterminados de MAMP:
* **Host**: `127.0.0.1`
* **Puerto**: `8889`
* **Usuario**: `root`
* **Contraseña**: `root`
* **Base de Datos**: `app_nombre`

*(Si utilizas otro entorno como XAMPP o Laragon, ajusta estos parámetros en el archivo).*

### 3. Ejecución del Servidor PHP
Abre la terminal en la raíz del proyecto y ejecuta el servidor local integrado de PHP:

```bash
php -S localhost:8000
```

Luego, abre tu navegador favorito e ingresa a:
👉 **[http://localhost:8000](http://localhost:8000)**

---
