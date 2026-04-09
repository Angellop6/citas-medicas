<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg-color: #f4f9f9; --text-main: #2c3e50; --accent-color: #00b4d8; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-color); color: var(--text-main); display: flex; flex-direction: column; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .form-container { background: var(--white); padding: 40px; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.04); width: 100%; max-width: 400px; animation: fadeInUp 0.5s ease-out; }
        h2 { text-align: center; color: #1a5f7a; margin-top: 0; margin-bottom: 30px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px; font-size: 1rem; box-sizing: border-box; outline: none; transition: border-color 0.3s; }
        .input-group input:focus { border-color: var(--accent-color); }
        .btn-submit { background-color: var(--accent-color); color: white; border: none; padding: 15px; width: 100%; border-radius: 12px; font-size: 1.2rem; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
        .btn-submit:hover { background-color: #0096b4; }
        .btn-back { display: block; text-align: center; margin-top: 20px; color: #7f8c8d; text-decoration: none; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="form-container">
        <h2><i class="fa-solid fa-user-plus"></i> Nueva Cita</h2>
        
        <form action="{{ route('citas.store') }}" method="POST">
            @csrf
            <div class="input-group">
                <label>Nombre del Paciente</label>
                <input type="text" name="nombre" required placeholder="Ej. Juan Pérez">
            </div>
            
            <div class="input-group">
                <label>Fecha</label>
                <input type="date" name="fecha" required>
            </div>

            <div class="input-group">
                <label>Hora</label>
                <input type="time" name="hora" required>
            </div>

            <button type="submit" class="btn-submit">Guardar Cita</button>
        </form>
        
        <a href="/" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
    </div>

</body>
</html>