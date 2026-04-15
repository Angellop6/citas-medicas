Citas Médicas MVP - Gestión Clínica Simplificada
Este es un Producto Mínimo Viable (MVP) desarrollado en Laravel diseñado para consultorios médicos. El objetivo principal es sustituir la libreta física y el uso de WhatsApp por un sistema digital fluido, moderno y libre de errores de organización.

Características Principales
Agenda Inteligente: Las citas se ordenan automáticamente (Pendientes > Atendidas > Canceladas).

Indicador de Próxima Cita: Panel superior que muestra en tiempo real al siguiente paciente en turno basándose en la hora actual.

Gestión de 1-Clic: Botones de acción rápida para marcar como "Atendida" o "Cancelada" sin cambiar de pantalla.

Función de Revertir: Opción para deshacer cambios de estado accidentales.

Validación de Horarios: Evita el choque de dos citas en el mismo horario (emite una alerta visual en rojo).

Diseño Responsivo: Interfaz minimalista compatible con tablets, smartphones y computadoras.

📋 Requisitos Previos
Antes de comenzar, asegúrate de tener instalado:

XAMPP (PHP 8.2 o superior).

Composer.

Git.

🚀 Instalación Paso a Paso
1. Clonar el Repositorio
Abre tu terminal (o Git Bash) y ejecuta:

Bash
entrar a la carpeta donde se dese clonar el repocitorio
en la terminar poner el comando
git clone https://github.com/Angellop6/citas-medicas.git

2. Configuración de XAMPP
Abre el XAMPP Control Panel.

Inicia los módulos Apache y MySQL.

Entra a http://localhost/phpmyadmin.

Crea una nueva base de datos llamada: citas_medicas.

3. Instalación de Dependencias
Dentro de la carpeta del proyecto en tu terminal, ejecuta:
Bash
composer install
4. Configuración del Entorno
Crea tu archivo de configuración:
Bash
cp .env.example .env
Abre el archivo .env con un editor de texto (VS Code o Notepad) y asegúrate de que los datos de la base de datos coincidan con los de XAMPP:

Fragmento de código
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=citas_medicas
DB_USERNAME=root
DB_PASSWORD=
(Nota: En XAMPP, el usuario por defecto es root y la contraseña suele estar vacía).

5. Preparación de la Aplicación
Genera la clave de seguridad y ejecuta las migraciones junto con los datos de prueba (Seeders):

Bash
php artisan key:generate
php artisan migrate:fresh --seed

6. Ejecutar el Proyecto
Inicia el servidor local de Laravel:

Bash
php artisan serve
Ahora abre tu navegador y entra a: http://127.0.0.1:8000

🛠️ Tecnologías Utilizadas
Framework: Laravel 12.x

Lenguaje: PHP 8.2

Base de Datos: MySQL (vía XAMPP)

Frontend: Blade Templates, CSS3 (Custom Mobile-First)

Iconos: FontAwesome 6

📂 Estructura de Datos (Tabla appointments)
id: Autoincrementable.

patient_name: Nombre del paciente.

date: Fecha de la cita.

time: Hora programada.

status: Estado de la cita (pending, attended, cancelled).