<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Médica</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg-color: #f4f9f9; --text-main: #2c3e50; --accent-color: #00b4d8; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-color); color: var(--text-main); margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .container { width: 100%; max-width: 600px; }
        
        /* Banner Próxima Cita */
        .next-appointment { background: linear-gradient(135deg, #00b4d8, #1a5f7a); color: white; padding: 15px 20px; border-radius: 16px; margin-bottom: 25px; display: flex; align-items: center; gap: 15px; box-shadow: 0 10px 20px rgba(0,180,216,0.2); }
        .next-appointment i { font-size: 2rem; }
        .next-appointment h3 { margin: 0; font-size: 1.1rem; font-weight: normal; opacity: 0.9; }
        .next-appointment p { margin: 5px 0 0; font-size: 1.3rem; font-weight: bold; }

        /* Botón Nueva Cita */
        .btn-new { display: block; width: 100%; background: var(--white); color: var(--accent-color); text-align: center; padding: 15px; border-radius: 12px; font-weight: bold; text-decoration: none; border: 2px dashed var(--accent-color); margin-bottom: 30px; box-sizing: border-box; }
        
        /* Tarjetas de Citas */
        .card { background: var(--white); padding: 15px 20px; border-radius: 16px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; border-left: 6px solid #ccc; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .status-pending { border-left-color: #f39c12; }
        .status-attended { border-left-color: #2ecc71; opacity: 0.7; }
        .status-cancelled { border-left-color: #e74c3c; opacity: 0.5; }
        
        .info h4 { margin: 0 0 5px; font-size: 1.2rem; }
        .info p { margin: 0; color: #7f8c8d; font-size: 0.9rem; }
        
        /* Botones de acción rápida */
        .actions { display: flex; gap: 10px; margin-top: 10px; }
        .btn-icon { background: none; border: none; font-size: 1.5rem; cursor: pointer; text-decoration: none; padding: 5px; transition: transform 0.2s; }
        .btn-icon:hover { transform: scale(1.1); }
        .btn-check { color: #2ecc71; }
        .btn-cancel { color: #e74c3c; }
        .btn-edit { color: #3498db; }
    </style>
</head>
<body>

<div class="container">
    <h2 style="color: #1a5f7a; text-align: center;">Recepción Médica</h2>

    @if($nextAppointment)
    <div class="next-appointment">
        <i class="fa-regular fa-bell"></i>
        <div>
            <h3>Siguiente en turno:</h3>
            <p>{{ $nextAppointment->patient_name }} a las {{ \Carbon\Carbon::parse($nextAppointment->time)->format('H:i') }}</p>
        </div>
    </div>
    @endif

    <a href="{{ route('appointments.create') }}" class="btn-new">
        <i class="fa-solid fa-plus"></i> Agendar Nueva Cita
    </a>

    @foreach($appointments as $app)
    <div class="card status-{{ $app->status }}">
        <div class="info">
            <h4>{{ $app->patient_name }}</h4>
            <p><i class="fa-regular fa-calendar"></i> {{ $app->date }} | <i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($app->time)->format('H:i') }}</p>
            <small style="text-transform: uppercase; font-weight: bold; color: #aaa;">{{ $app->status }}</small>
        </div>
        
        <div class="actions">
            @if($app->status === 'pending')
                <a href="{{ route('appointments.edit', $app->id) }}" class="btn-icon btn-edit" title="Editar"><i class="fa-solid fa-pen"></i></a>
                
                <form action="{{ route('appointments.status', $app->id) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="attended">
                    <button type="submit" class="btn-icon btn-check" title="Marcar Atendida"><i class="fa-solid fa-circle-check"></i></button>
                </form>

                <form action="{{ route('appointments.status', $app->id) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-icon btn-cancel" title="Cancelar Cita"><i class="fa-solid fa-circle-xmark"></i></button>
                </form>
            @else
                <form action="{{ route('appointments.status', $app->id) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="pending">
                    <button type="submit" class="btn-icon" style="color: #f39c12;" title="Deshacer y volver a Pendiente"><i class="fa-solid fa-rotate-left"></i></button>
                </form>
            @endif
        </div>
    </div>
    @endforeach

</div>

</body>
</html>