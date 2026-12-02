<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Dentist;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'dentist'])
            ->orderBy('date', 'desc')
            ->orderBy('time')
            ->paginate(10);
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $dentists = Dentist::orderBy('name')->get();
        return view('appointments.create', compact('patients', 'dentists'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $validated = $request->validated();

        // Regra de negócio: não permitir que um dentista tenha dois agendamentos no mesmo horário
        $conflict = Appointment::where('dentist_id', $validated['dentist_id'])
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('status', '!=', 'Cancelado')
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['time' => 'Este dentista já possui um agendamento neste horário.']);
        }

        Appointment::create($validated);
        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento criado com sucesso.');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('name')->get();
        $dentists = Dentist::orderBy('name')->get();
        return view('appointments.edit', compact('appointment', 'patients', 'dentists'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $validated = $request->validated();

        $conflict = Appointment::where('id', '!=', $appointment->id)
            ->where('dentist_id', $validated['dentist_id'])
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->where('status', '!=', 'Cancelado')
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['time' => 'Este dentista já possui um agendamento neste horário.']);
        }

        $appointment->update($validated);
        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento atualizado com sucesso.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento cancelado com sucesso.');
    }
}
