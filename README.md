# Citas Médicas MVP 

Este proyecto es un MVP (Producto Mínimo Viable) desarrollado en Laravel para la gestión de citas en un consultorio médico. Cumple con la premisa principal: "Si no es más fácil que usar libreta o WhatsApp, la propuesta no cumple".

## Instrucciones de Instalación

Sigue estos pasos para ejecutar el proyecto en tu entorno local:

1. **Clonar o descargar el proyecto:**
   Abre tu terminal y navega hasta la carpeta del proyecto.

2. **Instalar dependencias:**
   Ejecuta el siguiente comando para instalar los paquetes de Laravel:
   ```bash
   composer install


Configurar el entorno:
Duplica el archivo .env.example y renómbralo a .env.

Bash
cp .env.example .env
Generar la clave de la aplicación:

Bash
php artisan key:generate
Configurar la Base de Datos:
Crea una base de datos en tu gestor MySQL (por ejemplo, citas_medicas). Luego, abre el archivo .env y actualiza las credenciales:

Fragmento de código
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=citas_medicas
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
Ejecutar las migraciones:
Crea las tablas necesarias en la base de datos:

Bash
php artisan migrate
Levantar el servidor:
Inicia el servidor local de desarrollo:

Bash
php artisan serve

El proyecto estará disponible en: http://localhost:8000


Explicación: ¿Por qué esta solución es simple?
El diseño y la arquitectura de este MVP se centraron en la simplicidad extrema y la reducción de clics, pensando en un usuario con conocimientos técnicos nulos (como un recepcionista o un médico ocupado):

Cero navegación compleja: No hay menús laterales, dashboards saturados ni reportes innecesarios. La pantalla de inicio tiene solo dos acciones claras y gigantes: "Agendar Cita" y "Ver Citas".

Diseño visual intuitivo ("Mobile First"): Se implementó una interfaz con botones grandes, iconografía clara y colores amigables. Además, el diseño es 100% responsivo, permitiendo al usuario gestionar las citas desde su celular con la misma facilidad que si mandara un mensaje.

Gestión de estado en un solo toque: En lugar de obligar al usuario a entrar a una pantalla de "edición" para marcar una cita como "Atendida" o "Cancelada", se implementó un selector rápido directamente en la tarjeta de la cita. El cambio se guarda automáticamente al seleccionarlo.

Flujo directo: El formulario de creación pide estrictamente lo necesario (Nombre, Fecha y Hora). No hay configuraciones avanzadas ni expedientes que retrasen el proceso de agendar.