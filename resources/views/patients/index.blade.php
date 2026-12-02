<x-layout title="Pacientes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-people text-primary me-2"></i>Pacientes</h2>
        <a href="{{ route('patients.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Novo Paciente</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Nascimento</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->cpf }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->birth_date)->format('d/m/Y') }}</td>
                        <td>{{ $p->phone }}</td>
                        <td>{{ $p->email }}</td>
                        <td class="text-end">
                            <a href="{{ route('patients.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('patients.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir este paciente?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $patients->links() }}
</x-layout>
