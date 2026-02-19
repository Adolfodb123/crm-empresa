Segunda Parte del Proyecto CRM en Laravel

Descripción General

En esta segunda parte del proyecto, se amplía el CRM creado previamente con Laravel incorporando nuevas funcionalidades avanzadas que permiten mejorar la gestión de datos, la experiencia de usuario y la seguridad del sistema.
El objetivo principal es transformar un CRUD básico en un sistema más completo, interactivo y profesional.

Mejoras Implementadas en Esta Segunda Parte

1️. Uso de Plugins Externos: DataTables
Se ha integrado DataTables, un plugin basado en jQuery que mejora la visualización de tablas añadiendo:

Buscador instantáneo

Ordenación por columnas

Paginación automática

Traducción al español

Estilos más profesionales

Integración realizada:
Inclusión de los scripts y estilos de DataTables en el layout principal.

Asignación de un id a la tabla de clientes.

Inicialización del plugin en la vista correspondiente.

Esto convierte las tablas del CRM en elementos interactivos y fáciles de manejar.

2️. Paginación en el Index

Aunque DataTables ya incorpora paginación, también se ha trabajado con la paginación nativa de Laravel en otras partes del proyecto.

Laravel permite paginar resultados con:

php

$clientes = Cliente::paginate(10);
Y mostrarlos en la vista con:

blade
{{ $clientes->links() }}
Esto asegura que el sistema pueda manejar grandes volúmenes de datos sin perder rendimiento.

3️. Subida de Imágenes

Se ha añadido la capacidad de subir imágenes, por ejemplo:

Foto del cliente

Foto del producto

Funcionalidades implementadas:
Formulario con enctype="multipart/form-data"

Validación de archivos

Almacenamiento en storage/app/public

Visualización de la imagen actual

Reemplazo de la imagen al editar

Laravel facilita este proceso mediante:

php

$request->file('foto')->store('fotos', 'public');

4️. Subida y Gestión de Archivos (PDF)

Además de imágenes, ahora el CRM permite:

Subir documentos PDF

Visualizarlos desde la tabla

Reemplazarlos al editar

Eliminarlos manualmente desde el formulario

Lógica implementada:

Campo input type="file" para PDF

Checkbox para eliminar el PDF existente

Eliminación física del archivo en el servidor

Actualización del registro en la base de datos

Esto permite gestionar documentación asociada a clientes o productos.

5️. Creación y Uso de Roles (Admin, Usuario)

Se ha implementado un sistema de roles utilizando Spatie Laravel Permission, permitiendo diferenciar entre:

Admin

Usuario

Cada rol tiene permisos específicos que determinan qué acciones puede realizar dentro del CRM.

Roles creados:

Admin

Usuario

Permisos creados:

crear clientes

editar clientes

borrar clientes

Los roles se asignan a los usuarios y estos heredan los permisos correspondientes.

6️. Control de Permisos en Vistas

Se ha añadido control de permisos directamente en las vistas Blade mediante:

blade

@can('editar clientes')

@can('borrar clientes')

@can('crear clientes')

Comportamiento final:

Admin → puede crear, editar y borrar clientes

Usuario → puede crear y editar, pero NO borrar

Si no tiene permisos → aparece “Solo lectura”

Esto garantiza que cada usuario solo pueda realizar acciones autorizadas.
