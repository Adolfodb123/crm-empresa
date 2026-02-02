CRM Empresa – Proyecto Laravel

Este proyecto es un CRM desarrollado en Laravel cuyo objetivo es gestionar la información básica de una empresa. Incluye módulos completos con CRUD para:

Clientes

Productos

Proveedores

Empleados

Facturas (relacionadas con clientes)

El sistema permite registrar, editar, eliminar y consultar información de cada módulo mediante una interfaz sencilla basada en Bootstrap.

REQUISITOS PARA EJECUTARLO

Para poder ejecutar este proyecto necesitas:

PHP 8.1 o superior

Composer

MySQL / MariaDB

Laravel 10

Servidor local (XAMPP, Laragon, WAMP, etc.)

Git (para clonar el repositorio)

PASOS BÁSICOS DE INSTALACIÓN

Clonar el repositorio:
git clone https://github.com/TU_USUARIO/crm-empresa.git (github.com in Bing)

Entrar en la carpeta del proyecto:
cd crm-empresa

Instalar dependencias:
composer install

Crear archivo .env:
cp .env.example .env

Generar la APP_KEY:
php artisan key:generate

Configurar la base de datos en el archivo .env:
DB_DATABASE=crm_empresa
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña

Ejecutar migraciones:
php artisan migrate

Iniciar el servidor:
php artisan serve

Abrir en el navegador:
http://127.0.0.1:8000 (127.0.0.1 in Bing)

USUARIO Y CONTRASEÑA DE PRUEBA

Si tu proyecto incluye autenticación, puedes usar:

Usuario: admin@example.com
Contraseña: password

(Si no usas login, puedes eliminar esta sección.)

AUTOR

Proyecto desarrollado por Adolfo para la asignatura de Empresariales.

LICENCIA

Este proyecto es de uso académico.
