<x-layout title="Histórico de Atendimentos">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-journal-medical text-primary me-2"></i>Histórico de Atendimentos</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Paciente</th>
                    <th>Dentista</th>
                    <th>Procedimento</th>
                    <th>Data</th>
                    <th>Valor</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($treatments as $t)
                    <tr>
                        <td>{{ $t->patient->name }}</td>
                        <td>{{ $t->dentist->name }}</td>
                        <td>{{ $t->procedure->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->date)->format('d/m/Y') }}</td>
                        <td>R$ {{ number_format($t->value, 2, ',', '.') }}</td>
                        <td class="text-end">
                            <form action="{{ route('treatments.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este atendimento?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $treatments->links() }}
</x-layout>
