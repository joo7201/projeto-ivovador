<x-layout title="Editar Procedimento">
    <h2><i class="bi bi-pencil text-primary me-2"></i>Editar Procedimento</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('procedures.update', $procedure) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nome do procedimento <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $procedure->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Descrição</label>
                        <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description', $procedure->description) }}">
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valor (R$) <span class="text-danger">*</span></label>
                        <input type="number" name="value" step="0.01" min="0" class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $procedure->value) }}" required>
                        @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempo estimado (min) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_time" min="1" class="form-control @error('estimated_time') is-invalid @enderror" value="{{ old('estimated_time', $procedure->estimated_time) }}" required>
                        @error('estimated_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Atualizar Procedimento</button>
                    <a href="{{ route('procedures.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-layout>
