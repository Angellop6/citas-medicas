<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // Pantalla Principal (Agenda)
    // Pantalla Principal (Agenda)
    public function index()
    {
        // 1. Obtener todas las citas ordenando PRIMERO por estado (Pendientes arriba) y LUEGO por fecha y hora
        $appointments = Appointment::orderByRaw("FIELD(status, 'pending', 'attended', 'cancelled')")
                                   ->orderBy('date', 'asc')
                                   ->orderBy('time', 'asc')
                                   ->get();

        // 2. Obtener la "Próxima Cita" (La primera pendiente desde hoy en adelante)
        $nextAppointment = Appointment::where('status', 'pending')
                                      ->where('date', '>=', \Carbon\Carbon::today()->toDateString())
                                      ->orderBy('date', 'asc')
                                      ->orderBy('time', 'asc')
                                      ->first();

        return view('index', compact('appointments', 'nextAppointment'));
    }

    public function create() { return view('create'); }

    // Guardar Cita con validación de horario
    // Guardar Cita con validación de horario (CORREGIDO)
    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        // Validar que el horario no esté ocupado (ignoramos las canceladas)
        $ocupado = Appointment::where('date', $request->date)
                              ->where('time', $request->time)
                              ->where('status', '!=', 'cancelled')
                              ->exists();

        if ($ocupado) {
            return back()->withErrors(['time' => 'El horario de las ' . $request->time . ' ya está ocupado para este día.'])->withInput();
        }

        // AQUÍ ESTÁ LA SOLUCIÓN: Usamos only() en lugar de all()
        Appointment::create($request->only(['patient_name', 'date', 'time']));
        
        return redirect()->route('home');
    }

    public function edit(Appointment $appointment) { return view('edit', compact('appointment')); }

    // Actualizar cita
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate(['patient_name' => 'required', 'date' => 'required', 'time' => 'required']);

        // Validar horario ocupado, pero EXCLUYENDO la cita actual por si solo cambia el nombre
        $ocupado = Appointment::where('date', $request->date)
                              ->where('time', $request->time)
                              ->where('id', '!=', $appointment->id)
                              ->where('status', '!=', 'cancelled')
                              ->exists();

        if ($ocupado) {
            return back()->withErrors(['time' => 'El horario de las ' . $request->time . ' ya está ocupado.'])->withInput();
        }

        $appointment->update($request->only(['patient_name', 'date', 'time']));
        return redirect()->route('home');
    }

    // Actualizar solo el estado (botones de 1 clic)
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $appointment->update(['status' => $request->status]);
        return back();
    }
}
