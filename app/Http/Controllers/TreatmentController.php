<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use App\Models\Patient;
use App\Models\Dentist;
use App\Models\Procedure;
use App\Models\Appointment;
use App\Http\Requests\StoreTreatmentRequest;

class TreatmentController extends Controller
{
    public function index()
    {
        $treatments = Treatment::with(['patient', 'dentist', 'procedure', 'appointment'])
            ->orderBy('date', 'desc')
            ->paginate(10);
        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $dentists = Dentist::orderBy('name')->get();
        $procedures = Procedure::orderBy('name')->get();
        $appointments = Appointment::where('status', '!=', 'Cancelado')
            ->with(['patient', 'dentist'])
            ->orderBy('date', 'desc')
            ->get();

        return view('treatments.create', compact('patients', 'dentists', 'procedures', 'appointments'));
    }

    public function store(StoreTreatmentRequest $request)
    {
        $validated = $request->validated();

        // Regra de negócio: atendimento deve estar associado a um agendamento
        // Regra de negócio: agendamentos cancelados não podem ser registrados como atendimentos concluídos
        $appointment = Appointment::find($validated['appointment_id']);
        if (!$appointment) {
            return back()->withInput()->withErrors(['appointment_id' => 'Agendamento inválido.']);
        }
        if ($appointment->status === 'Cancelado') {
            return back()->withInput()->withErrors(['appointment_id' => 'Não é possível registrar atendimento para agendamento cancelado.']);
        }

        Treatment::create($validated);
        return redirect()->route('treatments.index')
            ->with('success', 'Atendimento registrado com sucesso.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        return redirect()->route('treatments.index')
            ->with('success', 'Atendimento excluído com sucesso.');
    }
}
