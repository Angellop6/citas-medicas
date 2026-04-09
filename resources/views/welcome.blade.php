<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas Médicas MVP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Paleta minimalista de hospital */
        :root {
            --bg-color: #f4f9f9; 
            --text-main: #2c3e50; 
            --accent-color: #00b4d8; 
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh; /* Cambiado a min-height para que no se corte en móviles si hay scroll */
            margin: 0;
            padding: 20px; /* Margen de seguridad para móviles */
            box-sizing: border-box;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: 50px;
            color: #1a5f7a; 
            text-align: center;
            animation: fadeInDown 0.8s ease-out;
        }

        .botones-container {
            display: flex;
            gap: 40px;
            width: 100%;
            justify-content: center;
            animation: fadeInUp 0.8s ease-out;
        }

        /* Estilo base de los botones */
        .btn-medico {
            background-color: var(--white);
            color: #1a5f7a;
            text-decoration: none;
            padding: 50px 40px;
            border-radius: 24px; 
            font-size: 1.5rem;
            font-weight: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            min-width: 220px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.04); 
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-sizing: border-box; /* Evita que el padding rompa el ancho en móviles */
        }

        .btn-medico i {
            font-size: 4rem; 
            color: var(--accent-color);
            transition: transform 0.4s ease;
        }

        /* Hover para computadoras */
        @media (hover: hover) {
            .btn-medico:hover {
                transform: translateY(-12px); 
                box-shadow: 0 20px 40px rgba(0, 180, 216, 0.15); 
                border-color: rgba(0, 180, 216, 0.2); 
            }
            .btn-medico:hover i {
                transform: scale(1.15); 
            }
        }

        /* --- KEYFRAMES --- */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* =========================================
           RESPONSIVE DESIGN (Para Celulares y Tablets)
           ========================================= */
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem; /* Título un poco más pequeño */
                margin-bottom: 30px;
            }

            .botones-container {
                flex-direction: column; /* Apila los botones de arriba hacia abajo */
                gap: 20px; /* Reduce el espacio entre botones */
                max-width: 400px; /* Tamaño máximo del contenedor */
            }

            .btn-medico {
                width: 100%; /* Ocupa todo el ancho disponible del contenedor */
                min-width: auto;
                padding: 30px 20px; /* Reduce los espacios internos para que no ocupe toda la pantalla */
                flex-direction: row; /* Coloca el icono y el texto en la misma línea */
                justify-content: flex-start; /* Alinea a la izquierda */
                padding-left: 15%; /* Centra visualmente el contenido */
                gap: 25px; /* Espacio entre icono y texto */
                border-radius: 18px; /* Bordes ligeramente más pequeños */
            }

            .btn-medico i {
                font-size: 2.5rem; /* Iconos más pequeños para la vista horizontal */
            }
            
            .btn-medico span {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

    <h1>Recepción Médica</h1>

    <div class="botones-container">
        <a href="{{ route('citas.create') }}" class="btn-medico">
            <i class="fa-solid fa-notes-medical"></i>
            <span>Agendar Cita</span>
        </a>

        <a href="{{ route('citas.index') }}" class="btn-medico">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Ver Citas</span>
        </a>
    </div>

</body>
</html>