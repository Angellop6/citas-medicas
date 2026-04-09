<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;

class CitaController extends Controller
{
    // Muestra el formulario para agendar
    public function create()
    {
        return view('agendar');
    }

    // Guarda la cita en la base de datos
    public function store(Request $request)
    {
        // Validación súper básica para que no envíen datos vacíos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        Cita::create([
            'nombre' => $request->nombre,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'pendiente', // Por defecto entra como pendiente
        ]);

        // Redirige a la lista de citas después de guardar
        return redirect()->route('citas.index');
    }

    // Muestra todas las citas ordenadas por fecha y hora
    public function index()
    {
        $citas = Cita::orderBy('fecha', 'asc')->orderBy('hora', 'asc')->get();
        return view('citas', compact('citas'));
    }

    // Actualiza el estado (Pendiente, Atendida, Cancelada)
    public function updateEstado(Request $request, Cita $cita)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,atendida,cancelada'
        ]);

        $cita->update(['estado' => $request->estado]);
        
        return back(); // Regresa a la misma vista de la lista
    }

    // Muestra el formulario pre-llenado para editar
    public function edit(Cita $cita)
    {
        return view('editar', compact('cita'));
    }

    // Guarda los cambios de la cita (nombre, fecha, hora)
    public function update(Request $request, Cita $cita)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        $cita->update([
            'nombre' => $request->nombre,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
        ]);

        return redirect()->route('citas.index');
    }


}