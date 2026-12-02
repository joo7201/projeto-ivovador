<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreatmentRequest extends FormRequest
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
            'procedure_id' => 'required|exists:procedures,id',
            'appointment_id' => 'required|exists:appointments,id',
            'date' => 'required|date',
            'description' => 'required|string',
            'value' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Selecione um paciente.',
            'dentist_id.required' => 'Selecione um dentista.',
            'procedure_id.required' => 'Selecione um procedimento.',
            'appointment_id.required' => 'Selecione um agendamento.',
            'date.required' => 'A data do atendimento é obrigatória.',
            'description.required' => 'A descrição é obrigatória.',
            'value.required' => 'O valor é obrigatório.',
        ];
    }
}
