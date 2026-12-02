<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'dentist_id' => 'required|exists:dentists,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'type' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'status' => 'required|in:Agendado,Confirmado,Concluído,Cancelado',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Selecione um paciente.',
            'patient_id.exists' => 'Paciente inválido.',
            'dentist_id.required' => 'Selecione um dentista.',
            'dentist_id.exists' => 'Dentista inválido.',
            'date.required' => 'A data é obrigatória.',
            'date.after_or_equal' => 'A data deve ser hoje ou futura.',
            'time.required' => 'O horário é obrigatório.',
            'type.required' => 'O tipo de atendimento é obrigatório.',
            'status.in' => 'Status inválido.',
        ];
    }
}
