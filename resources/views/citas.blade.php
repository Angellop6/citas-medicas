<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Citas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg-color: #f4f9f9; --text-main: #2c3e50; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-color); color: var(--text-main); display: flex; flex-direction: column; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        h2 { color: #1a5f7a; margin-bottom: 30px; text-align: center; }
        .citas-container { width: 100%; max-width: 600px; display: flex; flex-direction: column; gap: 15px; }
        
        /* Estilo de Tarjeta para cada cita */
        .cita-card { background: var(--white); padding: 20px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; border-left: 5px solid #ccc; }
        .cita-info { flex-grow: 1; }
        .cita-nombre { font-size: 1.2rem; font-weight: bold; margin: 0 0 5px 0; }
        .cita-fecha { font-size: 0.9rem; color: #7f8c8d; margin: 0; }
        
        /* Colores dinámicos según el estado */
        .estado-pendiente { border-left-color: #f39c12; }
        .estado-atendida { border-left-color: #2ecc71; }
        .estado-cancelada { border-left-color: #e74c3c; opacity: 0.6; }

        /* Estilo del selector de estado */
        select { padding: 10px; border-radius: 8px; border: 1px solid #ddd; outline: none; background: #f8f9fa; cursor: pointer; font-weight: bold; }
        
        .btn-back { display: inline-block; text-align: center; margin-bottom: 20px; color: #7f8c8d; text-decoration: none; }
        
        /* Estilo del botón de editar */
        .btn-editar {
            color: var(--accent-color);
            font-size: 1.5rem;
            text-decoration: none;
            transition: transform 0.2s, color 0.2s;
        }
        .btn-editar:hover {
            color: #1a5f7a;
            transform: scale(1.1);
        }
        .acciones-wrapper {
            display: flex;
            align-items: center;
            gap: 15px; /* Espacio entre el lápiz y el selector */
        }
    </style>
</head>
<body>

    <a href="/" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
    <h2>Agenda del Día</h2>

    <div class="citas-container">
        @if($citas->isEmpty())
            <p style="text-align: center; color: #7f8c8d;">No hay citas agendadas.</p>
        @else
            @foreach($citas as $cita)
            <div class="cita-card estado-{{ $cita->estado }}">
                <div class="cita-info">
                    <p class="cita-nombre">{{ $cita->nombre }}</p>
                    <p class="cita-fecha"><i class="fa-regular fa-clock"></i> {{ $cita->fecha }} a las {{ \Carbon\Carbon::parse($cita->hora)->format('H:i') }}</p>
                </div>
                
                <div class="cita-accion acciones-wrapper">
                    <a href="{{ route('citas.edit', $cita->id) }}" class="btn-editar" title="Editar Cita">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>

                    <form action="{{ route('citas.updateEstado', $cita->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select name="estado" onchange="this.form.submit()">
                            <option value="pendiente" {{ $cita->estado == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                            <option value="atendida" {{ $cita->estado == 'atendida' ? 'selected' : '' }}>✅ Atendida</option>
                            <option value="cancelada" {{ $cita->estado == 'cancelada' ? 'selected' : '' }}>❌ Cancelada</option>
                        </select>
                    </form>
                </div>
            </div>
            @endforeach
        @endif
    </div>

</body>
</html>