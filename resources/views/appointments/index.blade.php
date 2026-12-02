<x-layout title="Agendamentos">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-calendar-check text-primary me-2"></i>Agendamentos</h2>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus"></i> Novo Agendamento</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Paciente</th>
                    <th>Dentista</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $a)
                    <tr>
                        <td>{{ $a->patient->name }}</td>
                        <td>{{ $a->dentist->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($a->date)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($a->time)->format('H:i') }}</td>
                        <td>{{ $a->type }}</td>
                        <td>
                            <span class="badge bg-{{ $a->status === 'Confirmado' ? 'success' : ($a->status === 'Concluído' ? 'primary' : ($a->status === 'Cancelado' ? 'danger' : 'warning')) }}">
                                {{ $a->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('appointments.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('appointments.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancelar este agendamento?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $appointments->links() }}
</x-layout>
