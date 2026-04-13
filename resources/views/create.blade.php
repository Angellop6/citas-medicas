<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Cita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* (Agrega los estilos CSS de tu formulario anterior aquí) */
        body { font-family: sans-serif; background: #f4f9f9; display: flex; justify-content: center; padding: 20px; }
        .form-container { background: white; padding: 30px; border-radius: 16px; width: 100%; max-width: 400px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ccc; box-sizing: border-box;}
        .btn-submit { width: 100%; padding: 15px; background: #00b4d8; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .error-msg { color: #e74c3c; font-size: 0.9rem; margin-top: -10px; margin-bottom: 15px; display: block; font-weight: bold; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2 style="color: #1a5f7a; text-align: center;">Agendar Cita</h2>
        
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            
            <label>Nombre del Paciente</label>
            <input type="text" name="patient_name" required value="{{ old('patient_name') }}">
            
            <label>Fecha</label>
            <input type="date" name="date" required value="{{ old('date') }}">

            <label>Hora</label>
            <input type="time" name="time" required value="{{ old('time') }}">
            
            @error('time')
                <span class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}</span>
            @enderror

            <button type="submit" class="btn-submit">Guardar Cita</button>
        </form>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="{{ route('home') }}" style="color: #7f8c8d; text-decoration: none;">Cancelar y Volver al inicio</a>
        </div>
    </div>

</body>
</html>