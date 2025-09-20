# 📂 Prueba Técnica: Subida y Gestión de Archivos

Este proyecto es una aplicación web desarrollada en **PHP** y **Laravel** que permite a los usuarios autenticados subir y gestionar archivos **PDF** y **CSV**.  
Los archivos subidos son validados y almacenados de forma segura en **Google Drive**, con sus metadatos guardados en una base de datos **MySQL**.

---

## ✨ Características Principales
- **Autenticación de Usuarios**: Sistema de login y registro por defecto de Laravel.  
- **Subida de Archivos**: Interfaz de usuario intuitiva con Dropzone.js.  
- **Validaciones en Backend**:  
  - Tipo de archivo: PDF / CSV  
  - Tamaño máximo: 5 MB  
  - Validaciones específicas: columnas de CSV, número de páginas en PDF  
- **Integración con Google Drive**: Los archivos se suben usando la **Google Drive API**, y los IDs se almacenan en la base de datos.  
- **Dashboard de Archivos**: Tabla interactiva con DataTables que muestra:  
  - Archivos subidos  
  - Usuario que los subió  
  - Enlace directo para visualizarlos  

---

## ⚙️ Tecnologías Utilizadas
- **Backend**: PHP 8.2, Laravel 11  
- **Frontend**: Blade, Tailwind CSS, Dropzone.js, jQuery, DataTables  
- **Base de Datos**: MySQL  
- **Herramientas**: Composer, npm, Vite  
- **API**: Google Drive API v3  

---

## ⚙️ usuarios de prueba
- Puede registrar usuarios propios para el login 

---

## 📋 Requisitos Previos
Asegúrate de tener instalados los siguientes componentes:

- **PHP**: `>= 8.2`  
- **Composer**: `>= 2.0`  
- **Node.js y npm**: `>= 20.19` (Vite lo requiere)  
- **Servidor de Base de Datos**: MySQL  

---

## 🚀 Instalación y Configuración

### 1. Clonar el Repositorio
```bash
git clone <URL_DEL_REPOSITORIO>
cd prueba-tecnica
```
### 2. installar dependencias
```bash
composer install
npm install
```
### 3. creacion de .env
```bash
cp .env.example .env
php artisan key:generate
```
### 4. configurar variables de entorno
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=tu_usuario_de_mysql
DB_PASSWORD=tu_contraseña_de_mysql

GOOGLE_CLIENT_ID="<TU_CLIENT_ID>"
GOOGLE_CLIENT_SECRET="<TU_CLIENT_SECRET>"
GOOGLE_REFRESH_TOKEN="<TU_REFRESH_TOKEN>"
```

### 5. levantar base de datos
```bash
php artisan migrate
```

### 5. levantar front
```bash
npm run dev
```
### 5. levantar back
```bash
php artisan serve
```




