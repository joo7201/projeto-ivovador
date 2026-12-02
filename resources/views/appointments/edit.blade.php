<x-layout title="Editar Agendamento">
    <h2><i class="bi bi-pencil text-primary me-2"></i>Editar Agendamento</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('appointments.update', $appointment) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Paciente <span class="text-danger">*</span></label>
                        <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}" {{ old('patient_id', $appointment->patient_id) === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dentista <span class="text-danger">*</span></label>
                        <select name="dentist_id" class="form-select @error('dentist_id') is-invalid @enderror" required>
                            @foreach($dentists as $d)
                                <option value="{{ $d->id }}" {{ old('dentist_id', $appointment->dentist_id) === $d->id ? 'selected' : '' }}>{{ $d->name }} - {{ $d->specialty }}</option>
                            @endforeach
                        </select>
                        @error('dentist_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Data <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', \Carbon\Carbon::parse($appointment->date)->format('Y-m-d')) }}" required>
                        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Horário <span class="text-danger">*</span></label>
                        <input type="time" name="time" class="form-control @error('time') is-invalid @enderror" value="{{ old('time', \Carbon\Carbon::parse($appointment->time)->format('H:i')) }}" required>
                        @error('time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tipo de atendimento <span class="text-danger">*</span></label>
                        <input type="text" name="type" class="form-control @error('type') is-invalid @enderror" value="{{ old('type', $appointment->type) }}" required>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Observações</label>
                        <textarea name="observations" class="form-control @error('observations') is-invalid @enderror" rows="3">{{ old('observations', $appointment->observations) }}</textarea>
                        @error('observations') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Situação <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Agendado" {{ old('status', $appointment->status) === 'Agendado' ? 'selected' : '' }}>Agendado</option>
                            <option value="Confirmado" {{ old('status', $appointment->status) === 'Confirmado' ? 'selected' : '' }}>Confirmado</option>
                            <option value="Concluído" {{ old('status', $appointment->status) === 'Concluído' ? 'selected' : '' }}>Concluído</option>
                            <option value="Cancelado" {{ old('status', $appointment->status) === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Atualizar Agendamento</button>
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>
