<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Mostrar todas las citas
     */
    public function index()
    {
        $appointments = Appointment::with('service')->get();
        return view('appointments.index', compact('appointments'));
    }

    /**
     * Formulario para crear cita
     */
    public function create()
    {
        $services = Service::all();
        return view('appointments.create', compact('services'));
    }

    /**
     * Guardar nueva cita
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
        ]);

        Appointment::create([
            'user_id' => 1, // temporal (luego auth)
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'status' => 'pending',
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Cita creada correctamente');
    }

    /**
     * Mostrar una cita
     */
    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Editar cita
     */
    public function edit(Appointment $appointment)
    {
        $services = Service::all();
        return view('appointments.edit', compact('appointment', 'services'));
    }

    /**
     * Actualizar cita
     */
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
        ]);

        $appointment->update($request->all());

        return redirect()->route('appointments.index')
            ->with('success', 'Cita actualizada');
    }

    /**
     * Eliminar (cancelar) cita
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Cita eliminada');
    }
}
