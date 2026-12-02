<x-layout title="Novo Atendimento">
    <h2><i class="bi bi-journal-medical text-primary me-2"></i>Registrar Atendimento</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('treatments.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Paciente <span class="text-danger">*</span></label>
                        <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">Selecione...</option>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dentista <span class="text-danger">*</span></label>
                        <select name="dentist_id" class="form-select @error('dentist_id') is-invalid @enderror" required>
                            <option value="">Selecione...</option>
                            @foreach($dentists as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @error('dentist_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Procedimento <span class="text-danger">*</span></label>
                        <select name="procedure_id" class="form-select @error('procedure_id') is-invalid @enderror" required>
                            <option value="">Selecione...</option>
                            @foreach($procedures as $proc)
                                <option value="{{ $proc->id }}">{{ $proc->name }} (R$ {{ number_format($proc->value, 2, ',', '.') }})</option>
                            @endforeach
                        </select>
                        @error('procedure_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Agendamento <span class="text-danger">*</span></label>
                        <select name="appointment_id" class="form-select @error('appointment_id') is-invalid @enderror" required>
                            <option value="">Selecione...</option>
                            @foreach($appointments as $ap)
                                <option value="{{ $ap->id }}">{{ $ap->patient->name }} - {{ \Carbon\Carbon::parse($ap->date)->format('d/m/Y') }} {{ \Carbon\Carbon::parse($ap->time)->format('H:i') }}</option>
                            @endforeach
                        </select>
                        @error('appointment_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Data do atendimento <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date') }}" required>
                        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descrição <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valor (R$) <span class="text-danger">*</span></label>
                        <input type="number" name="value" step="0.01" min="0" class="form-control @error('value') is-invalid @enderror" value="{{ old('value') }}" required>
                        @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Registrar Atendimento</button>
                    <a href="{{ route('treatments.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>
